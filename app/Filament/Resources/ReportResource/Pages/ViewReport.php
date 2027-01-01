<?php

namespace App\Filament\Resources\ReportResource\Pages;

use App\Enums\CaseStatus;
use App\Enums\UserRole;
use App\Filament\Resources\ReportResource;
use App\Models\Report;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Pages\ViewRecord;

class ViewReport extends ViewRecord
{
    protected static string $resource = ReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('assign')->label('إسناد')->icon('heroicon-o-user-plus')->color('gray')
                ->authorize('update')
                ->fillForm(fn (Report $record) => ['assigned_to' => $record->assigned_to])
                ->schema([
                    Select::make('assigned_to')->label('المسؤول عن الحالة')->placeholder('غير مسندة')
                        ->options(fn () => User::whereIn('role', UserRole::caseHandlers())->orderBy('name')->pluck('name', 'id')),
                ])
                ->action(fn (Report $record, array $data) => $record->assignTo(User::find($data['assigned_to']), auth()->user())),

            Action::make('note')->label('إضافة ملاحظة')->icon('heroicon-o-pencil-square')->color('gray')
                ->authorize('update')
                ->modalDescription('الملاحظات داخلية ولا تظهر لمقدّم البلاغ.')
                ->schema([Textarea::make('body')->label('الملاحظة')->required()->maxLength(5000)->rows(5)])
                ->action(fn (Report $record, array $data) => $record->addNote($data['body'], auth()->user())),

            $this->statusAction('start', 'بدء المعالجة', CaseStatus::InProgress)
                ->visible(fn (Report $record) => $record->status === CaseStatus::New),

            $this->statusAction('close', 'إغلاق', CaseStatus::Closed)
                ->schema([
                    Textarea::make('outcome')->label('نتيجة المعالجة')->required()->maxLength(5000)->rows(4)
                        ->helperText('تظهر للموظفين فقط.'),
                ]),

            $this->statusAction('reopen', 'إعادة فتح', CaseStatus::InProgress)
                ->requiresConfirmation()
                ->visible(fn (Report $record) => $record->status === CaseStatus::Closed),
        ];
    }

    private function statusAction(string $name, string $label, CaseStatus $status): Action
    {
        return Action::make($name)->label($label)
            ->authorize('update')
            ->visible(fn (Report $record) => $record->status->canBecome($status))
            ->action(fn (Report $record, array $data) => $record->changeStatus($status, auth()->user(), $data['outcome'] ?? null));
    }
}
