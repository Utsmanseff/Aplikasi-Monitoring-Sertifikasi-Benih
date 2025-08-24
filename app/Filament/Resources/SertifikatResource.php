<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\Sertifikat;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SertifikatResource\Pages;
use App\Filament\Resources\SertifikatResource\RelationManagers;

class SertifikatResource extends Resource
{
    protected static ?string $model = Sertifikat::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Sertifikasi';

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'admin';
        // return in_array(Auth::user()?->role, ['admin', 'inspektor']);
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Forms\Components\Hidden::make('id_permohonan')
            ->default(request()->get('permohonan_id')),

        Forms\Components\Hidden::make('id_admin')
            ->default(Auth::id()),

            Forms\Components\TextInput::make('no_sertifikat')
                ->required()
                ->label('Nomor Sertifikat'),

            Forms\Components\TextInput::make('no_induk')
                ->required()
                ->label('Nomor Induk'),

            Forms\Components\DatePicker::make('tanggal_penerbitan')
                ->required()
                ->label('Tanggal Penerbitan'),

            Forms\Components\DatePicker::make('tanggal_akhir')
                ->required()
                ->label('Tanggal Kadaluarsa'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('permohonan.pemohon.nama_lengkap')
                ->sortable()
                ->label('Nama Pemohon'),
                Tables\Columns\TextColumn::make('no_sertifikat')
                ->sortable()
                ->label('Nomor Sertifikat'),
                Tables\Columns\TextColumn::make('no_induk')
                ->sortable()
                ->label('Nomor Induk'),
                Tables\Columns\TextColumn::make('admin.name')
                ->sortable()
                ->label('Admin'),
                Tables\Columns\TextColumn::make('tanggal_penerbitan')
                ->date()
                ->label('Tanggal Penerbitan'),
                Tables\Columns\TextColumn::make('tanggal_akhir')
                ->date()
                ->label('Tanggal Kadaluarsa'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('id_admin')
                    ->relationship('admin', 'name')
                    ->label('Filter Admin'),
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
            'index' => Pages\ListSertifikats::route('/'),
            'create' => Pages\CreateSertifikat::route('/create'),
            'edit' => Pages\EditSertifikat::route('/{record}/edit'),
        ];
    }
}
