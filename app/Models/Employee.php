<?php

namespace App\Models;

use App\Enums\EmployeeStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'user_id',
        'employee_code',
        'name',
        'email',
        'status',
        'joined_at',
        'retired_at',
    ];

    protected $casts = [
            'status' => EmployeeStatus::class,
            'joined_at' => 'date:Y-m-d',
            'retired_at' => 'date:Y-m-d',
    ];

    // 社員の役職の履歴全てを取得する
    public function employeePositions(): HasMany
    {
        return $this->HasMany(EmployeePosition::class);
    }

    // 現在の役職だけを取得する
    public function currentEmployeePositions(): HasMany
    {
        return $this->employeePositions()->whereNull('end_date');
    }

    // 社員の今までの部署を取得する
    public function departmentHistories(): HasMany
    {
        return $this->hasMany(DepartmentHistory::class);
    }

    // 現在の部署をだけを取得する
    public function currentDepartmentHistories(): HasMany
    {
        return $this->departmentHistories()->whereNull('end_date');
    }
}
