<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MarketReportResource\Pages;
use App\Models\MarketReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MarketReportResource extends Resource
{
    protected static ?string $model = MarketReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationLabel = 'Reports';

    protected static ?string $modelLabel = 'Marketing Reports';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('period')->label('Period')->required()->maxLength(180),
                Forms\Components\TextInput::make('headline')->label('Headline')->required()->maxLength(180),
                Forms\Components\Textarea::make('decision')->label('Decision')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('shared')->label('Shared'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('period')->label('Period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('headline')->label('Headline')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('decision')->label('Decision')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('shared')->label('Shared')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
