<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::query()
            ->withCount('currentHistories')
            ->orderBy('sort_order')
            ->get();

        // 親の部署IDごとグループ化(トップ部署：'root)
        $byParent = $departments->groupBy(fn ($d) => $d->parent_id ?? 'root');

        return view('departments.index', [
            'roots' => $byParent->get('root', collect()),
            'byParent' => $byParent,
        ]);
    }

    public function show(Department $department): View
    {
        // load(元々あるデータから取得)
        $department->load([
            'parent',
            'children' => fn ($q) => $q->withCount('currentHistories'),
            'currentHistories.employee.currentEmployeePositions.position'
        ]);

        // 上位部署を辿る
        $ancestors = collect();
        $parent = $department->parent;
        while ($parent) {
            $ancestors->prepend($parent);
            $parent = $parent->parent;
        }

        // 現在の所属を、役職の高い順に並べる
        $histories = $department->currentHistories
            ->sortBy(fn ($h) => $h->employee->currentEmployeePositions
                ->min(fn ($ep) => $ep->position->sort_order) ?? 999)
            ->values();

        return view(
            'departments.show',
            compact('department', 'ancestors', 'histories'));
    }

    public function export(Department $department): StreamedResponse
    {
        // 関連するリレーションデータを一括読み込み
        $department->load([
            'currentHistories.employee.currentEmployeePositions.position',
        ]);

        $fileName = $department->name . '_社員一覧_' . now()->format('Ymd') . '.csv'; 

        return response()->streamDownload(function () use ($department) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [$department->name . ' メンバー一覧', '出力日時: ' . now()->format('Y/m/d H:i')]);

            fputcsv($handle, []);

            fputcsv($handle, ['部署名', '社員コード', '氏名', '役職', 'ステータス', '入社日', '退職予定日・退職日']);

            foreach($department->currentHistories as $history) {
                $emp = $history->employee;
                if(!$emp) continue;

                fputcsv($handle, [
                    $department->name,
                    $emp->employee_code,
                    $emp->name,
                    $emp->currentEmployeePositions->pluck('position.name')->join(' / '),
                    $emp->status->label(),
                    $emp->joined_at?->format('Y-m-d'),
                    $emp->retired_at?->format('Y-m-d'),
                ]);
            }
            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
