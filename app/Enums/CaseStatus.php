<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CaseStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Closed = 'closed';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'جديد',
            self::InProgress => 'قيد المعالجة',
            self::Closed => 'مغلق',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'warning',
            self::InProgress => 'info',
            self::Closed => 'gray',
        };
    }

    public function canBecome(self $next): bool
    {
        return match ($this) {
            self::New => $next !== self::New,
            self::InProgress => $next === self::Closed,
            self::Closed => $next === self::InProgress,
        };
    }
}
