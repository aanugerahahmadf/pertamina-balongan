<?php

namespace App\Filament\Resources\Cctvs\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Radio;
use Filament\Schemas\Schema;

class CctvForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('building_id')
                    ->relationship('building', 'name')
                    ->required(),
                Select::make('room_id')
                    ->relationship('room', 'name'),
                TextInput::make('name')
                    ->required(),
                TextInput::make('ip_rtsp')
                    ->required(),
                Radio::make('status')
                    ->options([
                        'online' => 'Online',
                        'offline' => 'Offline',
                        'maintenance' => 'Maintenance',
                    ])
                    ->columns(3)
                    ->inline()
                    ->required()
                    ->default('offline'),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                TextInput::make('hls_path'),
                DateTimePicker::make('last_seen_at'),
            ]);
    }
}
