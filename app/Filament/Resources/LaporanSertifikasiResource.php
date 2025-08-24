<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\Sertifikat;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaporanSertifikasiResource\Pages;
use App\Filament\Resources\LaporanSertifikasiResource\RelationManagers;

class LaporanSertifikasiResource extends Resource
{
    protected static ?string $model = Sertifikat::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Sertifikasi';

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
                TextColumn::make('no_sertifikat')->label('No Sertifikat'),
                TextColumn::make('no_induk')->label('No Induk'),
                TextColumn::make('tanggal_penerbitan')->label('Tgl Penerbitan')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('tanggal_akhir')->label('Tgl Akhir')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
            ])
            ->filters([
                Filter::make('tanggal_penerbitan')
                    ->form([
                        Forms\Components\DatePicker::make('dari_penerbitan_tanggal'),
                        Forms\Components\DatePicker::make('sampai_penerbitan_tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['dari_penerbitan_tanggal'],
                                fn($query) => $query->whereDate('tanggal_penerbitan', '>=', $data['dari_penerbitan_tanggal'])
                            )
                            ->when(
                                $data['sampai_penerbitan_tanggal'],
                                fn($query) => $query->whereDate('tanggal_penerbitan', '<=', $data['sampai_penerbitan_tanggal'])
                            );
                    }),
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
                        if (!empty($livewire->tableFilters['tanggal_penerbitan'])) {
                            $filters['tanggal_penerbitan'] = $livewire->tableFilters['tanggal_penerbitan'];
                        }
                        
                        return route('cetak.sertifikasi', [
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
            'index' => Pages\ListLaporanSertifikasis::route('/'),
            'create' => Pages\CreateLaporanSertifikasi::route('/create'),
            'edit' => Pages\EditLaporanSertifikasi::route('/{record}/edit'),
        ];
    }
}
