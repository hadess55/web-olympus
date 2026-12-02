<?php

namespace App\Filament\Resources\Portofolios\Schemas;

use App\Models\Portofolio;
use App\Models\Technology;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class PortofolioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Nama Project')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                        if ($operation === 'create' && blank($get('slug'))) {
                            $set('slug', Str::slug($state ?? ''));
                        }
                    })
                    ->columnSpan(1),

                TextInput::make('slug')
                    ->label('Slug')
                    ->placeholder('Contoh: sistem-informasi')
                    ->required()
                    ->columnSpan(1),

                CheckboxList::make('technologies')
                    ->label('Teknologi yang Digunakan')
                    ->options(fn (?Portofolio $record): array => Technology::portfolioOptions(
                        is_array($record?->technologies) ? $record->technologies : [],
                    ))
                    ->descriptions(fn (?Portofolio $record): array => Technology::portfolioDescriptions(
                        is_array($record?->technologies) ? $record->technologies : [],
                    ))
                    ->columns(3)
                    ->searchable()
                    ->bulkToggleable()
                    ->helperText('Pilih teknologi dari Master Teknologi, atau klik tombol di kanan atas untuk menambah teknologi baru.')
                    ->hintAction(
                        Action::make('quickCreateTechnology')
                            ->label('Tambah Teknologi Baru')
                            ->icon(Heroicon::OutlinedPlusCircle)
                            ->modalHeading('Tambah Master Teknologi Baru')
                            ->modalDescription('Teknologi baru akan otomatis tersimpan ke Master Teknologi dan langsung terpilih pada proyek ini.')
                            ->modalSubmitActionLabel('Simpan & Pilih')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Teknologi')
                                    ->placeholder('Contoh: Vue.js, PostgreSQL, Docker')
                                    ->required()
                                    ->maxLength(100),

                                Select::make('category')
                                    ->label('Kategori')
                                    ->options(Technology::CATEGORIES)
                                    ->default('frontend')
                                    ->required()
                                    ->native(false),

                                Select::make('badge_color')
                                    ->label('Warna Badge')
                                    ->options(Technology::BADGE_COLOR_OPTIONS)
                                    ->default('sky')
                                    ->required()
                                    ->native(false),

                                TextInput::make('iconify_icon')
                                    ->label('Kode Ikon Iconify (Opsional)')
                                    ->placeholder('Contoh: logos:vue, logos:postgresql, logos:docker-icon')
                                    ->maxLength(120),

                                Toggle::make('is_featured')
                                    ->label('Tampilkan juga di Marquee Beranda')
                                    ->default(true),
                            ])
                            ->action(function (array $data, Get $get, Set $set): void {
                                $baseSlug = Str::slug($data['name']);
                                $slug = $baseSlug !== '' ? $baseSlug : 'tech-'.Str::lower(Str::random(5));

                                $technology = Technology::firstOrCreate(
                                    ['slug' => $slug],
                                    [
                                        'name' => $data['name'],
                                        'category' => $data['category'],
                                        'badge_color' => $data['badge_color'],
                                        'iconify_icon' => $data['iconify_icon'] ?: null,
                                        'is_featured' => (bool) ($data['is_featured'] ?? true),
                                        'is_active' => true,
                                        'sort_order' => ((int) Technology::max('sort_order')) + 1,
                                    ],
                                );

                                $current = is_array($get('technologies')) ? $get('technologies') : [];
                                $set('technologies', array_values(array_unique([...$current, $technology->slug])));

                                Notification::make()
                                    ->success()
                                    ->title("Teknologi \"{$technology->name}\" berhasil ditambahkan dan dipilih.")
                                    ->send();
                            }),
                    )
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->autosize()
                    ->columnSpan(2),

                DatePicker::make('create_date')
                    ->label('Tanggal Buat')
                    ->native(false)
                    ->displayFormat('d M Y')
                    ->closeOnDateSelection()
                    ->columnSpan(1),

                FileUpload::make('tumbnail')
                    ->label('Thumbnail')
                    ->image()
                    ->maxFiles(1)
                    ->disk('public')
                    ->directory('tumbnail')
                    ->visibility('public')
                    ->imageEditor()
                    ->imageResizeMode('cover')
                    ->imageResizeTargetWidth(768)
                    ->imageResizeTargetHeight(480)
                    ->rules([
                        'mimes:jpg,jpeg,png,webp',
                        'max:2048',
                        'dimensions:ratio=16/10,min_width=700,min_height=440',
                    ])
                    ->columnSpan(1),

                FileUpload::make('image')
                    ->label('Gambar Lainnya')
                    ->image()
                    ->multiple()
                    ->maxParallelUploads(8)
                    ->maxFiles(8)
                    ->disk('public')
                    ->directory('portofolio')
                    ->visibility('public')
                    ->imageEditor()
                    ->columnSpan(2),
            ]);

    }
}
