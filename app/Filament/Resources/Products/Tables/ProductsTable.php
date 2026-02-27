<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('sku'),
                TextColumn::make('slug'),
                TextColumn::make('stock'),
                TextColumn::make('price'),
            ])
            ->filters([
                SelectFilter::make('stock')->options([
                    'in_stock' => 'In Stock',
                    'out_of_stock' => 'Out of Stock'
                ])->query(function ($query, array $data) {
                    return match ($data['value']) {
                        'in_stock' => $query->where('stock', '>', 0),
                        'out_of_stock' => $query->where('stock', '=', 0),
                        default => $query
                    };
                }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
