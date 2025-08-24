<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Pemohon;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PemohonResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PemohonResource\RelationManagers;

class PemohonResource extends Resource
{
    protected static ?string $model = Pemohon::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Permohonan';

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'admin';
        // return in_array(Auth::user()?->role, ['admin', 'inspektor']);
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Forms\Components\TextInput::make('nama_lengkap')
                ->required()
                ->label('Nama Lengkap'),
            Forms\Components\TextInput::make('nik')
                ->required()
                ->label('NIK'),
            Forms\Components\TextInput::make('alamat')
                ->required()
                ->label('Alamat'),
            Forms\Components\TextInput::make('no_hp')
                ->required()
                ->label('No HP'),
            Forms\Components\TextInput::make('email')
                ->nullable()
                ->label('Email'),
            Forms\Components\TextInput::make('jenis_usaha')
                ->required()
                ->label('Jenis Usaha'),
            Forms\Components\TextInput::make('nib')
                ->nullable()
                ->label('NIB'),
            Forms\Components\Select::make('status_pemohon_id')
                ->relationship('statusPemohon', 'nama_status_pemohon')
                ->required()
                ->label('Status Pemohon'),
            Forms\Components\FileUpload::make('surat_rekomendasi')
                ->nullable()
                ->label('Surat Rekomendasi'),
            Forms\Components\FileUpload::make('file_ktp')
                ->nullable()
                ->label('File KTP'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\TextColumn::make('nama_lengkap')
            ->sortable()
            ->label('Nama Pemohon'),
            Tables\Columns\TextColumn::make('nik')
            ->sortable()
            ->label('NIK/NIB'),
            Tables\Columns\TextColumn::make('alamat')
            ->sortable()
            ->label('Alamat'),
            Tables\Columns\TextColumn::make('no_hp')
            ->sortable()
            ->label('No HP'),
            Tables\Columns\TextColumn::make('email')
            ->sortable()
            ->label('Email'),
            Tables\Columns\TextColumn::make('jenis_usaha')
            ->sortable()
            ->label('Jenis Usaha'),
            Tables\Columns\TextColumn::make('statusPemohon.nama_status_pemohon')
            ->sortable()
            ->label('Status Pemohon'),
            Tables\Columns\TextColumn::make('created_at')
            ->dateTime('d M Y')
            ->label('Tanggal Daftar'),

            TextColumn::make('surat_rekomendasi')
                ->label('Surat Rekomendasi')
                ->getStateUsing(function (Pemohon $record) {
                    return $record->surat_rekomendasi ? '<a href="' . Storage::url($record->surat_rekomendasi) . '" target="_blank" class="inline-block px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">Lihat Surat Rekomendasi</a>' : 'No file';
                })
                ->html() 
                ->sortable(),
            TextColumn::make('file_ktp')
                ->label('KTP')
                ->getStateUsing(function (Pemohon $record) {
                    return $record->file_ktp ? '<a href="' . Storage::url($record->file_ktp) . '" target="_blank" class="inline-block px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">Lihat KTP</a>' : 'No file';
                })
                ->html() 
                ->sortable(),

        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
            Action::make('verifikasi')
                ->label('Verifikasi')
                ->icon('heroicon-o-check-circle')
                ->action(function (Pemohon $record) {
                    $user = User::create([
                        'name' => $record->nama_lengkap,
                        'email' => $record->email ?? 'default@example.com',
                        'password' => Hash::make($record->nik), 
                        'role' => 'pemohon',
                    ]);

                    $record->user_id = $user->id; 
                    $record->save();

                    Notification::make()
                            ->title('Pemohon berhasil diverifikasi')
                            ->success()
                            ->send();
                }),
                Action::make('hubungi')
                ->label('Hubungi')
                ->icon('heroicon-o-phone')
                ->action(function (Pemohon $record) {
                    $no_hp = $record->no_hp;
                    $message = "Permohonan Anda telah diterima. Silakan login menggunakan NIK Anda sebagai password untuk melengkapi data sertifikasi dan memantau prosesnya.";
                    $url = "https://wa.me/{$no_hp}?text=" . urlencode($message);
            
                    return redirect()->route('filament.admin.resources.pemohons.index')
                        ->with('url_to_open', $url);  
                })
                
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
        $pages = [
            'index' => Pages\ListPemohons::route('/'),
            'create' => Pages\CreatePemohon::route('/create'),
            'edit' => Pages\EditPemohon::route('/{record}/edit'),
            'view' => Pages\ViewPemohon::route('/{record}'),
        ];

        if (session()->has('url_to_open')) {
            $url = session('url_to_open');
            echo "<script type='text/javascript'>
                    window.open('{$url}', '_blank');  // Membuka URL WhatsApp di tab baru
                  </script>";
            session()->forget('url_to_open');  // Hapus session setelah script dijalankan
        }

        return $pages;
    }
}
