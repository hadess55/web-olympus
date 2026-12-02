<?php

namespace App\Filament\Resources\Technologies\Pages;

use App\Filament\Resources\Technologies\TechnologyResource;
use App\Models\Technology;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListTechnologies extends ListRecords
{
    protected static string $resource = TechnologyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncDefaults')
                ->label('Sinkronkan Teknologi Bawaan')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->requiresConfirmation()
                ->modalHeading('Sinkronkan Teknologi Bawaan')
                ->modalDescription('Menambahkan daftar teknologi bawaan Olympus Project yang belum ada ke dalam database, tanpa mengubah data yang sudah Anda atur.')
                ->modalSubmitActionLabel('Ya, Sinkronkan')
                ->action(function (): void {
                    $created = Technology::syncDefaults();

                    Notification::make()
                        ->success()
                        ->title($created > 0
                            ? "{$created} teknologi bawaan berhasil ditambahkan."
                            : 'Seluruh teknologi bawaan sudah lengkap.')
                        ->send();
                }),

            CreateAction::make()
                ->label('Tambah Teknologi'),
        ];
    }
}
