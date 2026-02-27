<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\SpatieTagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)
            ->components([
                Section::make()->maxWidth('full')->components([
                    SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->disk('public'),
                    SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->multiple()->disk('public'),
                    TextInput::make('name')
                        ->label('Product Name')
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set) {
                            $set('slug', \Illuminate\Support\Str::slug($state));
                        }),
                    TextInput::make('sku')->unique()->label("SKU"),
                    TextInput::make('slug')->unique()->readOnly(),
                    SpatieTagsInput::make('tags')->type('collection')->label('collection'),
                    TextInput::make('stock')->numeric()->default(0),
                    TextInput::make('price')->numeric()->prefix('Rp.'),
                    TextInput::make('weight')->numeric()->suffix('gram'),
                    MarkdownEditor::make('description')
                ])
            ]);
    }
}
