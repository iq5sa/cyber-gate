<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamResource\Pages;
use App\Models\Exam;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;


class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;
    protected static string|null|UnitEnum $navigationGroup = 'نظام الدورات';
    protected static ?string $label = "اختبار/امتحان";
    protected static ?string $pluralLabel = "الاختبارات";
    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('course_id')
                ->label('الدورة')
                ->relationship('course', 'title')
                ->unique(ignoreRecord: true)
                ->validationMessages(['unique' => 'لهذه الدورة اختبار بالفعل.'])
                ->required(),

            TextInput::make('title')
                ->label('عنوان الاختبار')
                ->required(),

            TextInput::make('passing_score')
                ->integer()
                ->minValue(1)
                ->maxValue(100)
                ->required()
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
                Tables\Columns\IconColumn::make('ready')
                    ->label('جاهز للمتدربين')
                    ->tooltip('يحتاج كل سؤال إلى إجابة صحيحة واحدة على الأقل')
                    ->state(fn (Exam $record): bool => $record->isReady())
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->missingBulkProcessingFailureNotificationMessage('لا يمكن حذف اختبار فيه نتائج متدربين.')
                ])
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
