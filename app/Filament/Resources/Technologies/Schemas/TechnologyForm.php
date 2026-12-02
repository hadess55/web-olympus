<?php

namespace App\Filament\Resources\Technologies\Schemas;

use App\Models\Technology;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class TechnologyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Teknologi')
                    ->description('Atur nama, kategori, dan warna tampilan badge teknologi.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Teknologi')
                            ->placeholder('Contoh: Vue.js, PostgreSQL, Docker')
                            ->required()
                            ->maxLength(100)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                                if ($operation === 'create' || blank($get('slug'))) {
                                    $set('slug', Str::slug($state ?? ''));
                                }
                            }),

                        TextInput::make('slug')
                            ->label('Kode Unik (Slug)')
                            ->placeholder('Contoh: vuejs, postgresql, docker')
                            ->required()
                            ->maxLength(100)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->disabledOn('edit')
                            ->helperText('Digunakan sebagai pengenal pada data portofolio. Otomatis terisi dari nama.'),

                        Select::make('category')
                            ->label('Kategori')
                            ->options(Technology::CATEGORIES)
                            ->default('frontend')
                            ->required()
                            ->native(false),

                        Select::make('badge_color')
                            ->label('Warna Badge di Portofolio')
                            ->options(Technology::BADGE_COLOR_OPTIONS)
                            ->default('sky')
                            ->required()
                            ->native(false),
                    ]),

                Section::make('Ikon / Logo & Pengaturan Tampilan')
                    ->description('Gunakan kode ikon Iconify secara instan atau unggah file logo sendiri.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('iconify_icon')
                            ->label('Kode Ikon Iconify (Tanpa Upload)')
                            ->placeholder('Contoh: logos:vue, logos:postgresql, logos:docker-icon')
                            ->maxLength(120)
                            ->helperText(new HtmlString(
                                'Cari kode ikon di <a href="https://icon-sets.iconify.design/" target="_blank" rel="noopener" style="color:#38bdf8;text-decoration:underline;">Iconify Icon Sets</a> (misal: <code>logos:vue</code>, <code>logos:mysql-icon</code>, <code>logos:typescript-icon</code>). Kosongkan jika memakai ikon bawaan atau upload logo.'
                            )),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(fn (): int => ((int) Technology::max('sort_order')) + 1)
                            ->minValue(0)
                            ->required()
                            ->helperText('Angka lebih kecil tampil lebih dulu (bisa juga geser baris langsung di tabel).'),

                        FileUpload::make('logo_path')
                            ->label('Atau Upload Logo Custom (Opsional)')
                            ->disk('public')
                            ->directory('technologies')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp', 'image/jpeg'])
                            ->maxSize(1024)
                            ->helperText('Format SVG, PNG, atau WebP (maks. 1 MB). Jika diisi, logo upload akan diprioritaskan.')
                            ->columnSpanFull(),

                        Toggle::make('invert_on_dark')
                            ->label('Invert Warna Logo di Background Gelap')
                            ->helperText('Aktifkan jika logo berwarna hitam pekat (seperti Next.js / GitHub) agar terlihat putih terang.')
                            ->default(false),

                        Toggle::make('is_featured')
                            ->label('Tampilkan di Marquee Beranda')
                            ->helperText('Tampilkan logo teknologi ini pada baris animasi Tech Stack di halaman utama.')
                            ->default(true),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->helperText('Jika dinonaktifkan, teknologi disembunyikan dari form proyek baru dan halaman depan.')
                            ->default(true),
                    ]),
            ]);
    }
}
