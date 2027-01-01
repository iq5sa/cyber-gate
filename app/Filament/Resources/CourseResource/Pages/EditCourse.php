<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use App\Models\Course;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditCourse extends EditRecord
{
    protected static string $resource = CourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->before(function (Actions\DeleteAction $action, Course $record): void {
                    if ($record->exam?->attempts()->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('لا يمكن حذف دورة فيها نتائج اختبار. يمكنك إخفاؤها عن المتدربين بدلًا من ذلك.')
                            ->send();

                        $action->halt();
                    }
                }),
        ];
    }
}
