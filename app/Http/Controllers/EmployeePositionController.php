<?php

namespace App\Http\Controllers;

use App\Http\Requests\EndHistoryRequest;
use App\Http\Requests\StoreEmployeePositionRequest;
use App\Models\Employee;
use App\Models\EmployeePosition;
use Illuminate\Http\RedirectResponse;

class EmployeePositionController extends Controller
{
    public function store(StoreEmployeePositionRequest $request, Employee $employee): RedirectResponse
    {
        $this->authorize('manageHistory', $employee);
        
        $employee->employeePositions()->create($request->validated());

        return redirect()->route('employees.show', $employee)->with('success', '役職を追加しました。');
    }

    public function end(EndHistoryRequest $request, EmployeePosition $employeePosition): RedirectResponse
    {
        $this->authorize('manageHistory', $employeePosition->employee);

        // 既に終了しているものは、修正不可。
        abort_if($employeePosition->end_date !== null, 422);

        $employeePosition->update($request->validated());

        return redirect()->route('employees.show', $employeePosition->employee_id)->with('success', '役職を終了しました。');
    }
}
