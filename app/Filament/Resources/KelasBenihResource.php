<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\KelasBenih;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\KelasBenihResource\Pages;
use App\Filament\Resources\KelasBenihResource\RelationManagers;

class KelasBenihResource extends Resource
{
    protected static ?string $model = KelasBenih::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-bar';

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
                Forms\Components\Select::make('nama_kelas_benih')
                    ->options([
                        'Benih Dasar' => 'Benih Dasar',
                        'Benih Pokok' => 'Benih Pokok',
                        'Benih Sebar' => 'Benih Sebar',
                    ])
                    ->required()
                    ->label('Kelas Benih'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_kelas_benih')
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
            'index' => Pages\ListKelasBenihs::route('/'),
            'create' => Pages\CreateKelasBenih::route('/create'),
            'edit' => Pages\EditKelasBenih::route('/{record}/edit'),
        ];
    }
}
