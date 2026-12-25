<?php

namespace App\Filament\SuperAdmin\Resources;

use App\Filament\SuperAdmin\Resources\InsurancePlanResource\Pages;
use App\Filament\SuperAdmin\Resources\InsurancePlanResource\RelationManagers;
use App\Models\Insurance\InsurancePlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InsurancePlanResource extends Resource
{
    protected static ?string $model = InsurancePlan::class;
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationGroup = 'بیمه انفرادی';
    protected static ?string $navigationLabel = 'طرح‌ها و نرخ‌ها';
    protected static ?string $modelLabel = 'طرح';
    protected static ?string $pluralModelLabel = 'طرح‌ها';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('نام طرح')->required()->maxLength(100),
            Forms\Components\TextInput::make('slug')->label('شناسه لاتین (یکتا)')
                ->required()->alphaDash()->maxLength(40)->unique(ignoreRecord: true)
                ->helperText('فقط حروف لاتین، عدد و خط تیره؛ بعد از ساخت تغییر ندهید.'),
            Forms\Components\TextInput::make('badge')->label('برچسب روی کارت (مثلاً پیشنهادی)')->maxLength(30),
            Forms\Components\TextInput::make('sort_order')->label('ترتیب نمایش')->numeric()->default(0),
            Forms\Components\Toggle::make('is_featured')->label('طرح ویژه (کارت پررنگ)'),
            Forms\Components\Toggle::make('is_active')->label('فعال (نمایش در سایت)')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('نام طرح')->searchable(),
                Tables\Columns\TextColumn::make('slug')->label('شناسه'),
                Tables\Columns\TextColumn::make('badge')->label('برچسب')->badge(),
                Tables\Columns\IconColumn::make('is_featured')->label('ویژه')->boolean(),
                Tables\Columns\ToggleColumn::make('is_active')->label('فعال'),
                Tables\Columns\TextColumn::make('sort_order')->label('ترتیب')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\RatesRelationManager::class,
            RelationManagers\CoverageValuesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListInsurancePlans::route('/'),
            'create' => Pages\CreateInsurancePlan::route('/create'),
            'edit'   => Pages\EditInsurancePlan::route('/{record}/edit'),
        ];
    }
}
