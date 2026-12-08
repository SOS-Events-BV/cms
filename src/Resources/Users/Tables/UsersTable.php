<?php

namespace SOSEventsBV\Cms\Resources\Users\Tables;

use DutchCodingCompany\FilamentSocialite\Models\SocialiteUser;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use SOSEventsBV\Cms\Resources\Users\UserResource;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // Load whether the user logs in with Microsoft in the same query, instead of a query per row
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->addSelect([
                'uses_microsoft_login' => SocialiteUser::query()
                    ->selectRaw('1')
                    ->whereColumn('user_id', $query->getModel()->getQualifiedKeyName())
                    ->where('provider', 'microsoft')
                    ->limit(1),
            ]))
            ->columns([
                ImageColumn::make('avatar')
                    ->label('')
                    ->circular()
                    ->imageSize(32)
                    ->defaultImageUrl(fn (Model $record): string => filament()->getUserAvatarUrl($record)),

                TextColumn::make('name')
                    ->label(__('cms::common.name'))
                    ->description(fn (Model $record): ?string => $record->is(Auth::user()) ? __('cms::users.you') : null)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label(__('cms::users.email'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('roles')
                    ->label(__('cms::users.roles_label'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => UserResource::getRoleOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => $state === 'admin' ? 'primary' : 'gray')
                    ->placeholder(__('cms::users.no_roles')),

                IconColumn::make('uses_microsoft_login')
                    ->label(__('cms::users.microsoft'))
                    ->boolean()
                    ->state(fn (Model $record): bool => (bool) $record->uses_microsoft_login)
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label(__('cms::common.created_at'))
                    ->dateTime('d-m-Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(__('cms::common.updated_at'))
                    ->dateTime('d-m-Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->filters([
                SelectFilter::make('roles')
                    ->label(__('cms::users.roles_label'))
                    ->options(UserResource::getRoleOptions())
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $query, string $role): Builder => $query->whereJsonContains('roles', $role),
                    )),

                TernaryFilter::make('microsoft')
                    ->label(__('cms::users.filters.microsoft'))
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereIn($query->getModel()->getQualifiedKeyName(), self::microsoftUserIds()),
                        false: fn (Builder $query): Builder => $query->whereNotIn($query->getModel()->getQualifiedKeyName(), self::microsoftUserIds()),
                    ),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Never delete the logged-in user, also not when selected in a bulk action
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords(fn (Model $record): bool => UserResource::canDelete($record)),
                ]),
            ]);
    }

    /**
     * Subquery with the ids of the users that log in with Microsoft.
     *
     * @return Builder<SocialiteUser>
     */
    protected static function microsoftUserIds(): Builder
    {
        return SocialiteUser::query()
            ->select('user_id')
            ->where('provider', 'microsoft');
    }
}
