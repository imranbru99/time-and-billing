<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TimeBillResource\Pages;
use App\Models\TimeBill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TimeBillResource extends Resource
{
    protected static ?string $model = TimeBill::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Time and bill';

    protected static ?string $modelLabel = 'Time and Billing';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('client')->label('Client')->required()->maxLength(180),
                Forms\Components\TextInput::make('hours')->label('Hours')->numeric(),
                Forms\Components\TextInput::make('rate')->label('Rate')->numeric(),
                Forms\Components\Toggle::make('billed')->label('Billed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours')->label('Hours')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rate')->label('Rate')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('billed')->label('Billed')->boolean(),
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
