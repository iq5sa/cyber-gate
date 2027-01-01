<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Enums\UserRole;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-users';

    public static function getLabel(): ?string
    {
        return __("dashboard.users.label");
    }

    public static function getPluralLabel(): ?string
    {
        return __("dashboard.users.plural_label");
    }

    public static function getNavigationLabel(): string
    {
        return __("dashboard.users.plural_label");
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(100)->label(__("dashboard.users.name")),

            TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)->label(__("dashboard.users.email")),

            TextInput::make('password')
                ->label(__("dashboard.users.password"))
                ->type('password')
                ->dehydrateStateUsing(fn ($state) => !empty($state) ? Hash::make($state) : null)
                ->dehydrated(fn ($state) => filled($state))
                ->maxLength(255)
                ->required(fn (string $operation): bool => $operation === 'create'),


            // Locked on your own account, so an admin can't lock everyone out
            Select::make('role')
                ->label(__('dashboard.users.role'))
                ->options(UserRole::class)
                ->default(UserRole::Learner)
                ->selectablePlaceholder(false)
                ->required()
                ->disabled(fn (?User $record) => $record?->is(auth()->user()) ?? false),

//            DateTimePicker::make('email_verified_at')
//                ->label('Email Verified At')
//                ->nullable(),

            TextInput::make('remember_token')
                ->maxLength(100)
                ->hidden(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->label(__("dashboard.users.name")),
            TextColumn::make('email')->searchable()->label(__("dashboard.users.email")),
            TextColumn::make('role')->badge()->label(__("dashboard.users.role")),
            TextColumn::make('email_verified_at')->searchable()->label(__("dashboard.users.email_verified_at")),
            TextColumn::make('created_at')->searchable()->label(__("dashboard.users.created_at"))->since(),
//            DateTimePicker::make('email_verified_at'),
//            DateTimePicker::make('created_at'),
        ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->authorizeIndividualRecords('delete')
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
