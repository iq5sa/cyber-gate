<?php

namespace App\Filament\Resources\QuestionResource\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AnswersRelationManager extends RelationManager
{
    protected static string $relationship = 'answers';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('answer')->required()->label('الإجابة'),
            Toggle::make('is_correct')->label('صحيحة'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('answer')->label('الإجابة'),
            Tables\Columns\IconColumn::make('is_correct')->boolean()->label('صحيحة'),
        ])
            ->headerActions([
                CreateAction::make()->label('إضافة إجابة'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
