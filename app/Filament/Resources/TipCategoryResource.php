<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TipCategoryResource\Pages;
use App\Models\TipCategory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class TipCategoryResource extends Resource
{
    protected static ?string $model = TipCategory::class;

    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-squares-2x2';

    public static function getNavigationLabel(): string
    {
        return __("dashboard.navigation.tips_category");
    }

    public static function getPluralLabel(): ?string
    {
        return  __("dashboard.navigation.tips_category");
    }

    public static function getLabel(): ?string
    {
        return __("dashboard.navigation.category");
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('اسم التصنيف')
                    ->required()
                    ->maxLength(255),

                TextInput::make('slug')
                    ->label('الرابط (Slug)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('slug'),
                Tables\Columns\TextColumn::make('created_at')->since(),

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
            'index' => Pages\ListTipCategories::route('/'),
            'create' => Pages\CreateTipCategory::route('/create'),
            'edit' => Pages\EditTipCategory::route('/{record}/edit'),
        ];
    }
}
