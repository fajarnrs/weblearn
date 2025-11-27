<?php

namespace App\Filament\Resources\SiteProfileResource\Pages;

use App\Filament\Resources\SiteProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageSiteProfiles extends ManageRecords
{
    protected static string $resource = SiteProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
