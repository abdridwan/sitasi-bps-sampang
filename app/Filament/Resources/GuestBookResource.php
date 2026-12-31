<?php

namespace App\Filament\Resources;

use App\Filament\Exports\GuestBookExporter;
use App\Filament\Resources\GuestBookResource\Pages;
use App\Filament\Resources\GuestBookResource\RelationManagers;
use App\Models\GuestBook;
use App\Models\PstOfficer;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;

class GuestBookResource extends Resource
{
    // model
    protected static ?string $model = GuestBook::class;

    // model label
    protected static ?string $modelLabel = 'Buku Tamu';
    protected static ?string $pluralModelLabel = 'Buku Tamu';

    // icon
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    // title nav
    protected static ?string $navigationLabel = 'Buku Tamu';

    // slug
    protected static ?string $slug = 'buku-tamu';

    // sort
    protected static ?int $navigationSort = 1;


    public static function form(Form $form): Form
    {
        // input form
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
                    ->hidden(fn(Get $get): bool => ! $get('keperluan')),
                TextInput::make('keperluan_lainnya')
                    ->label('Rincian Keperluan Lainnya')
                    ->visible(
                        fn(Get $get): bool =>
                        $get('detail_keperluan') === 'Lainnya'
                    )
                    ->required(
                        fn(Get $get): bool =>
                        $get('detail_keperluan') === 'Lainnya'
                    ),
                TextInput::make('no_hp')
                    ->label('No HP')
                    ->numeric()
                    ->required(),
                Select::make('petugas')
                    ->label('Petugas')
                    ->options(PstOfficer::all()->pluck('name', 'name'))
                    ->required(),
                Textarea::make('catatan_konsultasi')
                    ->label('Catatan Konsultasi')
                    ->required(),
                FileUpload::make('dokumentasi')
                    ->label('Upload Foto')
                    ->disk('public')
                    ->directory('dokumentasi')
                    ->image()
                    ->imageEditor()
                    ->maxSize(2048)
                    ->imageEditorAspectRatios([
                        '16:9',
                        '4:3',
                        '1:1'
                    ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        // table list
        return $table
            ->recordUrl(null)
            ->columns([
                TextColumn::make('name')
                    ->label('Nama'),
                TextColumn::make('instansi')
                    ->label('Asal/Instansi'),
                TextColumn::make('keperluan')
                    ->label('Keperluan'),
                TextColumn::make('detail_keperluan')
                    ->label('Detail Keperluan')
                    ->getStateUsing(function (GuestBook $record) {
                        if ($record->detail_keperluan === 'Lainnya') {
                            return $record->keperluan_lainnya ?? 'Lainnya';
                        }
                        return $record->detail_keperluan;
                    }),
                TextColumn::make('no_hp')
                    ->label('No HP'),
                TextColumn::make('petugas')
                    ->label('Petugas'),
                TextColumn::make('catatan_konsultasi')
                    ->label('Catatan Konsultasi')
                    // ->html()
                    ->limit(30),
                ImageColumn::make('dokumentasi')
                    ->label('Dokumentasi')
                    ->disk('public')
                    ->height(50)
                    ->width(50)
                    ->action(
                        Action::make('previewFoto')
                            ->modalHeading('Preview Gambar')
                            ->modalWidth(MaxWidth::TwoExtraLarge) // 'xs', 'sm', 'md', 'lg'
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                            ->modalContent(fn ($record) => view('filament.modals.image-preview', [
                                'url' => $record->dokumentasi ? Storage::url($record->dokumentasi) : null,
                            ]))
                    ),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d-m-Y'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Menunggu' => 'gray',
                        'Diproses' => 'warning',
                        'Selesai' => 'success'
                    })
                    ->getStateUsing(function (GuestBook $record) {
                        return $record->status;
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                ExportAction::make()
                    ->exporter(GuestBookExporter::class)
                    ->label('Export Buku Tamu')
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color('success')
                    ->modalHeading('Export Buku Tamu')
                    ->modalSubmitActionLabel('Export')
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                // ── Lihat QR Antrean ──
                Action::make('lihat_antrean')
                    ->label('Antrean')
                    ->icon('heroicon-o-qr-code')
                    ->color('gray')
                    ->visible(function (): bool {
                        /** @var User|null $user */
                        $user = Filament::auth()->user();

                        if (! $user) {
                            return false;
                        }

                        // Role 'Petugas' tidak bisa melihat/mengakses action QR antrean
                        return ! $user->hasRole('petugas');
                    })
                    ->modalHeading('Antrean')
                    ->modalContent(fn ($record) => view('filament.pages.actions.qr-antrean', ['record' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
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
            'index' => Pages\ListGuestBooks::route('/'),
            'create' => Pages\CreateGuestBook::route('/create'),
            'edit' => Pages\EditGuestBook::route('/{record}/edit'),
        ];
    }
}
