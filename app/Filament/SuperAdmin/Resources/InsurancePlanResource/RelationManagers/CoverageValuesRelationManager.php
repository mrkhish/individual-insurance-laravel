<?php

namespace App\Filament\SuperAdmin\Resources\InsurancePlanResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class CoverageValuesRelationManager extends RelationManager
{
    protected static string $relationship = 'coverageValues';
    protected static ?string $title = 'سقف تعهدات این طرح (ریال)';

    public function table(Table $table): Table
    {
        return $table
            ->description('عدد ۰ یعنی این تعهد در این طرح شامل نمی‌شود. برای افزودن/حذف عنوان تعهد از منوی «تعهدات» استفاده کنید.')
            ->modifyQueryUsing(fn ($query) => $query
                ->join('insurance_coverages', 'insurance_coverages.id', '=', 'insurance_coverage_plan.coverage_id')
                ->orderBy('insurance_coverages.sort_order')
                ->select('insurance_coverage_plan.*'))
            ->columns([
                Tables\Columns\TextColumn::make('coverage.title')->label('تعهد')->wrap(),
                Tables\Columns\TextInputColumn::make('amount')->label('سقف تعهد (ریال)')
                    ->type('number')->rules(['required', 'integer', 'min:0']),
            ])
            ->paginated(false);
    }
}
