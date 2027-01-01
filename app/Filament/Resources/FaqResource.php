<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    public static function getNavigationLabel(): string
    {
        return __("dashboard.faqs.plural_label");
    }

    public static function getPluralLabel(): ?string
    {
        return __("dashboard.faqs.plural_label");
    }


    public static function getLabel(): ?string
    {
        return __("dashboard.faqs.label");
    }

    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('question')
                    ->required()
                    ->label("السؤال"),
                Textarea::make('answer')
                    ->required()
                    ->label("الجواب"),
                Toggle::make('is_active')
                    ->label('هل يظهر هذا السؤال؟')
                    ->helperText('عند التفعيل سيظهر السؤال في صفحة الأسئلة الشائعة'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question')
                    ->label('السؤال')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('answer')
                    ->label('الإجابة')
                    ->limit(50),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('ظاهر')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime(),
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
            'index' => Pages\ListFaqs::route('/'),
//            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}
