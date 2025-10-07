<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DetailhotelResource\Pages;
use App\Filament\Resources\DetailhotelResource\RelationManagers;
use App\Models\DetailHotel;
use App\Models\Hotel;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;

class DetailhotelResource extends Resource
{
    protected static ?string $model = DetailHotel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('hotel_id')
                    ->options(Hotel::all()->pluck('id', 'id'))
                    ->label('hotel_id'),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('deskripsi')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('harga')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('alamat')
                    ->required()
                    ->maxLength(255),
                    FileUpload::make('image')
                    ->image()
                    ->required(),
                    FileUpload::make('image2')
                    ->image()
                    ->required(),
                    FileUpload::make('image3')
                    ->image()
                    ->required(),
                TextInput::make('latitude')
                    ->required()
                    ->numeric()
                    ->step(0.00000001)
                    ->label('latitude'),
                TextInput::make('longtitude')
                    ->required()
                    ->numeric()
                    ->step(0.00000001)
                    ->label('longtitude'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hotel_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('harga')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('alamat')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\ImageColumn::make('image2'),
                Tables\Columns\ImageColumn::make('image3'),
                Tables\Columns\TextColumn::make('latitude'),
                Tables\Columns\TextColumn::make('longtitude'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDetailhotels::route('/'),
            'create' => Pages\CreateDetailhotel::route('/create'),
            'edit' => Pages\EditDetailhotel::route('/{record}/edit'),
        ];
    }
}