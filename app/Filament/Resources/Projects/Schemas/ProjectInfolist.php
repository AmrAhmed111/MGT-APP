<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('start_date')
                    ->dateTime(),
                TextEntry::make('end_date')
                    ->dateTime(),
                ImageEntry::make('img')
                    ->disk('public'),
                TextEntry::make('status'),
                TextEntry::make('creator.name')
                    ->label('Created by'),
                TextEntry::make('updater.name')
                    ->label('Updated by'),
                TextEntry::make('client.name')
                    ->label('Client id'),
                TextEntry::make('category.name')
                    ->label('Category id'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
