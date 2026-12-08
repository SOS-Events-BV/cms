<?php

namespace SOSEventsBV\Cms\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use SOSEventsBV\Cms\Resources\Users\UserResource;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('cms::users.sections.account'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('cms::common.name'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label(__('cms::users.email'))
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        // The password can only be set when creating the user, afterwards the user changes it
                        // themselves via "Forgot password", or logs in with Microsoft
                        TextInput::make('password')
                            ->label(__('cms::users.password'))
                            ->password()
                            ->revealable()
                            ->required()
                            ->rule(Password::default())
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->visibleOn('create'),

                        TextEntry::make('login_method')
                            ->hiddenOn('create')
                            ->label(__('cms::users.login_method'))
                            ->state(fn (?Model $record): string => UserResource::usesMicrosoftLogin($record)
                                ? __('cms::users.helpers.microsoft_login')
                                : __('cms::users.helpers.password'))
                            ->icon(fn (?Model $record): string|Heroicon => UserResource::usesMicrosoftLogin($record) ? 'cms-microsoft' : Heroicon::OutlinedKey)
                            ->color('gray')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(__('cms::users.sections.roles'))
                    ->description(__('cms::users.helpers.roles'))
                    ->schema([
                        // Roles of Microsoft users are overwritten by Microsoft Entra ID on every login
                        CheckboxList::make('roles')
                            ->hiddenLabel()
                            ->options(UserResource::getRoleOptions())
                            ->descriptions(fn (): array => collect(UserResource::ROLES)
                                ->mapWithKeys(fn (string $role): array => [$role => __("cms::users.role_descriptions.{$role}")])
                                ->all())
                            ->required()
                            ->disabled(fn (?Model $record): bool => UserResource::usesMicrosoftLogin($record))
                            ->hint(fn (?Model $record): ?string => UserResource::usesMicrosoftLogin($record) ? __('cms::users.helpers.roles_microsoft') : null)
                            ->hintIcon(fn (?Model $record): ?Heroicon => UserResource::usesMicrosoftLogin($record) ? Heroicon::InformationCircle : null),
                    ])
                    ->columnSpanFull(),

                Grid::make(2)
                    ->hiddenOn('create')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('cms::common.created_at'))
                            ->dateTime('d-m-Y H:i')
                            ->color('gray'),

                        TextEntry::make('updated_at')
                            ->label(__('cms::common.updated_at'))
                            ->dateTime('d-m-Y H:i')
                            ->color('gray'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
