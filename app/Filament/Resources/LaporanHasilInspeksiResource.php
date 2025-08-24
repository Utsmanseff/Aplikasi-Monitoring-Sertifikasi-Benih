<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\InspeksiLapangan;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaporanHasilInspeksiResource\Pages;
use App\Filament\Resources\LaporanHasilInspeksiResource\RelationManagers;

class LaporanHasilInspeksiResource extends Resource
{
    protected static ?string $model = InspeksiLapangan::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Hasil Inspeksi';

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
                TextColumn::make('desa')->label('Desa'),
                TextColumn::make('kecamatan')->label('Kecamatan'),
                TextColumn::make('kabupaten')->label('Kabupaten'),
                TextColumn::make('blok_sawah')->label('Blok Sawah'),
                TextColumn::make('no_petak')->label('No Petak'),
                TextColumn::make('batas_utara')->label('Batas Utara'),
                TextColumn::make('batas_selatan')->label('Batas Selatan'),
                TextColumn::make('batas_timur')->label('Batas Timur'),
                TextColumn::make('batas_barat')->label('Batas Barat'),
                TextColumn::make('inspektor.name')->label('Inspektor'),
            ])
            ->filters([
                SelectFilter::make('inspektor')
                    ->relationship('inspektor', 'name', fn ($query) => 
                        $query->where('role', 'inspektor')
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
                        
                        if (isset($livewire->tableFilters['inspektor']) && 
                            isset($livewire->tableFilters['inspektor']['value'])) {
                            $filters['inspektor'] = $livewire->tableFilters['inspektor']['value'];
                        }
                        
                        return route('cetak.inspeksi', [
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
            'index' => Pages\ListLaporanHasilInspeksis::route('/'),
            'create' => Pages\CreateLaporanHasilInspeksi::route('/create'),
            'edit' => Pages\EditLaporanHasilInspeksi::route('/{record}/edit'),
        ];
    }
}
