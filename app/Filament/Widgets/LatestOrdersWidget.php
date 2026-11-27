<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Pedidos recentes';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()->latest('placed_at')->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('number')->label('Número'),
                Tables\Columns\TextColumn::make('customer.name')->label('Cliente'),
                Tables\Columns\TextColumn::make('total')->label('Total')->money('BRL'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'   => 'warning',
                        'paid'      => 'success',
                        'shipped'   => 'info',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending'   => 'Pendente',
                        'paid'      => 'Pago',
                        'shipped'   => 'Enviado',
                        'cancelled' => 'Cancelado',
                        default     => $state,
                    }),
                Tables\Columns\TextColumn::make('placed_at')->label('Realizado em')->dateTime('d/m/Y H:i'),
            ])
            ->paginated(false);
    }
}
