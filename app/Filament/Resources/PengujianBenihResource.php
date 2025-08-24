<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\PengujianBenih;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use App\Models\PermohonanSertifikasi;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PengujianBenihResource\Pages;
use App\Filament\Resources\PengujianBenihResource\RelationManagers;

class PengujianBenihResource extends Resource
{
    protected static ?string $model = PengujianBenih::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationGroup = 'Sertifikasi';

    public static function canAccess(): bool
    {
        // return Auth::user()?->role === 'admin';
        return in_array(Auth::user()?->role, ['admin', 'penguji']);
    }

    public static function form(Form $form): Form
    {
        $user = Auth::user(); 
        $permohonanId = Request::input('permohonan_id');
        
        return $form
        ->schema([
            Hidden::make('id_penguji')->default($user->id),
            Hidden::make('id_permohonan')->default($permohonanId),

            Forms\Components\TextInput::make('no_uji')
                ->required()
                ->label('Nomor Uji'),

            Forms\Components\TextInput::make('kadar_air')
                ->numeric()
                ->required()
                ->label('Kadar Air (%)'),

            Forms\Components\TextInput::make('daya_kecambah')
                ->numeric()
                ->required()
                ->label('Daya Kecambah (%)'),

            Forms\Components\TextInput::make('kemurnian')
                ->numeric()
                ->required()
                ->label('Kemurnian (%)'),

            Forms\Components\TextInput::make('benih_murni')
                ->numeric()
                ->required()
                ->label('Benih Murni (%)'),

            Forms\Components\Select::make('kesehatan_benih')
                ->options([
                    'Bebas' => 'Bebas',
                    'Terinfeksi' => 'Terinfeksi',
                ])
                ->required()
                ->label('Kesehatan Benih'),

            Forms\Components\Select::make('benih_gulma')
                ->options([
                    'Ada' => 'Ada',
                    'Tidak Ada' => 'Tidak Ada',
                ])
                ->required()
                ->label('Benih Gulma'),

            Forms\Components\Select::make('kondisi_pertumbuhan')
                ->options([
                    'Baik' => 'Baik',
                    'Sedang' => 'Sedang',
                    'Buruk' => 'Buruk',
                ])
                ->required()
                ->label('Kondisi Pertumbuhan'),

            Forms\Components\Select::make('tingkat_keseragaman')
                ->options([
                    'Tinggi' => 'Tinggi',
                    'Sedang' => 'Sedang',
                    'Rendah' => 'Rendah',
                ])
                ->required()
                ->label('Tingkat Keseragaman'),

            Forms\Components\Select::make('bebas_hama_penyakit')
                ->options([
                    '1' => 'Bebas', 
                    '0' => 'Tidak', 
                ])
                ->required() 
                ->label('Bebas Hama & Penyakit'),

            Select::make('kesimpulan')
                ->options([
                    'Lulus' => 'Lulus',
                    'Tidak Lulus' => 'Tidak Lulus',
                ])
                ->required()
                ->label('Kesimpulan')
                ->afterStateUpdated(function (callable $get, callable $set, $state) {
                    $permohonan = PermohonanSertifikasi::find($get('id_permohonan')); 
                    if ($permohonan) {
                        if ($state === 'Lulus') {
                            $permohonan->id_status_permohonan = 3; 
                        } elseif ($state === 'Tidak Lulus') {
                            $permohonan->id_status_permohonan = 4; 
                        }
                        $permohonan->save(); 
                    }
                }),

            Forms\Components\Textarea::make('catatan_pengujian')
                ->nullable()
                ->label('Catatan Pengujian'),

            Forms\Components\DatePicker::make('tanggal_pengujian')
                ->required()
                ->label('Tanggal Pengujian'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('permohonan.pemohon.nama_lengkap')
                ->sortable()
                ->label('Nama Pemohon'),
                TextColumn::make('penguji.name')
                ->sortable()
                ->label('Penguji'),
                TextColumn::make('no_uji')
                ->sortable()
                ->label('Nomor Uji'),
                TextColumn::make('kadar_air')
                ->sortable()
                ->label('Kadar Air (%)'),
                TextColumn::make('daya_kecambah')
                ->sortable()
                ->label('Daya Kecambah (%)'),
                TextColumn::make('kemurnian')
                ->sortable()
                ->label('Kemurnian (%)'),
                TextColumn::make('benih_murni')
                ->sortable()
                ->label('Benih Murni (%)'),
                TextColumn::make('kesehatan_benih')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Bebas' => 'success',
                        'Terinfeksi' => 'danger',
                        default => 'gray',
                    })
                    ->label('Kesehatan Benih'),
                TextColumn::make('benih_gulma')
                    ->sortable()
                    ->label('Benih Gulma'),
                TextColumn::make('kondisi_pertumbuhan')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Baik' => 'success',
                        'Sedang' => 'warning',
                        'Buruk' => 'danger',
                        default => 'gray',
                    })
                    ->label('Kondisi Pertumbuhan'),
                TextColumn::make('tingkat_keseragaman')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Tinggi' => 'success',
                        'Sedang' => 'warning',
                        'Rendah' => 'danger',
                        default => 'gray',
                    })
                    ->label('Tingkat Keseragaman'),
                TextColumn::make('bebas_hama_penyakit')
                    ->sortable()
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
                TextColumn::make('kesimpulan')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Lulus' => 'success',
                        'Tidak Lulus' => 'danger',
                        default => 'gray',
                    })
                    ->label('Kesimpulan'),
                TextColumn::make('catatan_pengujian')->sortable()->label('Catatan Pengujian'),
                TextColumn::make('tanggal_pengujian')->sortable()->label('Tanggal Pengujian'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kesimpulan')
                    ->options([
                        'Lulus' => 'Lulus',
                        'Tidak Lulus' => 'Tidak Lulus',
                    ])
                    ->label('Filter Hasil'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListPengujianBenihs::route('/'),
            'create' => Pages\CreatePengujianBenih::route('/create'),
            'edit' => Pages\EditPengujianBenih::route('/{record}/edit'),
        ];
    }
}
