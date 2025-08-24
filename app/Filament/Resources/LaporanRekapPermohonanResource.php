<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use App\Models\PermohonanSertifikasi;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaporanRekapPermohonanResource\Pages;
use App\Filament\Resources\LaporanRekapPermohonanResource\RelationManagers;

class LaporanRekapPermohonanResource extends Resource
{
    protected static ?string $model = PermohonanSertifikasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Rekapitulasi Data Permohonan';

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
                TextColumn::make('tanggal_pengajuan')->label('Tgl Pengajuan')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('pemohon.nama_lengkap')->label('Nama Pemohon'),
                TextColumn::make('varietas.tanaman.nama_tanaman')->label('Macam Tanaman'),
                TextColumn::make('varietas.nama_varietas')->label('Varietas'),
                TextColumn::make('kelasBenih.nama_kelas_benih')->label('Kelas Benih'),
                TextColumn::make('luas_lahan')->label('Luas Lahan (ha)'),
                TextColumn::make('lokasi_lahan')->label('Lokasi Lahan'),
                TextColumn::make('jumlah_benih')->label('Jumlah Benih (Kg)'),
                TextColumn::make('tanggal_disetujui')->label('Tgl Selesai')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('statusPermohonan.nama_status')->label('Status Permohonan')->badge()->color(fn (string $state): string => match ($state) {
                    'Menunggu' => 'warning',
                    'Diproses' => 'info',
                    'Disetujui' => 'success',
                    'Ditolak' => 'danger',
                    default => 'gray',
                }),

            ])
            ->modifyQueryUsing(fn ($query) => $query->whereIn('id_status_permohonan', [3, 4]))
            ->filters([
                Filter::make('tanggal_pengajuan')
                    ->form([
                        Forms\Components\DatePicker::make('dari_pengajuan_tanggal'),
                        Forms\Components\DatePicker::make('sampai_pengajuan_tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['dari_pengajuan_tanggal'],
                                fn($query) => $query->whereDate('tanggal_pengajuan', '>=', $data['dari_pengajuan_tanggal'])
                            )
                            ->when(
                                $data['sampai_pengajuan_tanggal'],
                                fn($query) => $query->whereDate('tanggal_pengajuan', '<=', $data['sampai_pengajuan_tanggal'])
                            );
                    }),
                    SelectFilter::make('Status Permohonan')
                    ->relationship('statusPermohonan', 'nama_status', fn ($query) => $query->whereIn('id', [3, 4]))
            ])
            ->actions([
             
            ])
            ->headerActions([
                Action::make('print')
                    ->label('Cetak Laporan')
                    ->icon('heroicon-o-printer')
                    ->url(function ($livewire) {
                        $filters = [];
                        
                        // Filter tanggal
                        if (!empty($livewire->tableFilters['tanggal_pengajuan'])) {
                            $filters['tanggal_pengajuan'] = $livewire->tableFilters['tanggal_pengajuan'];
                        }
                        
                        // Filter Status Pemohon (dari relasi)
                        if (isset($livewire->tableFilters['Status Permohonan']) && 
                            isset($livewire->tableFilters['Status Permohonan']['value'])) {
                            $filters['status_permohonan'] = $livewire->tableFilters['Status Permohonan']['value'];
                        }
                        
                        return route('cetak.rekap-permohonan', [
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
            'index' => Pages\ListLaporanRekapPermohonans::route('/'),
            'create' => Pages\CreateLaporanRekapPermohonan::route('/create'),
            'edit' => Pages\EditLaporanRekapPermohonan::route('/{record}/edit'),
        ];
    }
}
