<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SangatNightResource\Pages;
use App\Models\SangatNight;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SangatNightResource extends Resource
{
    protected static ?string $model = SangatNight::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Sangat';

    protected static ?string $modelLabel = 'Sikh Community';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('gathering_name')->label('Gathering')->required()->maxLength(180),
                Forms\Components\TextInput::make('gurdwara_name')->label('Gurdwara')->required()->maxLength(180),
                Forms\Components\DatePicker::make('meets_on')->label('Meets'),
                Forms\Components\TextInput::make('theme_name')->label('Theme')->required()->maxLength(180),
                Forms\Components\TextInput::make('attended')->label('Attended')->numeric(),
                Forms\Components\Toggle::make('youth')->label('Youth sitting'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('gathering_name')->label('Gathering')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('gurdwara_name')->label('Gurdwara')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('meets_on')->label('Meets')->date()->sortable(),
                Tables\Columns\TextColumn::make('theme_name')->label('Theme')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('attended')->label('Attended')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('youth')->label('Youth sitting')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
