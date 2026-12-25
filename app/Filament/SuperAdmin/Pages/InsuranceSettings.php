<?php

namespace App\Filament\SuperAdmin\Pages;

use App\Models\Insurance\InsuranceSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class InsuranceSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'بیمه انفرادی';
    protected static ?string $navigationLabel = 'تنظیمات نرخ';
    protected static ?string $title = 'تنظیمات نرخ بیمه انفرادی';
    protected static ?int $navigationSort = 3;
    protected static string $view = 'filament.pages.insurance-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'no_base_surcharge' => InsuranceSetting::get('no_base_surcharge'),
            'discount_percent'  => InsuranceSetting::get('discount_percent'),
            'valid_until'       => InsuranceSetting::get('valid_until'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('no_base_surcharge')->label('اضافه نرخ فاقد بیمه پایه (درصد)')->numeric()->minValue(0)->maxValue(100)->required(),
            TextInput::make('discount_percent')->label('تخفیف کد معرف / خرید قبلی (درصد)')->numeric()->minValue(0)->maxValue(100)->required(),
            TextInput::make('valid_until')->label('اعتبار نرخ‌ها تا پایان سال (شمسی)')->required()->maxLength(4),
        ])->statePath('data')->columns(3);
    }

    protected function getFormActions(): array
    {
        return [Action::make('save')->label('ذخیره')->submit('save')];
    }

    public function save(): void
    {
        $state = $this->form->getState();
        foreach (['no_base_surcharge', 'discount_percent', 'valid_until'] as $k) {
            InsuranceSetting::put($k, $state[$k]);
        }
        Notification::make()->success()->title('تنظیمات ذخیره شد')->send();
    }
}
