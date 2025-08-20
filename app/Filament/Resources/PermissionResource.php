<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermissionResource\Pages;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;

    protected static ?string $navigationIcon = 'heroicon-o-key';
    
    protected static ?string $navigationLabel = '權限管理';
    
    protected static ?string $modelLabel = '權限';
    
    protected static ?string $pluralModelLabel = '權限';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('權限名稱')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('guard_name')
                    ->label('Guard名稱')
                    ->default('web')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('權限名稱')
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => __('permissions.' . $state)),
                Tables\Columns\TextColumn::make('guard_name')
                    ->label('Guard名稱'),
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
            'index' => Pages\ListPermissions::route('/'),
            'create' => Pages\CreatePermission::route('/create'),
            'edit' => Pages\EditPermission::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('permissions.view_any');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('permissions.create');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('permissions.edit');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('permissions.delete');
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->hasRole('Admin') || auth()->user()->can('permissions.delete_any');
    }
}