<?php

namespace SOSEventsBV\Cms\Resources\Users;

use BackedEnum;
use DutchCodingCompany\FilamentSocialite\Models\SocialiteUser;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Override;
use SOSEventsBV\Cms\Enums\NavigationGroup;
use SOSEventsBV\Cms\Resources\Users\Pages\CreateUser;
use SOSEventsBV\Cms\Resources\Users\Pages\EditUser;
use SOSEventsBV\Cms\Resources\Users\Pages\ListUsers;
use SOSEventsBV\Cms\Resources\Users\Schemas\UserForm;
use SOSEventsBV\Cms\Resources\Users\Tables\UsersTable;
use UnitEnum;

class UserResource extends Resource
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Settings;

    /**
     * The roles that can be assigned in the CMS, the same roles as the app roles in Microsoft Entra ID.
     *
     * @var array<int, string>
     */
    public const array ROLES = ['admin', 'editor'];

    /**
     * Use the user model of the authentication provider, so the website's own User model is used.
     */
    #[Override]
    public static function getModel(): string
    {
        return config('auth.providers.users.model');
    }

    #[Override]
    public static function getModelLabel(): string
    {
        return __('cms::users.user');
    }

    #[Override]
    public static function getPluralModelLabel(): string
    {
        return __('cms::users.users');
    }

    /**
     * Only admins can manage users, and nobody can delete their own account.
     * Authorized here instead of in a policy, so the website's own UserPolicy stays untouched.
     */
    #[Override]
    public static function getAuthorizationResponse(string|UnitEnum $action, ?Model $record = null): Response
    {
        $user = Auth::user();

        // Only admins can access the user panel
        if (! $user?->hasRole('admin')) {
            return Response::deny();
        }

        // You can't delete yourself
        if ($action === 'delete' && $record?->is($user)) {
            return Response::deny();
        }

        return Response::allow();
    }

    /**
     * Get the options for the roles, with the translated label of each role.
     *
     * @return array<string, string>
     */
    public static function getRoleOptions(): array
    {
        return collect(static::ROLES)
            ->mapWithKeys(fn(string $role): array => [$role => __("cms::users.roles.{$role}")])
            ->all();
    }

    /**
     * Whether the user logs in with Microsoft. The name, roles and avatar of these users are synced from
     * Microsoft Entra ID on every login, and their password is managed at Microsoft.
     */
    public static function usesMicrosoftLogin(?Model $record): bool
    {
        if (! $record?->exists) {
            return false;
        }

        return SocialiteUser::query()
            ->where('user_id', $record->getKey())
            ->where('provider', 'microsoft')
            ->exists();
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
