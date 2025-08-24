<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\PengujianBenih;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaporanHasilPengujianResource\Pages;
use App\Filament\Resources\LaporanHasilPengujianResource\RelationManagers;

class LaporanHasilPengujianResource extends Resource
{
    protected static ?string $model = PengujianBenih::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Hasil Pengujian Benih';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'admin';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('permohonan.pemohon.nama_lengkap')->label('Nama Pemohon'),
                TextColumn::make('permohonan.varietas.tanaman.nama_tanaman')->label('Nama Tanaman'),
                TextColumn::make('permohonan.varietas.nama_varietas')->label('Varietas'),
                TextColumn::make('no_uji')->label('No Uji'),
                TextColumn::make('kadar_air')->label('Kadar Air(%)'),
                TextColumn::make('daya_kecambah')->label('Daya Kecambah(%)'),
                TextColumn::make('kemurnian')->label('Kemurnian(%)'),
                TextColumn::make('benih_murni')->label('Benih Murni(%)'),
                TextColumn::make('kesehatan_benih')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Bebas' => 'success',
                        'Terinfeksi' => 'danger',
                        default => 'gray',
                    })
                    ->label('Kesehatan Benih'),
                TextColumn::make('benih_gulma')->label('Benih Gulma'),
                TextColumn::make('kondisi_pertumbuhan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Baik' => 'success',
                        'Sedang' => 'warning',
                        'Buruk' => 'danger',
                        default => 'gray',
                    })
                    ->label('Kondisi Pertumbuhan'),
                TextColumn::make('tingkat_keseragaman')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Tinggi' => 'success',
                        'Sedang' => 'warning',
                        'Rendah' => 'danger',
                        default => 'gray',
                    })
                    ->label('Tingkat Keseragaman'),
                TextColumn::make('bebas_hama_penyakit')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        return $state ? 'Bebas' : 'Tidak'; 
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Bebas' => 'success',
                        'Tidak' => 'danger',
                        default => 'gray',
                    })
                    ->label('Bebas Hama Penyakit'),
                TextColumn::make('penguji.name')->label('Nama Penguji'),
            ])
            ->filters([
                SelectFilter::make('penguji')
                    ->relationship('penguji', 'name', fn ($query) => 
                        $query->where('role', 'penguji')
                    )
            ])
            ->actions([
               
            ])
            ->headerActions([
                Action::make('print')
                    ->label('Cetak Laporan')
                    ->icon('heroicon-o-printer')
                    ->url(function ($livewire) {
                        $filters = [];
                        
                        if (isset($livewire->tableFilters['penguji']) && 
                            isset($livewire->tableFilters['penguji']['value'])) {
                            $filters['penguji'] = $livewire->tableFilters['penguji']['value'];
                        }
                        
                        return route('cetak.pengujian', [
                            'filters' => base64_encode(json_encode($filters))
                        ]);
                    })
                    ->openUrlInNewTab()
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
            'index' => Pages\ListLaporanHasilPengujians::route('/'),
            'create' => Pages\CreateLaporanHasilPengujian::route('/create'),
            'edit' => Pages\EditLaporanHasilPengujian::route('/{record}/edit'),
        ];
    }
}
