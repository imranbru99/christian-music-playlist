<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ServiceSongResource\Pages;
use App\Models\ServiceSong;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceSongResource extends Resource
{
    protected static ?string $model = ServiceSong::class;

    protected static ?string $navigationIcon = 'heroicon-o-musical-note';

    protected static ?string $navigationLabel = 'Playlist';

    protected static ?string $modelLabel = 'Christian Music Playlist';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('song_title')->label('Song')->required()->maxLength(180),
                Forms\Components\DatePicker::make('service_on')->label('Service'),
                Forms\Components\TextInput::make('song_key')->label('Key')->required()->maxLength(180),
                Forms\Components\Select::make('moment')->label('Moment')->options(['gathering' => 'Gathering', 'word' => 'Word', 'offertory' => 'Offertory', 'communion' => 'Communion', 'sending' => 'Sending'])->required(),
                Forms\Components\TextInput::make('order_no')->label('Order')->numeric(),
                Forms\Components\Toggle::make('rehearsed')->label('Rehearsed'),
                Forms\Components\Textarea::make('chart_note')->label('Chart note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('song_title')->label('Song')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('service_on')->label('Service')->date()->sortable(),
                Tables\Columns\TextColumn::make('song_key')->label('Key')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('moment')->label('Moment')->badge()->searchable(),
                Tables\Columns\TextColumn::make('order_no')->label('Order')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('rehearsed')->label('Rehearsed')->boolean(),
                Tables\Columns\TextColumn::make('chart_note')->label('Chart note')->limit(40)->toggleable(),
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
