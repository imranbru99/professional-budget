<?php

namespace App\Filament\Books;

use App\Filament\Books\ProfessionalBudgetDiaryResource\Pages;
use App\Models\ProfessionalBudgetDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfessionalBudgetDiaryResource extends Resource
{
    protected static ?string $model = ProfessionalBudgetDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Quietgate';

    protected static ?string $modelLabel = 'Diary · Quietgate';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\DatePicker::make('follow_up_on')->label('Follow up'),
                Forms\Components\TextInput::make('witness_name')->label('Witness')->required()->maxLength(180),
                Forms\Components\Toggle::make('public_flag')->label('Visible to the team'),
                Forms\Components\DatePicker::make('happened_on')->label('Happened'),
                Forms\Components\DateTimePicker::make('happened_at')->label('Time'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('follow_up_on')->label('Follow up')->date()->sortable(),
                Tables\Columns\TextColumn::make('witness_name')->label('Witness')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('public_flag')->label('Visible to the team')->boolean(),
                Tables\Columns\TextColumn::make('happened_on')->label('Happened')->date()->sortable(),
                Tables\Columns\TextColumn::make('happened_at')->label('Time')->date()->sortable(),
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
