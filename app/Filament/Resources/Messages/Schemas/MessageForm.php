<?php

namespace App\Filament\Resources\Messages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('from_user_id')
                    ->relationship('fromUser', 'name')
                    ->required(),
                Select::make('to_user_id')
                    ->relationship('toUser', 'name')
                    ->required(),
                Textarea::make('body')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('subject'),
                TextInput::make('type')
                    ->required()
                    ->default('message'),
                TextInput::make('priority')
                    ->required()
                    ->default('medium'),
                DateTimePicker::make('read_at'),
                DateTimePicker::make('archived_at'),
            ]);
    }
}
