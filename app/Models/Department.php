<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'parent_id',
        'name',
        'code',
        'sort_order',
    ];

    // 親部署を取得
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    // 子部署を表示順で取得
    public function children(): HasMany
    {
        return $this->hasMany(Department::class, 'parent_id')->orderBy('sort_order');
    }

    // この部署の今までいた人、今いる人全員の履歴を取得
    public function histories(): HasMany
    {
        return $this->hasMany(DepartmentHistory::class);
    }

    // 現在この部署に所属している人の履歴のみを取得
    public function currentHistories(): HasMany
    {
        return $this->Histories()->whereNull('end_date');
    }
}
