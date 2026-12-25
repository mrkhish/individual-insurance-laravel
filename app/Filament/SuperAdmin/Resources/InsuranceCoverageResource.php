<?php

namespace App\Filament\SuperAdmin\Resources;

use App\Filament\SuperAdmin\Resources\InsuranceCoverageResource\Pages;
use App\Models\Insurance\InsuranceCoverage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InsuranceCoverageResource extends Resource
{
    protected static ?string $model = InsuranceCoverage::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'بیمه انفرادی';
    protected static ?string $navigationLabel = 'تعهدات';
    protected static ?string $modelLabel = 'تعهد';
    protected static ?string $pluralModelLabel = 'تعهدات';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Textarea::make('title')->label('عنوان کامل تعهد')->required()->rows(2)->columnSpanFull(),
            Forms\Components\TextInput::make('short_title')->label('عنوان کوتاه (برای کارت طرح)')->maxLength(60),
            Forms\Components\TextInput::make('sort_order')->label('ترتیب')->numeric()->default(0),
            Forms\Components\Toggle::make('is_highlight')->label('نمایش روی کارت طرح‌ها'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')->label('#')->sortable(),
                Tables\Columns\TextColumn::make('title')->label('تعهد')->wrap()->limit(80)->searchable(),
                Tables\Columns\TextColumn::make('short_title')->label('عنوان کوتاه'),
                Tables\Columns\ToggleColumn::make('is_highlight')->label('روی کارت'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageInsuranceCoverages::route('/')];
    }
}
