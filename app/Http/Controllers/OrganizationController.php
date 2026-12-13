<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrganizationController extends Controller
{
    public function index(): View
    {
        // 全部署と、現在の所属社員・役職をまとめて取得。
        $departments = Department::query()
            ->with('currentHistories.employee.currentEmployeePositions.position')
            ->orderby('sort_order')
            ->get();

        // 親部署のIDごとにグループ化
        $byParent = $departments->groupBy(fn ($d) => $d->parent_id ?? 'root');

        return view('organization.index', [
            'roots' => $byParent->get('root', collect()),
            'byParent' => $byParent,
        ]);
    }

    public function export(): StreamedResponse
    {
        $departments = Department::query()
            ->with('currentHistories.employee.currentEmployeePositions.position')
            ->orderBy('sort_order')
            ->get();

        $byParent = $departments->groupBy(fn ($d) => $d->parent_id ?? 'root');
        $roots = $byParent->get('root', collect());

        $fileName = '組織図_' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($roots, $byParent) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['組織図', '出力日時: ' . now()->format('Y/m/d H:i')]);
            fputcsv($handle, []);

            fputcsv($handle, [
                '組織階層',
                '部署名',
                '社員コード',
                '氏名',
                '役職',
                'ステータス',
                '入社日',
                '退職予定日・退職日',
            ]);

            $this->writeTreeRows($handle, $roots, $byParent);

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function writeTreeRows($handle, Collection $nodes, Collection $byParent, string $parentPath = ''): void
    {
        foreach ($nodes as $department) {
            $currentPath = $parentPath ? "{$parentPath} > {$department->name}" : $department->name;

            if ($department->currentHistories->isEmpty()) {
                fputcsv($handle, [$currentPath, $department->name, '', '（所属なし）', '', '', '', '']);
            } else {
                foreach ($department->currentHistories as $history) {
                    $emp = $history->employee;
                    if (!$emp) {
                        continue;
                    }

                    fputcsv($handle, [
                        $currentPath,
                        $department->name,
                        $emp->employee_code,
                        $emp->name,
                        $emp->currentEmployeePositions->pluck('position.name')->join(' / '),
                        $emp->status->label(),
                        $emp->joined_at?->format('Y-m-d'),
                        $emp->retired_at?->format('Y-m-d'),
                    ]);
                }
            }

            // 子部署があれば再帰的に出力
            $children = $byParent->get($department->id, new Collection());
            if ($children->isNotEmpty()) {
                $this->writeTreeRows($handle, $children, $byParent, $currentPath);
            }
        }
    }
}
