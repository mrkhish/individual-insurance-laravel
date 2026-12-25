<?php

namespace App\Filament\SuperAdmin\Resources\InsuranceCoverageResource\Pages;

use App\Filament\SuperAdmin\Resources\InsuranceCoverageResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageInsuranceCoverages extends ManageRecords
{
    protected static string $resource = InsuranceCoverageResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
