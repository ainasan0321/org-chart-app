<?php

namespace App\Http\Controllers;

use App\Http\Requests\EndHistoryRequest;
use App\Http\Requests\StoreDepartmentHistoryRequest;
use App\Models\DepartmentHistory;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;

class DepartmentHistoryController extends Controller
{
    public function store(StoreDepartmentHistoryRequest $request, Employee $employee): RedirectResponse
    {
        $this->authorize('manageHistory', $employee);

        $employee->departmentHistories()->create($request->validated());

        return redirect()->route('employees.show', $employee)->with('success', '所属を追加しました。');
    }

    public function end(EndHistoryRequest $request, DepartmentHistory $departmentHistory): RedirectResponse
    {
        $this->authorize('manageHistory', $departmentHistory->employee);

        // 既に終了しているものは、修正不可。
        abort_if($departmentHistory->end_date !== null, 422);

        $departmentHistory->update($request->validated());

        return redirect()->route('employees.show', $departmentHistory->employee_id)->with('success', '所属を終了しました。');
    }
}
