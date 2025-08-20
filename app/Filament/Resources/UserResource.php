<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationLabel = '用戶管理';
    
    protected static ?string $modelLabel = '用戶';
    
    protected static ?string $pluralModelLabel = '用戶';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('姓名')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label('電子信箱')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->label('密碼')
                    ->password()
                    ->required(fn (string $context): bool => $context === 'create')
                    ->minLength(8)
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->confirmed()
                    ->label(fn (string $context): string => $context === 'edit' ? '新密碼' : '密碼'),
                Forms\Components\Select::make('roles')
                    ->label('角色')
                    ->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Model $record) => __('roles.' . $record->name))
                    ->multiple()
                    ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('姓名')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('電子信箱')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('roles.name')
                    ->label('角色')
                    ->formatStateUsing(fn ($state): string => is_string($state) ? __('roles.' . $state) : $state)
                    ->color('primary'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('建立時間')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('users.view_any');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('users.create');
    }

    public static function canEdit(Model $record): bool
    {
        $currentUser = auth()->user();

        // 使用者永遠可以編輯自己的個人資料
        if ($record->is($currentUser)) {
            return true;
        }

        // 防止非 Admin 使用者編輯 Admin 使用者
        if ($record->hasRole('Admin')) {
            return $currentUser->hasRole('Admin');
        }

        // 對於非 Admin 使用者，檢查當前使用者是否為 Admin 或擁有特定權限
        return $currentUser->hasRole('Admin') || $currentUser->can('users.edit');
    }

    public static function canDelete(Model $record): bool
    {
        // 防止刪除自己或任何擁有 'Admin' 角色的使用者
        if ($record->is(auth()->user()) || $record->hasRole('Admin')) {
            return false;
        }
        return auth()->user()->hasRole('Admin') || auth()->user()->can('users.delete');
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('users.delete_any');
    }
}