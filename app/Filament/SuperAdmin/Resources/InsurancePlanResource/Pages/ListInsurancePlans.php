<?php

namespace App\Filament\SuperAdmin\Resources\InsurancePlanResource\Pages;

use App\Filament\SuperAdmin\Resources\InsurancePlanResource;
use App\Services\Insurance\CatalogImporter;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;

class ListInsurancePlans extends ListRecords
{
    protected static string $resource = InsurancePlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('importExcel')
                ->label('بارگذاری دستی از اکسل')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('gray')
                ->modalHeading('بارگذاری بسته بیمه انفرادی از فایل اکسل')
                ->modalDescription('فایل باید همان قالب «اعلام بسته بیمه انفرادی» باشد. تعهدات و حق بیمه‌ی موجود با مقادیر فایل جایگزین می‌شود.')
                ->modalSubmitActionLabel('بارگذاری و اعمال')
                ->form([
                    FileUpload::make('file')
                        ->label('فایل اکسل (xlsx)')
                        ->disk('local')->directory('insurance-imports')
                        ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                        ->required(),
                ])
                ->action(function (array $data) {
                    try {
                        $path = Storage::disk('local')->path($data['file']);
                        $res = CatalogImporter::apply(CatalogImporter::parse(CatalogImporter::readFile($path)));
                        Notification::make()->success()->title('بارگذاری انجام شد')
                            ->body("طرح: {$res['plans']} | تعهد: {$res['coverages']} (جدید: {$res['new_coverages']}) | ردیف نرخ: {$res['rates']}")
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()->danger()->title('خطا در بارگذاری فایل')->body($e->getMessage())->persistent()->send();
                    }
                }),
            Actions\CreateAction::make(),
        ];
    }
}
