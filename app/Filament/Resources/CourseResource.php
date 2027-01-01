<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Models\Course;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Storage;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use MWGuerra\FileManager\Schemas\Components\FileManagerEmbed;


class CourseResource extends Resource
{
    protected static ?string $model = Course::class;
    protected static string|null|\UnitEnum $navigationGroup = 'نظام الدورات';
    protected static string|null|\BackedEnum $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $label = "دورة";
    protected static ?string $pluralLabel = "الدورات التدريبية";

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Wizard::make([
                Wizard\Step::make('معلومات الدورة')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('اسم الدورة')
                                    ->required()
                                    ->live(),

                                Select::make('category_id')
                                    ->label('التصنيف')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                            ]),

                        RichEditor::make('description')
                            ->label('الوصف الكامل')
                            ->columnSpanFull(),
                    ]),

                Wizard\Step::make('الدروس')
                    ->description('بعد اختيار بيانات الدورة، أضف دروسها هنا')
                    ->schema([
                        Repeater::make('lessons')
                            ->label('الدروس')
                            ->relationship()
                            ->orderColumn('order')
                            ->collapsible()
                            ->cloneable()
                            ->reorderable()
                            ->itemLabel(fn ($state) => $state['title'] ?? 'درس جديد')
                            ->schema([
                                Wizard::make([
                                    Wizard\Step::make('بيانات الدرس')
                                        ->schema([
                                            TextInput::make('title')
                                                ->label('العنوان')
                                                ->required(),

                                            RichEditor::make('content')
                                                ->label('محتوى الدرس')
                                                ->columnSpanFull(),
                                        ])
                                        ->columns(1),

                                    Wizard\Step::make('اختيار الفيديو')
                                        ->description('اختر الفيديو من مستعرض الملفات داخل نافذة موسعة')
                                        ->schema([
                                            FileManagerEmbed::make()
                                                ->height('400px')
                                                ->disk('public')
                                                ->sidebarRootLabel('Storage')
                                                ->breadcrumbsRootLabel('Root')
                                                ->hideSidebar(),
                                        ])
                                        ->columns(1),
                                ])->columnSpanFull(),
                            ])
                            ->columns()
                            ->defaultItems(1),
                    ]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table

            ->columns([

                Tables\Columns\TextColumn::make('title')->label('الدورة')->searchable(),
                Tables\Columns\TextColumn::make('category.name')->label('التصنيف'),
//                Tables\Columns\IconColumn::make('is_active')->label('نشطة')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->label('تاريخ الإنشاء')->dateTime(),
            ])
            ->filters([

            ])
            ->recordActions([
                EditAction::make(),
                EditAction::make('lessons')

                    ->label('الدروس')

                    ->icon('heroicon-o-book-open')

                    ->color('info')

                    ->url(fn ($record) => route('filament.admin.resources.courses.edit', $record))

                    ->badge(fn ($record) => $record->lessons()->count())

                    ->tooltip('عرض الدروس')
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
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }

    protected static function getVideoDirectories(): array
    {
        return collect(Storage::disk('public')->allFiles('videos/courses'))
            ->filter(fn (string $path) => in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['mp4', 'ogg', 'webm']))
            ->map(fn (string $path) => dirname($path))
            ->unique()
            ->sort()
            ->mapWithKeys(fn (string $directory) => [$directory => str_replace('videos/', '', $directory)])
            ->all();
    }

    protected static function getVideosForDirectory(?string $directory): array
    {
        if (blank($directory)) {
            return [];
        }

        return collect(Storage::disk('public')->files($directory))
            ->filter(fn (string $path) => in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['mp4', 'ogg', 'webm']))
            ->sort()
            ->mapWithKeys(fn (string $path) => [$path => basename($path)])
            ->all();
    }

    protected static function getFirstVideoDirectory(): ?string
    {
        return array_key_first(static::getVideoDirectories());
    }

    protected static function getVideoDescriptionsForDirectory(?string $directory): array
    {
        if (blank($directory)) {
            return [];
        }

        return collect(Storage::disk('public')->files($directory))
            ->filter(fn (string $path) => in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['mp4', 'ogg', 'webm']))
            ->sort()
            ->mapWithKeys(fn (string $path) => [$path => $path])
            ->all();
    }

    protected static function getDirectorySummary(?string $directory): string
    {
        if (blank($directory)) {
            return 'لا يوجد مجلد محدد';
        }

        $filesCount = count(static::getVideosForDirectory($directory));

        return "{$directory} يحتوي على {$filesCount} ملف فيديو";
    }
}
