<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\PengujianBenih;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaporanRekapPengujianResource\Pages;
use App\Filament\Resources\LaporanRekapPengujianResource\RelationManagers;

class LaporanRekapPengujianResource extends Resource
{
    protected static ?string $model = PengujianBenih::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Rekapitulasi Data Pengujian';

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
            TextColumn::make('tanggal_pengujian')->label('Tgl Pengujian')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
            TextColumn::make('kesimpulan')
            ->label('Kesimpulan')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Lulus' => 'success',
                    'Tidak Lulus' => 'danger',
                    default => 'gray',
                }),
            ])
            ->filters([
                Filter::make('tanggal_pengujian')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal'),
                        Forms\Components\DatePicker::make('sampai_tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn($query) => $query->whereDate('tanggal_pengujian', '>=', $data['dari_tanggal'])
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn($query) => $query->whereDate('tanggal_pengujian', '<=', $data['sampai_tanggal'])
                            );
                    }),
                    SelectFilter::make('kesimpulan')
                    ->options([
                        'lulus' => 'Lulus',
                        'tidak lulus' => 'Tidak Lulus'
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
                        if (!empty($livewire->tableFilters['tanggal_pengujian'])) {
                            $filters['tanggal_pengujian'] = $livewire->tableFilters['tanggal_pengujian'];
                        }
                        
                        // Filter Jenis Usaha (enum)
                        if (isset($livewire->tableFilters['kesimpulan']) && 
                            isset($livewire->tableFilters['kesimpulan']['value'])) {
                            $filters['kesimpulan'] = $livewire->tableFilters['kesimpulan']['value'];
                        }
                        
                        return route('cetak.rekap-pengujian', [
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
            'index' => Pages\ListLaporanRekapPengujians::route('/'),
            'create' => Pages\CreateLaporanRekapPengujian::route('/create'),
            'edit' => Pages\EditLaporanRekapPengujian::route('/{record}/edit'),
        ];
    }
}
