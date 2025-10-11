<?php

namespace App\Filament\Resources\Messages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class MessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('5s')
            ->columns([
                TextColumn::make('fromUser.name')
                    ->searchable()
                    ->label('From'),
                TextColumn::make('toUser.name')
                    ->searchable()
                    ->label('To'),
                TextColumn::make('body')
                    ->limit(50)
                    ->searchable()
                    ->label('Message'),
                TextColumn::make('subject')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('type')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('priority')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('read_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                SelectFilter::make('from_user_id')
                    ->relationship('fromUser', 'name')
                    ->label('From User')
                    ->searchable(),
                SelectFilter::make('to_user_id')
                    ->relationship('toUser', 'name')
                    ->label('To User')
                    ->searchable(),
                SelectFilter::make('type')
                    ->options([
                        'message' => 'Message',
                        'notification' => 'Notification',
                        'alert' => 'Alert',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->iconButton()
                    ->color('info')
                    ->size('lg'),
                EditAction::make()
                    ->iconButton()
                    ->color('warning')
                    ->size('lg'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
