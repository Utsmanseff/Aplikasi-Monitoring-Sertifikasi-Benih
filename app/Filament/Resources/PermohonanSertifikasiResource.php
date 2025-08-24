<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\Varietas;
use Filament\Forms\Form; 
use Filament\Tables\Table; 
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use App\Models\PermohonanSertifikasi;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Auth; 
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Session;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker; 
use App\Filament\Resources\PermohonanSertifikasiResource\Pages;
use App\Filament\Resources\PermohonanSertifikasiResource\RelationManagers;

class PermohonanSertifikasiResource extends Resource
{
    protected static ?string $model = PermohonanSertifikasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    protected static ?string $navigationGroup = 'Permohonan';

    public static function form(Form $form): Form
    {
        // Mendapatkan user yang sedang login
        $user = Auth::user();

        return $form
            ->schema([
                // ID Pemohon diambil dari user yang sedang login dan tidak bisa diubah
                Forms\Components\Hidden::make('id_pemohon')
                    ->default($user->pemohon?->id ?? null),

                    Forms\Components\Select::make('id_varietas')
                    ->options(Varietas::all()->mapWithKeys(function ($varietas) {
                        return [$varietas->id => "{$varietas->nama_varietas} ({$varietas->tanaman->nama_tanaman})"];
                    }))
                    ->searchable()
                    ->required()
                    ->label('Varietas'),

                Forms\Components\Select::make('id_kelas_benih')
                    ->relationship('kelasBenih', 'nama_kelas_benih')
                    ->required()
                    ->label('Kelas Benih'),

                Forms\Components\TextInput::make('luas_lahan')
                    ->numeric()
                    ->required()
                    ->label('Luas Lahan (Ha)'),

                Forms\Components\TextInput::make('lokasi_lahan')
                    ->required()
                    ->label('Lokasi Lahan'),

                Forms\Components\TextInput::make('jumlah_benih')
                    ->numeric()
                    ->required()
                    ->label('Jumlah Benih (Kg)'),

                Forms\Components\DatePicker::make('tanggal_pengajuan')
                    ->default(now()) // Tanggal pengajuan otomatis diisi tanggal saat ini
                    ->required()
                    ->label('Tanggal Pengajuan'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $query = PermohonanSertifikasi::query();

        if (Auth::user()->role === 'pemohon') {
            $query->where('id_pemohon', Auth::user()->pemohon->id);
        }

        return $table
        ->query($query)
        ->columns([
            TextColumn::make('pemohon.nama_lengkap')
                ->label('Pemohon'),
            TextColumn::make('varietas.nama_varietas')
                ->label('Varietas'),
            TextColumn::make('varietas.tanaman.nama_tanaman')
                ->label('Nama Tanaman'),
            TextColumn::make('kelasBenih.nama_kelas_benih')
                ->label('Kelas Benih'),
            TextColumn::make('luas_lahan')
                ->label('Luas (Ha)'),
            TextColumn::make('lokasi_lahan')
                ->label('Lokasi'),
            TextColumn::make('jumlah_benih')
                ->label('Benih (Kg)'),
            TextColumn::make('tanggal_pengajuan')
                ->label('Tgl Pengajuan'),
            BadgeColumn::make('statusPermohonan.nama_status')
                ->label('Status Permohonan')
                ->color(fn (string $state): string => match ($state) {
                    'Menunggu' => 'warning',
                    'Diproses' => 'info',
                    'Disetujui' => 'success',
                    'Ditolak' => 'danger',
                    default => 'gray',
                }),
            TextColumn::make('tanggal_disetujui')
                ->label('Tgl Disetujui')
                ->getStateUsing(function ($record) {
                    return $record->tanggal_disetujui ? $record->tanggal_disetujui : '-';
                })
                ->sortable(),
            ])
            ->filters([
                // Filter status permohonan jika diperlukan
                Tables\Filters\SelectFilter::make('id_status_permohonan')
                    ->relationship('statusPermohonan', 'nama_status')
                    ->label('Filter Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
        
                // Tombol Setujui
                Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')  // Tombol warna hijau untuk menyetujui
                    ->action(function ($record) {
                        // Perbarui status permohonan menjadi Diproses (2)
                        $record->id_status_permohonan = 2; 
                        $record->save();
        
                        // Kirimkan notifikasi bahwa permohonan telah disetujui
                        \Filament\Notifications\Notification::make()
                            ->title('Permohonan Sertifikasi Disetujui!')
                            ->success()
                            ->body('Permohonan sertifikasi ini telah disetujui dan diproses.')
                            ->send();
                    }),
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
            'index' => Pages\ListPermohonanSertifikasis::route('/'),
            'create' => Pages\CreatePermohonanSertifikasi::route('/create'),
            'edit' => Pages\EditPermohonanSertifikasi::route('/{record}/edit'),
            'view' => Pages\ViewPermohonanSertifikasi::route('/{record}'),
        ];
    }
}