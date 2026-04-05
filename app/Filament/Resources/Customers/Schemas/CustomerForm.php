<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_customer')
                ->label('Nama Customer')
                ->placeholder('Misalkan Hanan Chaliq')
                ->required(),
                TextInput::make('kode_customer')
                ->label('Kode Customer')
                ->placeholder('Misalkan C001')
                ->required(),
                TextInput::make('alamat_customer')
                ->label('Alamat Customer')
                ->placeholder('Misalkan Jl. Merdeka No. 123')
                ->required(),
                TextInput::make('telepon_customer')
                ->numeric()
                ->label('Telepon Customer')
                ->placeholder('Misalkan 08123456789')
                ->required(),
            ]);
    }
}
