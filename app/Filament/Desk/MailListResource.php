<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MailListResource\Pages;
use App\Models\MailList;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MailListResource extends Resource
{
    protected static ?string $model = MailList::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Lists';

    protected static ?string $modelLabel = 'Email List Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('List')->required()->maxLength(180),
                Forms\Components\TextInput::make('count')->label('Count')->numeric(),
                Forms\Components\TextInput::make('source')->label('Source')->required()->maxLength(180),
                Forms\Components\Toggle::make('consent')->label('Consent recorded'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('List')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('count')->label('Count')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('consent')->label('Consent recorded')->boolean(),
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
