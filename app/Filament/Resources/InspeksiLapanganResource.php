<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\InspeksiLapangan;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use App\Models\PermohonanSertifikasi;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\InspeksiLapanganResource\Pages;
use App\Filament\Resources\InspeksiLapanganResource\RelationManagers;

class InspeksiLapanganResource extends Resource
{
    protected static ?string $model = InspeksiLapangan::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-magnifying-glass';

    protected static ?string $navigationGroup = 'Sertifikasi';

    public static function canAccess(): bool
    {
        // return Auth::user()?->role === 'inspektor';
        return in_array(Auth::user()?->role, ['admin', 'inspektor']);
    }

    public static function form(Form $form): Form
    {
        $user = Auth::user(); 
        $permohonanId = Request::input('permohonan_id'); 

        return $form
            ->schema([
                Hidden::make('id_inspektor')->default($user->id),
                Hidden::make('id_permohonan')->default($permohonanId),

                TextInput::make('desa')->required()->label('Desa'),
                TextInput::make('kecamatan')->required()->label('Kecamatan'),
                TextInput::make('kabupaten')->required()->label('Kabupaten'),
                TextInput::make('blok_sawah')->required()->label('Blok Sawah'),
                TextInput::make('no_petak')->required()->label('No Petak'),
                TextInput::make('batas_utara')->required()->label('Batas Utara'),
                TextInput::make('batas_selatan')->required()->label('Batas Selatan'),
                TextInput::make('batas_timur')->required()->label('Batas Timur'),
                TextInput::make('batas_barat')->required()->label('Batas Barat'),
                Select::make('hasil_inspeksi')
                    ->options([
                        'Cukup' => 'Cukup',
                        'Kurang' => 'Kurang',
                    ])
                    ->required()
                    ->label('Hasil Inspeksi')
                    ->afterStateUpdated(function (callable $get, callable $set, $state) { 
                        $permohonan = PermohonanSertifikasi::find($get('id_permohonan')); 
                        if ($permohonan) {
                            if ($state === 'Kurang') {
                                $permohonan->id_status_permohonan = 4; 
                            } elseif ($state === 'Cukup') {
                                $permohonan->id_status_permohonan = 2;
                            }
                            $permohonan->save(); 
                        }
                }),
                Textarea::make('catatan_inspeksi')->nullable()->label('Catatan Tambahan'),
                DatePicker::make('tanggal_inspeksi')->required()->label('Tanggal Inspeksi'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('permohonan.pemohon.nama_lengkap')
                ->sortable()
                ->label('Nama Pemohon'),
                Tables\Columns\TextColumn::make('inspektor.name')
                ->sortable()
                ->label('Inspektor'),
                Tables\Columns\TextColumn::make('desa')
                ->sortable()
                ->label('Desa'),
                Tables\Columns\TextColumn::make('kecamatan')
                ->sortable()
                ->label('Kecamatan'),
                Tables\Columns\TextColumn::make('kabupaten')
                ->sortable()
                ->label('Kabupaten'),
                Tables\Columns\TextColumn::make('blok_sawah')
                ->sortable()
                ->label('Blok Sawah'),
                Tables\Columns\TextColumn::make('no_petak')
                ->sortable()
                ->label('No Petak'),
                Tables\Columns\TextColumn::make('batas_utara')
                ->sortable()
                ->label('Batas Utara'),
                Tables\Columns\TextColumn::make('batas_selatan')
                ->sortable()
                ->label('Batas Selatan'),
                Tables\Columns\TextColumn::make('batas_timur')
                ->sortable()
                ->label('Batas Timur'),
                Tables\Columns\TextColumn::make('batas_barat')
                ->sortable()
                ->label('Batas Barat'),
                Tables\Columns\TextColumn::make('hasil_inspeksi')
                ->sortable()
                ->label('Hasil Inspeksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Cukup' => 'success',
                        'Kurang' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('tanggal_inspeksi')
                ->sortable()
                ->label('Tanggal Inspeksi'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('id_inspektor')
                    ->relationship('inspektor', 'name')
                    ->label('Filter Inspektor'),

                Tables\Filters\SelectFilter::make('hasil_inspeksi')
                    ->options([
                        'Cukup' => 'Cukup',
                        'Kurang' => 'Kurang',
                    ])
                    ->label('Filter Hasil Inspeksi'),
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
            'index' => Pages\ListInspeksiLapangans::route('/'),
            'create' => Pages\CreateInspeksiLapangan::route('/create'),
            'edit' => Pages\EditInspeksiLapangan::route('/{record}/edit'),
        ];
    }
}
