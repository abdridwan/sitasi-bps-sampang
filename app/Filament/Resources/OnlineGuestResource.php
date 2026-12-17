<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OnlineGuestResource\Pages;
use App\Filament\Resources\OnlineGuestResource\RelationManagers;
use App\Models\GuestBook;
use App\Models\OnlineGuest;
use App\Models\PstOfficer;
use App\Services\JadwalPetugasService;
use Filament\Tables\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OnlineGuestResource extends Resource
{
    // model
    protected static ?string $model = OnlineGuest::class;

    // label
    protected  static ?string $modelLabel = 'Tamu Online';

    protected  static ?string $pluralModelLabel = 'Tamu Online';

    // icon
    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    // title nav
    protected static ?string $navigationLabel = 'Tamu Online';

    // navigation badge
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Nama')
                    ->required(),
                TextInput::make('instansi')
                    ->label('Asal/Instansi')
                    ->required(),
                Select::make('keperluan')
                    ->label('Keperluan')
                    ->options([
                        'PST' => 'PST',
                        'NON PST' => 'Non PST',
                    ])
                    ->live()
                    ->required(),
                Select::make('detail_keperluan')
                    ->label('Detail Keperluan')
                    ->options(function (Get $get) {
                        if ($get('keperluan') === 'PST') {
                            return [
                                'Rekomendasi statistik' => 'Rekomendasi Statistik',
                                'Konsultasi Data' => 'Konsultasi Data',
                                'Permintaan Data' => 'Permintaan Data',
                                'Lainnya' => 'Lainnya',
                            ];
                        }

                        if ($get('keperluan') === 'NON PST') {
                            return [
                                'Keperluan Instansi' => 'Keperluan Instansi',
                                'Keperluan Umum' => 'Keperluan Umum',
                                'Lainnya' => 'Lainnya',
                            ];
                        }

                        return [];
                    })
                    ->live()
                    ->required()
                    ->hidden(fn (Get $get): bool => !$get('keperluan')),
                TextInput::make('keperluan_lainnya')
                    ->label('Rincian Keperluan Lainnya')
                    ->visible(
                        fn (Get $get): bool => $get('detail_keperluan') === 'Lainnya'
                    )
                    ->required(
                        fn (Get $get): bool => $get('detail_keperluan') === 'Lainnya'
                    ),
                TextInput::make('no_hp')
                    ->label('No HP')
                    ->numeric(),
                Select::make('petugas')
                    ->label('Petugas')
                    ->searchable()
                    ->default(function () {
                        return JadwalPetugasService::getJadwalHariIni()['petugasHariIni']->name;
                    })
                    ->options(PstOfficer::all()->pluck('name', 'name'))
                    ->required()
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama'),
                TextColumn::make('instansi')
                    ->label('Asal/Instansi'),
                TextColumn::make('keperluan')
                    ->label('Keperluan')
                    ->getStateUsing(function (OnlineGuest $record) {
                        if ($record->detail_keperluan === 'Lainnya') {
                            return $record->keperluan_lainnya ?? 'Lainnya';
                        }

                        return $record->detail_keperluan;
                    }),
                TextColumn::make('no_hp')
                    ->label('No HP'),
                TextColumn::make('petugas')
                    ->label('Petugas'),
                
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Action::make('selesai')
                    ->label('Selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->form([
                        Textarea::make('catatan_konsultasi')
                            ->label('Catatan Konsultasi')
                            ->required()
                            ->rows(3)
                            ->placeholder('Tuliskan ringkasan konsultasi atau hasil pelayanan...'),
                        FileUpload::make('dokumentasi')
                            ->label('Upload Foto')
                            ->image()
                            ->extraInputAttributes(['capture', 'environment']) // or 'environment' for rear camera
                            ->disk('public')
                            ->directory('dokumentasi')
                            ->nullable(),
                    ])
                    ->action(function ($record, array $data) {
                        // move to guest_books table
                        $guestBook = new GuestBook;
                        $guestBook->name = $record->name;
                        $guestBook->instansi = $record->instansi;
                        $guestBook->keperluan = $record->keperluan;
                        $guestBook->detail_keperluan = $record->detail_keperluan;
                        $guestBook->keperluan_lainnya = $record->keperluan_lainnya;
                        $guestBook->no_hp = $record->no_hp;
                        $guestBook->petugas = $record->petugas;
                        $guestBook->catatan_konsultasi = $data['catatan_konsultasi'];
                        $guestBook->dokumentasi = $data['dokumentasi'] ?? null;
                        $guestBook->status = 'Selesai';
                        $guestBook->save();

                        // Hapus dari ruang tunggu online
                        $record->delete();

                        Notification::make()
                            ->title('Data masuk Buku Tamu')
                            ->success()
                            ->send();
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
        return [
            'index' => Pages\ListOnlineGuests::route('/'),
            'create' => Pages\CreateOnlineGuest::route('/create'),
            'edit' => Pages\EditOnlineGuest::route('/{record}/edit'),
        ];
    }
}
