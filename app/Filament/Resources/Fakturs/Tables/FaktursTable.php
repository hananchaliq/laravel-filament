<?php

namespace App\Filament\Resources\Fakturs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class FaktursTable
{
   public static function configure(Table $table): Table
   {
      return $table
         ->columns([
            TextColumn::make('kode_faktur')
               ->label('Kode Faktur'),
            TextColumn::make('tanggal_faktur')
               ->label('Tanggal Faktur'),
            TextColumn::make('kode_customer')
               ->label('Kode Customer'),
            TextColumn::make('customer.nama_customer')
               ->label('Customer'),
            TextColumn::make('ket_faktur')
               ->label('Keterangan Faktur'),
            TextColumn::make('total')
               ->label('Total'),
            TextColumn::make('nominal_charge')
               ->label('Nominal Charge'),
            TextColumn::make('charge')
               ->label('Charge'),
            TextColumn::make('total_final')
               ->label('Total Final'),
         ])
         ->filters([
            TrashedFilter::make(),
         ])
         ->recordActions([
            EditAction::make(),
            DeleteAction::make(),
         ])
         ->toolbarActions([
            BulkActionGroup::make([
               DeleteBulkAction::make(),
               ForceDeleteBulkAction::make(),
               RestoreBulkAction::make(),
            ]),
         ]);
   }
}
