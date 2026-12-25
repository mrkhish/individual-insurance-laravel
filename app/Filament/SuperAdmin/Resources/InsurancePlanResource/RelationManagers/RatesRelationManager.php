<?php

namespace App\Filament\SuperAdmin\Resources\InsurancePlanResource\RelationManagers;

use App\Models\Insurance\InsuranceRate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RatesRelationManager extends RelationManager
{
    protected static string $relationship = 'rates';
    protected static ?string $title = 'حق بیمه سالیانه (ریال) — به تفکیک سن و فرانشیز';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('age_group')->label('بازه سنی')->options(InsuranceRate::AGE_GROUPS)->required(),
            Forms\Components\TextInput::make('franchise')->label('فرانشیز (درصد)')->numeric()->minValue(0)->maxValue(100)->required(),
            Forms\Components\TextInput::make('premium')->label('حق بیمه سالیانه (ریال)')->numeric()->minValue(0)->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->orderBy('age_group')->orderBy('franchise'))
            ->columns([
                Tables\Columns\TextColumn::make('age_group')->label('بازه سنی')
                    ->formatStateUsing(fn ($state) => InsuranceRate::AGE_GROUPS[$state] ?? $state),
                Tables\Columns\TextColumn::make('franchise')->label('فرانشیز')->suffix('٪'),
                Tables\Columns\TextInputColumn::make('premium')->label('حق بیمه سالیانه (ریال)')
                    ->type('number')->rules(['required', 'integer', 'min:0']),
            ])
            ->paginated(false)
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('افزودن ردیف نرخ')
                    ->using(fn (array $data) => $this->getOwnerRecord()->rates()->updateOrCreate(
                        ['age_group' => $data['age_group'], 'franchise' => $data['franchise']],
                        ['premium' => $data['premium']]
                    )),
            ])
            ->actions([Tables\Actions\DeleteAction::make()]);
    }
}
