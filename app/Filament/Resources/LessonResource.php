<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonResource\Pages;
use App\Models\Course;
use App\Models\Lesson;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;
    protected static string|null|UnitEnum $navigationGroup = 'نظام الدورات';
    protected static ?string $label = "درس/مادة";
    protected static ?string $pluralLabel = "الدروس";
    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Wizard::make([
                Wizard\Step::make('اختيار الدورة')
                    ->schema([
                        Select::make('course_id')
                            ->label('الدورة')
                            ->relationship('course', 'title')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),
                    ]),

                Wizard\Step::make('بيانات الدرس')
                    ->schema([
                        TextInput::make('title')
                            ->label('عنوان الدرس')
                            ->required(),

                        RichEditor::make('content')
                            ->label('المحتوى')
                            ->fileAttachmentsVisibility('public'),

                        TextInput::make('video_url')
                            ->label('رابط الفيديو'),

                        TextInput::make('order')
                            ->numeric()
                            ->label('الترتيب'),
                    ])
                    ->columns(),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('order')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('الدرس'),
                Tables\Columns\TextColumn::make('course.title')->label('الدورة'),
                Tables\Columns\TextColumn::make('order')->label('الترتيب'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('course_id')
                    ->label('الدورة')
                    ->options(fn (): array => Course::query()->orderBy('title')->pluck('title', 'id')->all())
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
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
            'index' => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'edit' => Pages\EditLesson::route('/{record}/edit'),
        ];
    }
}
