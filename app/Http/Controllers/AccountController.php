<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function create(): View
    {
        $employees = Employee::whereNull('user_id')->orderBy('employee_code')->get();

        return view('auth.register', compact('employees'));
    }

    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $employee = Employee::findOrFail($request->employee_id);

            DB::transaction(function () use ($request, $employee) {
                $user = User::create([
                    'name' => $employee->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                ]);

                $employee->update(['user_id' => $user->id]);
            });

            return redirect()->route('employees.show', $employee)
                ->with('success', 'アカウントを作成しました。');
    }
}
