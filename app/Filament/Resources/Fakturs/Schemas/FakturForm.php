<?php

namespace App\Filament\Resources\Fakturs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;

class FakturForm
{
   public static function configure(Schema $schema): Schema
   {
      return $schema
         ->components([
            TextInput::make('kode_faktur')
               ->label('Kode Faktur'),
            DatePicker::make('tanggal_faktur')
               ->label('Tanggal Faktur'),
            TextInput::make('kode_customer')
               ->label('Kode Customer'),
            Select::make('customer_id')
               ->relationship('customer', 'nama_customer')
               ->label('Customer'),
            Repeater::make('detail')
               ->relationship()
               ->schema([
                  Select::make('barang_id')
                     ->relationship('barang', 'nama_barang')
                     ->label('Barang'),
                  TextInput::make('diskon')
                     ->label('Diskon')
                     ->numeric(),
                  TextInput::make('nama_barang')
                     ->label('Nama Barang'),
                  TextInput::make('harga')
                     ->label('Harga')
                     ->numeric(),
                  TextInput::make('subtotal')
                     ->label('Subtotal')
                     ->numeric(),
                  TextInput::make('qty')
                     ->label('Qty')
                     ->numeric(),
                  TextInput::make('hasil_qty')
                     ->label('Hasil Qty')
                     ->numeric(),
               ]),
            TextInput::make('ket_faktur')
               ->label('Keterangan Faktur'),
            TextInput::make('total')
               ->label('Total'),
            TextInput::make('nominal_charge')
               ->label('Nominal Charge'),
            TextInput::make('charge')
               ->label('Charge'),
            TextInput::make('total_final')
               ->label('Total Final'),
         ]);
   }
}
