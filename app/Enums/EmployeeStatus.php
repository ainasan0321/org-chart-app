<?php

namespace App\Enums;

enum EmployeeStatus: string
{
    case Active = 'active';
    case Resigning = 'resigning';
    case Leave = 'leave';
    case MaternityLeave = 'maternityLeave';
    case Retired = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::Active => '在籍',
            self::Resigning => '退職予定',
            self::Leave => '休職中',
            self::MaternityLeave =>'産休中',
            self::Retired => '退職済',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Active => 'bg-green-100 text-green-800',
            self::Resigning => 'bg-amber-100 text-amber-800',
            self::Leave => 'bg-purple-100 text-purple-800',
            self::MaternityLeave => 'bg-pink-100 text-pink-800',
            self::Retired => 'bg-gray-200 text-gray-600',
        };
    }

    public function isCurrentMember(): bool
    {
        return $this !== self::Retired;
    }
}