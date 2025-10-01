<?php

namespace App\Filament\Resources\Cctvs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CctvsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('building.name')
                    ->label('Building')
                    ->searchable(),
                TextColumn::make('room.name')
                    ->label('Room')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('ip_rtsp')
                    ->label('RTSP')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'online',
                        'danger' => 'offline',
                        'warning' => 'maintenance',
                    ]),
                TextColumn::make('hls_path')
                    ->label('HLS')
                    ->formatStateUsing(fn ($state) => $state ? 'Open' : '-')
                    ->url(fn ($record) => $record->hls_path ?: null, true),
                TextColumn::make('last_seen_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                Action::make('Export')
                    ->url(fn() => route('export.cctvs'))
                    ->openUrlInNewTab(),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
