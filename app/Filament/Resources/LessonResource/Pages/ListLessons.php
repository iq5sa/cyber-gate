<?php

namespace App\Filament\Resources\LessonResource\Pages;

use App\Filament\Resources\LessonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLessons extends ListRecords
{
    protected static string $resource = LessonResource::class;

    protected function getHeaderActions(): array
    {
        $selectedCourseId = data_get($this->tableFilters, 'course_id.value');

        return [
            Actions\CreateAction::make()
                ->label('إضافة درس')
                ->url(fn (): string => static::getResource()::getUrl('create', array_filter([
                    'course_id' => $selectedCourseId,
                ]))),
        ];
    }
}
