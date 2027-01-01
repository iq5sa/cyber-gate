<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamAttemptResource\Pages;
use App\Models\ExamAttempt;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class ExamAttemptResource extends Resource
{
    protected static ?string $model = ExamAttempt::class;
    protected static string|null|UnitEnum $navigationGroup = 'نظام الدورات';
    protected static ?string $label = "	نتائج الاختبارات";
    protected static ?string $pluralLabel = "نتائج الاختبارات";
    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    /** Attempts come from learners taking the exam. */
    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('المستخدم'),
                Tables\Columns\TextColumn::make('exam.title')->label('الاختبار'),
                Tables\Columns\TextColumn::make('score')->label('النتيجة')->suffix('%'),

                Tables\Columns\TextColumn::make('result')
                    ->label('التقييم')
                    ->badge()
                    ->formatStateUsing(fn (ExamAttempt $record): string => $record->resultLabel())
                    ->colors([
                        'success' => 'excellent',
                        'info' => 'very_good',
                        'warning' => 'good',
                        'danger' => 'failed',
                    ]),

                Tables\Columns\TextColumn::make('submitted_at')->label('تاريخ التقديم')->dateTime(),

            ])
            ->filters([
                //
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
            'index' => Pages\ListExamAttempts::route('/'),
            'create' => Pages\CreateExamAttempt::route('/create'),
            'edit' => Pages\EditExamAttempt::route('/{record}/edit'),
        ];
    }
}
