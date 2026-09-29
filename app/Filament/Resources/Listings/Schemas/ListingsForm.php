<?php

namespace App\Filament\Resources\Listings\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;

class ListingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                    ->directory('uploads'),
                TextInput::make('name')
                    ->label('Name'),
                TextInput::make('description')
                    ->label('Description'),
                TextInput::make('category')
                    ->label('Category'),
                TextInput::make('location')
                    ->label('Location'),
                DateTimePicker::make('start_date')
                    ->label('Start Date'),
                DateTimePicker::make('end_date')
                    ->label('End Date'),
                TextInput::make('reserve_price')
                    ->label('Reserve Price'),
                TextInput::make('viewing_days')
                    ->label('Viewing Days'),
                TextInput::make('status')
                    ->label('Status'),
                TextInput::make('property_document')
                    ->label('Property Document'),
                DateTimePicker::make('created_at')
                    ->label('Created At'),
                DateTimePicker::make('updated_at')
                    ->label('Updated At')
            ]);
    }
}
