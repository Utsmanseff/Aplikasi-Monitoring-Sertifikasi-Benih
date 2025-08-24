<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Pemohon;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LaporanPemohonResource\Pages;
use App\Filament\Resources\LaporanPemohonResource\RelationManagers;

class LaporanPemohonResource extends Resource
{
    protected static ?string $model = Pemohon::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Pemohon';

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
                TextColumn::make('created_at')->label('Tgl Permohonan')->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->isoFormat('DD MMMM Y')),
                TextColumn::make('nama_lengkap')->label('Nama Lengkap'),
                TextColumn::make('nik')->label('NIK/NIB'),
                TextColumn::make('alamat')->label('Alamat'),
                TextColumn::make('no_hp')->label('No Hp'),
                TextColumn::make('email')->label('Email'),
                TextColumn::make('jenis_usaha')->label('Jenis Usaha'),
                TextColumn::make('statusPemohon.nama_status_pemohon')->label('Status Pemohon'),
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal'),
                        Forms\Components\DatePicker::make('sampai_tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn($query) => $query->whereDate('created_at', '>=', $data['dari_tanggal'])
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn($query) => $query->whereDate('created_at', '<=', $data['sampai_tanggal'])
                            );
                    }),
                    SelectFilter::make('Status Pemohon')
                    ->relationship('statusPemohon', 'nama_status_pemohon'),
                    SelectFilter::make('jenis_usaha')
                    ->options([
                        'perorangan' => 'Perorangan',
                        'kelompok tani' => 'Kelompok Tani',
                        'perusahaan' => 'Perusahaan'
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
                        if (!empty($livewire->tableFilters['created_at'])) {
                            $filters['created_at'] = $livewire->tableFilters['created_at'];
                        }
                        
                        // Filter Status Pemohon (dari relasi)
                        if (isset($livewire->tableFilters['Status Pemohon']) && 
                            isset($livewire->tableFilters['Status Pemohon']['value'])) {
                            $filters['status_pemohon'] = $livewire->tableFilters['Status Pemohon']['value'];
                        }
                        
                        // Filter Jenis Usaha (enum)
                        if (isset($livewire->tableFilters['jenis_usaha']) && 
                            isset($livewire->tableFilters['jenis_usaha']['value'])) {
                            $filters['jenis_usaha'] = $livewire->tableFilters['jenis_usaha']['value'];
                        }
                        
                        return route('cetak.laporan-pemohon', [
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
            'index' => Pages\ListLaporanPemohons::route('/'),
            'create' => Pages\CreateLaporanPemohon::route('/create'),
            'edit' => Pages\EditLaporanPemohon::route('/{record}/edit'),
        ];
    }
}
