<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TaskInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                ImageEntry::make('img')
                    ->disk('public'),
                TextEntry::make('status'),
                TextEntry::make('priority'),
                TextEntry::make('due_date')
                    ->date(),
                TextEntry::make('assignedUser.name')
                    ->label('Assigned user id'),
                TextEntry::make('project.name')
                    ->label('Project id'),
                TextEntry::make('category.name')
                    ->label('Category id'),
                TextEntry::make('creator.name')
                    ->label('Created by'),
                TextEntry::make('updater.name')
                    ->label('Ubdated by'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
