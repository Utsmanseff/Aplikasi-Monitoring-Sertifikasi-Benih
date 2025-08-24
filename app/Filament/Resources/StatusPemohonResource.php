<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\StatusPemohon;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\StatusPemohonResource\Pages;
use App\Filament\Resources\StatusPemohonResource\RelationManagers;

class StatusPemohonResource extends Resource
{
    protected static ?string $model = StatusPemohon::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Permohonan';

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'admin';
        // return in_array(Auth::user()?->role, ['admin', 'inspektor']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_status_pemohon')
                    ->required()
                    ->label('Nama Status Pemohon'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_status_pemohon')
                ->sortable()
                ->label('Nama Status Pemohon'),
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
            'index' => Pages\ListStatusPemohons::route('/'),
            'create' => Pages\CreateStatusPemohon::route('/create'),
            'edit' => Pages\EditStatusPemohon::route('/{record}/edit'),
        ];
    }
}
