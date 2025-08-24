<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\InspeksiLapangan;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaporanRekapInspeksiResource\Pages;
use App\Filament\Resources\LaporanRekapInspeksiResource\RelationManagers;

class LaporanRekapInspeksiResource extends Resource
{
    protected static ?string $model = InspeksiLapangan::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Rekapitulasi Data Inspeksi';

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
                TextColumn::make('permohonan.tanggal_pengajuan')->label('Tgl Permohonan')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('permohonan.pemohon.nama_lengkap')->label('Nama Pemohon'),
                TextColumn::make('permohonan.varietas.tanaman.nama_tanaman')->label('Nama Tanaman'),
                TextColumn::make('permohonan.varietas.nama_varietas')->label('Nama Varietas'),
                TextColumn::make('tanggal_inspeksi')->label('Tgl Inspeksi')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('hasil_inspeksi')
                ->label('Hasil Inspeksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Cukup' => 'success',
                        'Kurang' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Filter::make('tanggal_inspeksi')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal'),
                        Forms\Components\DatePicker::make('sampai_tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn($query) => $query->whereDate('tanggal_inspeksi', '>=', $data['dari_tanggal'])
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn($query) => $query->whereDate('tanggal_inspeksi', '<=', $data['sampai_tanggal'])
                            );
                    }),
                    SelectFilter::make('hasil_inspeksi')
                    ->options([
                        'cukup' => 'Cukup',
                        'kurang' => 'Kurang'
                ])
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
                        if (!empty($livewire->tableFilters['tanggal_inspeksi'])) {
                            $filters['tanggal_inspeksi'] = $livewire->tableFilters['tanggal_inspeksi'];
                        }
                        
                        // Filter Jenis Usaha (enum)
                        if (isset($livewire->tableFilters['hasil_inspeksi']) && 
                            isset($livewire->tableFilters['hasil_inspeksi']['value'])) {
                            $filters['hasil_inspeksi'] = $livewire->tableFilters['hasil_inspeksi']['value'];
                        }
                        
                        return route('cetak.rekap-inspeksi', [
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
            'index' => Pages\ListLaporanRekapInspeksis::route('/'),
            'create' => Pages\CreateLaporanRekapInspeksi::route('/create'),
            'edit' => Pages\EditLaporanRekapInspeksi::route('/{record}/edit'),
        ];
    }
}
