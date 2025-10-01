<?php

namespace App\Filament\Resources\Clients\Pages;

use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Imports\ClientImporter;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListClients extends ListRecords
{
    protected static string $resource = ClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add Client')
                ->icon('typ-user-add'),
            ImportAction::make()
                ->importer(ClientImporter::class)
                ->label('Import Clients')
                ->color('success')
                ->icon('typ-document-add')
                ->extraAttributes([
                    'class' => 'text-white',
                ]),
        ];
    }
}
