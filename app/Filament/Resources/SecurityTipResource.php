<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SecurityTipResource\Pages;
use App\Models\SecurityTip;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SecurityTipResource extends Resource
{
    protected static ?string $model = SecurityTip::class;

    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-film';

    public static function getNavigationLabel(): string
    {
        return __('dashboard.navigation.security_tips');
    }

    public static function getPluralLabel(): ?string
    {
        return __('dashboard.navigation.security_tips');
    }

    public static function getLabel(): ?string
    {
        return __('dashboard.navigation.tips');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('التفاصيل الأساسية')
                    ->collapsible()
                    ->description('ادخل التفاصيل الأساسية لهذا المحتوى.')
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                TextInput::make('title')
                                    ->label('العنوان')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->maxLength(255)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? '')))
                                    ->columnSpanFull(),

                                TextInput::make('slug')
                                    ->label('الرابط (Slug)')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->helperText('يمكن تعديل الرابط يدوياً إذا رغبت.')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpan(1),

                Section::make('حالة وتاريخ النشر')
                    ->collapsible()
                    ->schema([
                        ToggleButtons::make('is_published')
                            ->label('اختر حالة النشر')
                            ->inline()
                            ->boolean('نشر', 'مسودة')
                            ->colors([
                                0 => 'info',
                                1 => 'success',
                            ])
                            ->icons([
                                0 => 'heroicon-o-pencil',
                                1 => 'heroicon-o-check-circle',
                            ])
                            ->default(false)
                            ->required(),

                        DateTimePicker::make('published_at')
                            ->native(false)
                            ->label('تاريخ النشر')
                            ->default(now())
                            ->helperText('يمكنك تعديل تاريخ إنشاء المحتوى إذا رغبت.')
                            ->columnSpanFull(),
                    ])
                    ->grow()
                    ->columnSpan(1),

                //Posters section
                Section::make('الصورة الرئيسية والفيديو')
                    ->description('قم برفع الصورة الرئيسية والفيديو.')
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'lg' => 2,
                        ])
                            ->schema([
                                FileUpload::make('image')
                                    ->label('الصورة الرئيسة')
                                    ->image()
                                    ->imageEditor()
                                    ->imageAspectRatio('4:3')
                                    ->imagePreviewHeight('240')
                                    ->disk('public')
                                    ->directory('images')
                                    ->preserveFilenames()
                                    ->maxSize(5120)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->helperText('رفع JPG، PNG، WEBP بنسبة 4:3. الحجم الأقصى: 5 ميغابايت.')
                                    ->required()
                                    ->openable()
                                    ->downloadable()
                                    ->previewable()
                                    ->visibility('public'),

                                FileUpload::make('video_path')
                                    ->label('ملف الفيديو')
                                    ->disk('public')
                                    ->directory('videos')
                                    ->acceptedFileTypes(['video/mp4', 'video/ogg', 'video/webm'])
                                    ->maxSize(2048000)
                                    ->helperText('رفع MP4، OGG، WEBM. الحجم الأقصى: 2 جيجابايت.')
                                    ->openable()
                                    ->downloadable()
                                    ->previewable()
                                    ->visibility('public'),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                //Content section
                Section::make('المحتوى التفصيلي')
                    ->collapsible()
                    ->description('اكتب المحتوى الكامل مع معاينة قبل النشر.')
                    ->schema([
                        Tabs::make('Content')
                            ->tabs([
                                Tab::make('Write')
                                    ->label('المحتوى')
                                    ->schema([
                                        MarkdownEditor::make('content')
                                            ->hiddenLabel()
                                            ->live()
                                            ->minHeight('24rem')
                                            ->required()
                                            ->columnSpanFull(),
                                    ]),
                                Tab::make('Preview')
                                    ->label('معاينة')
                                    ->schema([
                                        TextEntry::make('preview')
                                            ->hiddenLabel()
                                            ->state(fn (Get $get): ?string => filled(trim((string) $get('content'))) ? $get('content') : null)
                                            ->markdown()
                                            ->prose()
                                            ->placeholder('لا توجد معاينة حتى الآن. ابدأ بكتابة المحتوى في تبويب المحتوى.')
                                            ->extraAttributes([
                                                'dir' => 'rtl',
                                                'class' => 'rounded-xl bg-white p-6 ring-1 ring-gray-950/5',
                                            ])
                                            ->columnSpanFull(),
                                    ]),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),


            ])
            ->columns([
                'default' => 1,
                'xl' => 2,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('الصورة'),
                Tables\Columns\TextColumn::make('title')->label(__('dashboard.general.title')),
                Tables\Columns\TextColumn::make('published_at')->label('تاريخ النشر')->date(),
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
            'index' => Pages\ListSecurityTips::route('/'),
            'create' => Pages\CreateSecurityTip::route('/create'),
            'edit' => Pages\EditSecurityTip::route('/{record}/edit'),
        ];
    }
}
