<?php

namespace App\Filament\Resources\Portofolios\Tables;

use App\Models\Portofolio;
use App\Models\Technology;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PortofoliosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('create_date', 'desc')
            ->columns([
                ImageColumn::make('tumbnail')
                    ->label('Cover')
                    ->disk('public')
                    ->imageHeight(44),

                TextColumn::make('name')
                    ->label('Nama Proyek')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->color('gray')
                    ->toggleable(),

                TextColumn::make('technologies')
                    ->label('Teknologi')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Technology::labelFor($state)),

                TextColumn::make('create_date')
                    ->label('Tanggal Buat')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('Lihat Web')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Portofolio $record): string => route('project.show', $record->slug), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
