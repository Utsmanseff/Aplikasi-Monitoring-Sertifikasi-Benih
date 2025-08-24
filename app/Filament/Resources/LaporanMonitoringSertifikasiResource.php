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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaporanMonitoringSertifikasiResource\Pages;
use App\Filament\Resources\LaporanMonitoringSertifikasiResource\RelationManagers;

class LaporanMonitoringSertifikasiResource extends Resource
{
    protected static ?string $model = PermohonanSertifikasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Monitoring Sertifikasi';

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
                TextColumn::make('pemohon.nama_lengkap')->label('Nama Pemohon'),
                TextColumn::make('statusPermohonan.nama_status')->label('Status Permohonan'),
                TextColumn::make('tanggal_pengajuan')->label('Tgl Pengajuan')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('inspeksiLapangan.tanggal_inspeksi')->label('Tgl Inspeksi')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('pengujianBenih.tanggal_pengujian')->label('Tgl Pengujian')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('sertifikat.tanggal_penerbitan')->label('Tgl Penerbitan Sertifikat')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
            ])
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
                    })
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
                        
                        return route('cetak.monitoring-sertifikasi', [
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
            'index' => Pages\ListLaporanMonitoringSertifikasis::route('/'),
            'create' => Pages\CreateLaporanMonitoringSertifikasi::route('/create'),
            'edit' => Pages\EditLaporanMonitoringSertifikasi::route('/{record}/edit'),
        ];
    }
}
