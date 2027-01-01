<?php

namespace App\Filament\Resources\ExamResource\Pages;

use App\Filament\Resources\ExamResource;
use App\Models\Exam;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditExam extends EditRecord
{
    protected static string $resource = ExamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->before(function (Actions\DeleteAction $action, Exam $record): void {
                    if ($record->attempts()->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('لا يمكن حذف اختبار فيه نتائج متدربين.')
                            ->send();

                        $action->halt();
                    }
                }),
        ];
    }
}
