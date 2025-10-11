<?php

namespace App\Filament\Resources\Cctvs;

use App\Filament\Resources\Cctvs\Pages\CreateCctv;
use App\Filament\Resources\Cctvs\Pages\EditCctv;
use App\Filament\Resources\Cctvs\Pages\ListCctvs;
use App\Filament\Resources\Cctvs\Pages\LiveStream;
use App\Filament\Resources\Cctvs\Pages\ViewCctv;
use App\Filament\Resources\Cctvs\Schemas\CctvForm;
use App\Filament\Resources\Cctvs\Schemas\CctvInfolist;
use App\Filament\Resources\Cctvs\Tables\CctvsTable;
use App\Models\Cctv;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class CctvResource extends Resource
{
    protected static ?string $model = Cctv::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = 'tabler-device-cctv-filled';

    protected static string|UnitEnum|null $navigationGroup = 'Infrastructure';

    protected static ?string $navigationLabel = 'CCTV';

    protected static ?string $modelLabel = 'CCTV';

    protected static ?string $pluralModelLabel = 'CCTV';

    public static function form(Schema $schema): Schema
    {
        return CctvForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CctvInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CctvsTable::configure($table);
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
            'index' => ListCctvs::route('/'),
            'create' => CreateCctv::route('/create'),
            'view' => ViewCctv::route('/{record}'),
            'edit' => EditCctv::route('/{record}/edit'),
            'live-stream' => LiveStream::route('/{record}/live-stream'),
        ];
    }
}
