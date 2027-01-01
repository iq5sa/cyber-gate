<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamResource\Pages;
use App\Models\Exam;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;


class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;
    protected static string|null|\UnitEnum $navigationGroup = 'نظام الدورات';
    protected static ?string $label = "اختبار/امتحان";
    protected static ?string $pluralLabel = "الاختبارات";
    protected static string|null|\BackedEnum $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('course_id')
                ->label('الدورة')
                ->relationship('course', 'title')
                ->required(),

            TextInput::make('title')
                ->label('عنوان الاختبار')
                ->required(),

            TextInput::make('passing_score')
                ->numeric()
                ->default(60)
                ->label('درجة النجاح'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('الاختبار'),
                Tables\Columns\TextColumn::make('course.title')->label('الدورة'),
                Tables\Columns\TextColumn::make('passing_score')->label('درجة النجاح'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExams::route('/'),
            'create' => Pages\CreateExam::route('/create'),
            'edit' => Pages\EditExam::route('/{record}/edit'),
        ];
    }
}
