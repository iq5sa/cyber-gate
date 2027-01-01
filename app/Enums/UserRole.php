<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel
{
    case Admin = 'admin';
    case Responder = 'responder';
    case Editor = 'editor';
    case Learner = 'learner';

    public function getLabel(): string
    {
        return __("dashboard.roles.$this->value");
    }

    /**
     * Roles that can handle incident cases.
     *
     * @return list<self>
     */
    public static function caseHandlers(): array
    {
        return [self::Admin, self::Responder];
    }
}
