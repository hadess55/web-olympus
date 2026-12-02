<?php

namespace App\Filament\Resources\Technologies\Tables;

use App\Models\Technology;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TechnologiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('logo_preview')
                    ->label('Logo')
                    ->html()
                    ->state(function (Technology $record): string {
                        $invertStyle = $record->invert_on_dark ? 'filter:invert(1) brightness(2);' : '';
                        $boxStyle = 'display:inline-flex;align-items:center;justify-content:center;width:2.25rem;height:2.25rem;border-radius:0.5rem;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);';

                        if ($record->logo_url) {
                            return '<div style="'.$boxStyle.'"><img src="'.e($record->logo_url).'" alt="'.e($record->name).'" style="width:1.35rem;height:1.35rem;object-fit:contain;'.$invertStyle.'" /></div>';
                        }

                        if ($record->iconify_icon) {
                            return '<div style="'.$boxStyle.'"><iconify-icon icon="'.e($record->iconify_icon).'" style="font-size:1.35rem;'.$invertStyle.'"></iconify-icon></div>';
                        }

                        return '<div style="'.$boxStyle.'font-size:0.75rem;font-weight:700;color:#94a3b8;">'.e(strtoupper(substr($record->name, 0, 2))).'</div>';
                    }),

                TextColumn::make('name')
                    ->label('Nama Teknologi')
                    ->description(fn (Technology $record): string => $record->slug)
                    ->searchable(['name', 'slug'])
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Technology::CATEGORIES[$state] ?? ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'backend' => 'danger',
                        'frontend' => 'info',
                        'mobile' => 'primary',
                        'database' => 'success',
                        'devops' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('badge_color')
                    ->label('Warna Badge')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'rose' => 'danger',
                        'amber' => 'warning',
                        'emerald' => 'success',
                        'sky', 'cyan', 'blue', 'indigo', 'purple' => 'info',
                        default => 'gray',
                    })
                    ->toggleable(),

                ToggleColumn::make('is_featured')
                    ->label('Tampil di Beranda'),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(Technology::CATEGORIES),

                TernaryFilter::make('is_featured')
                    ->label('Tampil di Beranda'),

                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
