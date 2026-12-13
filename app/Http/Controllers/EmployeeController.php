<?php

namespace App\Http\Controllers;

use App\Enums\EmployeeStatus;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Employee::class, 'employee');
    }

    private function buildSearchQuery(Request $request): Builder
    {
        return Employee::query()
            ->with([
                'currentEmployeePositions.position',
                'currentDepartmentHistories.department',
            ])
            ->when(
                $request->filled('name'),
                fn($q) =>
                $q->where('name', 'like', '%' . $request->name . '%')
            )
            ->when($request->filled('department_name'), function ($q) use ($request) {
                $q->whereHas('currentDepartmentHistories', function ($historyQuery) use ($request) {
                    $historyQuery->whereHas('department', function ($deptQuery) use ($request) {
                        $deptQuery->where('name', 'like', '%' . $request->department_name . '%');
                    });
                });
            })
            ->when($request->filled('position_id'), fn($q) => $q->whereHas(
                'currentEmployeePositions',
                fn($q) => $q->where('position_id', $request->position_id)
            ))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))

            ->orderBy('employee_code');
    }

    public function index(Request $request): View
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $employees */
        $employees = $this->buildSearchQuery($request)->paginate(20);
        $employees->withQueryString();

        $departments = Department::orderBy('sort_order')->get();
        $positions = Position::orderBy('sort_order')->get();
        $statuses = EmployeeStatus::cases();

        return view('employees.index', compact('employees', 'departments', 'positions', 'statuses'));
    }

    public function show(Employee $employee): View
    {
        $employee->load([
            'departmentHistories' => fn($q) => $q->with('department')->orderByDesc('start_date'),
            'employeePositions' => fn($q) => $q->with('position')->orderByDesc('start_date'),
        ]);

        $departments = Department::orderBy('sort_order')->get();
        $positions = Position::orderBy('sort_order')->get();

        return view('employees.show', compact('employee', 'departments', 'positions'));
    }

    public function create(): View
    {
        return view('employees.create');
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', compact('employee'));
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $employee = Employee::create($request->validated());

        return redirect()->route('employees.show', $employee)->with('success', '社員を登録しました。');
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validated());

        return redirect()->route('employees.show', $employee)->with('success', '社員を更新しました。');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('success', '社員を削除しました。');
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Employee::class);

        $employees = $this->buildSearchQuery($request)->get();
        $fileName = '社員一覧_' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($employees) {
            $handle = fopen('php://output', 'w');

            // エクセルで文字化けしないようにUTF-8のBOMを出力
            fwrite($handle, "\xEF\xBB\xBF");

            // 1行目：題名と出力日時
            fputcsv($handle, ['社員一覧', '出力日時: ' . now()->format('Y/m/d H:i')]);

            // 2行目：見やすくするための空行
            fputcsv($handle, []);

            // ヘッダー行
            fputcsv($handle, [
                '社員コード',
                '氏名',
                'メールアドレス',
                '現在の部署',
                '現在の役職',
                'ステータス',
                '入社日',
                '退職予定日・退職日',
            ]);

            foreach($employees as $employee) {
                fputcsv($handle, [
                    $employee->employee_code,
                    $employee->name,
                    $employee->email,
                    $employee->currentDepartmentHistories->pluck('department.name')->join(' / '),
                    $employee->currentEmployeePositions->pluck('position.name')->join(' / '),
                    $employee->status->label(),
                    $employee->joined_at?->format('Y-m-d'),
                    $employee->retired_at?->format('Y-m-d'),
                ]);
            }
            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
