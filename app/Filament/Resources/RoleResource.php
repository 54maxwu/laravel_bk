<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;
class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    
    protected static ?string $navigationLabel = '角色管理';
    
    protected static ?string $modelLabel = '角色';
    
    protected static ?string $pluralModelLabel = '角色';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('角色名稱')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Forms\Components\Select::make('permissions')
                    ->label('權限')
                    ->relationship('permissions', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Model $record) => __('permissions.' . $record->name))
                    ->multiple()
                    ->searchable()
                    ->options(function ($record) {
                        $query = \Spatie\Permission\Models\Permission::query();
                        
                        // 如果是編輯模式，排除已選中的權限
                        if ($record && $record->exists) {
                            $selectedPermissionIds = $record->permissions()->pluck('permissions.id')->toArray();
                            $query->whereNotIn('id', $selectedPermissionIds);
                        }
                        
                        return $query->get()->mapWithKeys(function ($permission) {
                            return [$permission->id => __('permissions.' . $permission->name)];
                        })->toArray();
                    })
                    ->getSearchResultsUsing(function (string $search, $record) {
                        $query = \Spatie\Permission\Models\Permission::query()
                            ->where('name', 'like', "%{$search}%");
                        
                        // 如果是編輯模式，排除已選中的權限
                        if ($record && $record->exists) {
                            $selectedPermissionIds = $record->permissions()->pluck('permissions.id')->toArray();
                            $query->whereNotIn('id', $selectedPermissionIds);
                        }
                        
                        return $query->limit(50)->get()->mapWithKeys(function ($permission) {
                            return [$permission->id => __('permissions.' . $permission->name)];
                        })->toArray();
                    })
                    ->getOptionLabelsUsing(function (array $values) {
                        return \Spatie\Permission\Models\Permission::query()
                            ->whereIn('id', $values)
                            ->get()
                            ->mapWithKeys(function ($permission) {
                                return [$permission->id => __('permissions.' . $permission->name)];
                            })->toArray();
                    })
                    ->helperText('提示：可以使用搜尋功能快速找到所需權限'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('角色名稱')
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => __('roles.' . $state)),
                Tables\Columns\BadgeColumn::make('permissions')
                    ->label('權限')
                    ->formatStateUsing(function ($record) {
                        if (!$record || !$record->permissions) {
                            return '';
                        }
                        
                        return $record->permissions->map(function ($permission) {
                            return __('permissions.' . $permission->name);
                        })->join(', ');
                    })
                    ->color('success'),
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
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }    

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('roles.view_any');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('roles.create');
    }

    public static function canEdit(Model $record): bool
    {
        // 防止編輯 'Admin' 角色
        if ($record->name === 'Admin') {
            return false;
        }
        return auth()->user()->hasRole('Admin') || auth()->user()->can('roles.edit');
    }

    public static function canDelete(Model $record): bool
    {
        // 防止刪除 'Admin' 角色
        if ($record->name === 'Admin') {
            return false;
        }
        return auth()->user()->hasRole('Admin') || auth()->user()->can('roles.delete');
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('roles.delete_any');
    }
}