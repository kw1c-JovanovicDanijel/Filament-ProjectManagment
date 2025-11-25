<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(),
                TextInput::make('description')
                    ->required(),
                TextInput::make('user_id')
                    ->default(auth()->id())
                    ->hiddenLabel()
                    ->extraAttributes(['style' => 'display:none']),
            ]);
    }
}
