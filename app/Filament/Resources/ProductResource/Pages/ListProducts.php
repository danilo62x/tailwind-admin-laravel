<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Todos')
                ->badge(Product::count()),
            'published' => Tab::make('Publicados')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'published'))
                ->badge(Product::where('status', 'published')->count())
                ->badgeColor('success'),
            'draft' => Tab::make('Rascunhos')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'draft'))
                ->badge(Product::where('status', 'draft')->count()),
            'featured' => Tab::make('Em destaque')
                ->icon('heroicon-m-star')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_featured', true))
                ->badge(Product::where('is_featured', true)->count())
                ->badgeColor('warning'),
            'out_of_stock' => Tab::make('Sem estoque')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stock', 0))
                ->badge(Product::where('stock', 0)->count())
                ->badgeColor('danger'),
        ];
    }
}
