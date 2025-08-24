<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Varietas;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\VarietasResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\VarietasResource\RelationManagers;

class VarietasResource extends Resource
{
    protected static ?string $model = Varietas::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-exclamation';

    protected static ?string $navigationGroup = 'Master Data';

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'admin';
        // return in_array(Auth::user()?->role, ['admin', 'inspektor']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_tanaman')
                    ->relationship('tanaman', 'nama_tanaman')
                    ->required()
                    ->label('Tanaman'),
                Forms\Components\TextInput::make('nama_varietas')
                    ->required()
                    ->label('Nama Varietas'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanaman.nama_tanaman')
                ->sortable()
                ->label('Tanaman'),
                Tables\Columns\TextColumn::make('nama_varietas')
                ->sortable()
                ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                ->dateTime('d M Y')
                ->label('Tanggal Dibuat'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListVarietas::route('/'),
            'create' => Pages\CreateVarietas::route('/create'),
            'edit' => Pages\EditVarietas::route('/{record}/edit'),
        ];
    }
}
