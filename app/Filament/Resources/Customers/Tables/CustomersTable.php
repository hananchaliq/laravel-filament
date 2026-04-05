<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomersTable
{
   public static function configure(Table $table): Table
   {
      return $table
         ->columns([
            TextColumn::make('nama_customer')
               ->searchable()
               ->sortable()
               ->label('Nama'),
            TextColumn::make('kode_customer')
               ->copyable()
               ->copyMessage('Berhasil Menyalin')
               ->label('Kode'),
            TextColumn::make('alamat_customer')
               ->label('Alamat'),
            TextColumn::make('telepon_customer')
               ->label('Telepon'),


         ])
         ->filters([
            //
         ])
         ->recordActions([
            EditAction::make(),
            DeleteAction::make(),
         ])
         ->toolbarActions([
            BulkActionGroup::make([
            ]),
         ]);
   }
}
