<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\CategoryType;
use App\Models\Category;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Pest\Support\Str;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                FileUpload::make('img')
                    ->disk('public')
                    ->preserveFilenames()
                    ->downloadable()
                    ->openable()
                    ->directory('tasks')
                    ->getUploadedFileNameForStorageUsing(function ($file) {
                        return Str::random(50) . '.' . $file->getClientOriginalExtension();
                    })
                    ->image(),
                ToggleButtons::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'on_hold' => 'On hold',
                        'in_progress' => 'In progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->colors([
                        'pending' => 'warning',
                        'on_hold' => 'info',
                        'in_progress' => 'gray',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    ])
                    ->icons([
                        'pending' => 'heroicon-o-clock',
                        'on_hold' => 'heroicon-o-pause-circle',
                        'in_progress' => 'heroicon-o-play',
                        'completed' => 'heroicon-o-check-circle',
                        'cancelled' => 'heroicon-o-x-circle',
                    ])
                    ->columns(3)
                    ->required(),
                ToggleButtons::make('priority')
                    ->options(['low' => 'Low', 'meduim' => 'Meduim', 'high' => 'High'])
                    ->default('meduim')
                    ->colors([
                        'low' => 'success',
                        'meduim' => 'warning',
                        'high' => 'danger'
                    ])
                    ->icons([
                        'low' => 'heroicon-o-arrow-trending-down',
                        'meduim' => 'heroicon-o-pause',
                        'high' => 'heroicon-o-arrow-trending-up',
                    ])
                    ->grouped()
                    ->required(),
                DatePicker::make('due_date'),
                Select::make('assigned_user_id')
                    ->relationship('assignedUser', 'name')
                    ->searchable()
                    ->preload()
                    ->default(null),
                Select::make('project_id')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('category_id')
                    ->relationship('category', 'name', fn($query) => $query->where('type', CategoryType::Task))
                    ->getOptionLabelUsing(fn ($value) => Category::find($value)?->name)
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('created_by')
                    ->relationship('creator', 'name')
                    ->searchable()
                    ->default(Auth::user()->id)
                    ->preload()
                    ->disabled()
                    ->dehydrated(true)
                    ->required(),
                Select::make('updated_by')
                    ->relationship('updater', 'name')
                    ->searchable()
                    ->default(Auth::user()->id)
                    ->preload()
                    ->disabled()
                    ->dehydrated(true)
                    ->required(),
            ]);
    }
}
