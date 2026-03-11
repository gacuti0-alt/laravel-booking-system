<?php

namespace App\Filament\Resources\Bookings\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('property.name')
                    ->label('Property')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User'),

                Tables\Columns\TextColumn::make('start_date'),

                Tables\Columns\TextColumn::make('end_date'),
            ]);
    }
}