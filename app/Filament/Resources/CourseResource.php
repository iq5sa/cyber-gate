<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Models\Course;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;

use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use MWGuerra\FileManager\Enums\FileType;
use MWGuerra\FileManager\Models\FileSystemItem;
use MWGuerra\FileManager\Schemas\Components\FileManagerEmbed;
use UnitEnum;


class CourseResource extends Resource
{
    protected static ?string $model = Course::class;
    protected static string|null|UnitEnum $navigationGroup = 'نظام الدورات';
    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $label = "دورة";
    protected static ?string $pluralLabel = "الدورات التدريبية";

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Wizard::make([
                Wizard\Step::make('معلومات الدورة')
                    ->schema([
                        Grid::make()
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

                        Toggle::make('is_active')
                            ->label('ظاهرة للمتدربين')
                            ->default(true),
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
                                                ->fileAttachmentsVisibility('public')
                                                ->columnSpanFull(),
                                        ])
                                        ->columns(1),

                                    Wizard\Step::make('اختيار الفيديو')
                                        ->description('ارفع الفيديو في مستعرض الملفات، ثم اختره من القائمة')
                                        ->schema([
                                            Select::make('video_url')
                                                ->label('فيديو الدرس')
                                                ->options(fn (?string $state): array => self::videoOptions($state))
                                                ->searchable(),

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

    /**
     * Videos from the file manager, plus the current value when it is an outside link.
     */
    private static function videoOptions(?string $current): array
    {
        $options = FileSystemItem::query()
            ->where('file_type', FileType::Video->value)
            ->whereNotNull('storage_path')
            ->orderBy('name')
            ->pluck('name', 'storage_path')
            ->all();

        return filled($current) ? $options + [$current => $current] : $options;
    }

    public static function table(Table $table): Table
    {
        return $table

            ->columns([

                Tables\Columns\TextColumn::make('title')->label('الدورة')->searchable(),
                Tables\Columns\TextColumn::make('category.name')->label('التصنيف'),
                Tables\Columns\IconColumn::make('is_active')->label('نشطة')->boolean(),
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
                    DeleteBulkAction::make()
                        ->missingBulkProcessingFailureNotificationMessage('لا يمكن حذف الدورات التي فيها نتائج اختبار.'),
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



}
