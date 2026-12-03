<?php

namespace App\Filament\Books;

use App\Filament\Books\TransportIntegrationCrewResource\Pages;
use App\Models\TransportIntegrationCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransportIntegrationCrewResource extends Resource
{
    protected static ?string $model = TransportIntegrationCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Cairo';

    protected static ?string $modelLabel = 'Crew · Cairo';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('crew_name')->label('Person')->required()->maxLength(180),
                Forms\Components\TextInput::make('role_title')->label('Role title')->required()->maxLength(180),
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\Toggle::make('overtime_ok')->label('Overtime ok'),
                Forms\Components\Textarea::make('crew_note')->label('Crew note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('emergency_name')->label('Emergency contact')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('crew_name')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role_title')->label('Role title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('overtime_ok')->label('Overtime ok')->boolean(),
                Tables\Columns\TextColumn::make('crew_note')->label('Crew note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('emergency_name')->label('Emergency contact')->searchable()->sortable(),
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
