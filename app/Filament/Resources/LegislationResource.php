<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LegislationResource\Pages;
use App\Models\Legislation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\EditAction;


class LegislationResource extends Resource
{
    protected static ?string $model = Legislation::class;
    public static function getNavigationLabel(): string
    {
        return __("dashboard.legislations.plural_label");
    }

    public static function getPluralLabel(): ?string
    {
        return __("dashboard.legislations.plural_label");
    }

    public static function getLabel(): ?string
    {
        return __("dashboard.legislations.label");
    }

    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-book-open';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title')->label(__('dashboard.legislations.input_title'))->required(),
                Textarea::make('description')->label(__('dashboard.legislations.input_description')),
                FileUpload::make('pdf_path')->label(__('dashboard.legislations.pdf_input'))
                    ->hint(" ملف PDF")
                    ->acceptedFileTypes(['application/pdf'])
                    ->directory('legislations')
                    ->visibility('public')
                    ->required(),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('description'),
                Tables\Columns\TextColumn::make('pdf_path'),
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
            'index' => Pages\ListLegislations::route('/'),
            'create' => Pages\CreateLegislation::route('/create'),
            'edit' => Pages\EditLegislation::route('/{record}/edit'),
        ];
    }
}
