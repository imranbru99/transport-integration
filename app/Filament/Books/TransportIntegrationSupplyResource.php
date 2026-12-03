<?php

namespace App\Filament\Books;

use App\Filament\Books\TransportIntegrationSupplyResource\Pages;
use App\Models\TransportIntegrationSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransportIntegrationSupplyResource extends Resource
{
    protected static ?string $model = TransportIntegrationSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Transport Integration';

    protected static ?string $modelLabel = 'Suppliers · Transport Integration';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('supplier_name')->label('Supplier')->required()->maxLength(180),
                Forms\Components\TextInput::make('item_name')->label('Item')->required()->maxLength(180),
                Forms\Components\DatePicker::make('next_delivery')->label('Next delivery'),
                Forms\Components\Toggle::make('preferred')->label('Preferred'),
                Forms\Components\TextInput::make('contact_name')->label('Supplier contact')->required()->maxLength(180),
                Forms\Components\Textarea::make('supply_note')->label('Supply note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier_name')->label('Supplier')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('item_name')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_delivery')->label('Next delivery')->date()->sortable(),
                Tables\Columns\IconColumn::make('preferred')->label('Preferred')->boolean(),
                Tables\Columns\TextColumn::make('contact_name')->label('Supplier contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('supply_note')->label('Supply note')->limit(40)->toggleable(),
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
