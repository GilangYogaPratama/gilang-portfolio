<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('category')
                    ->options(['Hard Skill' => 'Hard skill', 'Soft Skill' => 'Soft skill'])
                    ->required(),
                TextInput::make('icon'),
                TextInput::make('percentage')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
