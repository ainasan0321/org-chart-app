<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    /**
     * Determine whether the user can view any models.
     */

    // 社員と紐づいたユーザーのみ
    public function viewAny(User $user): bool
    {
        return $user->employee !== null;
    }

    /**
     * Determine whether the user can view the model.
     */

    // 社員と紐づいたユーザーのみ
    public function view(User $user, Employee $employee): bool
    {
        return $user->employee !== null;
    }

    /**
     * Determine whether the user can create models.
     */

    // 登録は、人事部のみ
    public function create(User $user): bool
    {
        return $user->isHr();
    }

    /**
     * Determine whether the user can update the model.
     */

    // 編集: 人事部、または本人
    public function update(User $user, Employee $employee): bool
    {
        return $user->isHr() || $employee->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */

    // 削除は、人事部のみ
    public function delete(User $user, Employee $employee): bool
    {
        return $user->isHr();
    }

    /**
     * Determine whether the user can isGeneralAffairs the model.
     */

    // 異動・昇進(所属・役職の追加と終了): 人事部のみ
    public function manageHistory(User $user, Employee $employee): bool
    {
        return $user->isHr();
    }

}
