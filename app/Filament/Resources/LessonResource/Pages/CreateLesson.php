<?php

namespace App\Filament\Resources\LessonResource\Pages;

use App\Filament\Resources\LessonResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLesson extends CreateRecord
{
    protected static string $resource = LessonResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['course_id'] = $data['course_id'] ?: request()->integer('course_id');

        return $data;
    }

    protected function fillForm(): void
    {
        $this->form->fill([
            'course_id' => request()->integer('course_id') ?: null,
        ]);
    }
}
