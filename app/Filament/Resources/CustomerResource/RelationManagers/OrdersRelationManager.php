<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';
    protected static ?string $title = 'Pedidos';
    protected static ?string $recordTitleAttribute = 'number';
    protected static ?string $icon = 'heroicon-o-shopping-cart';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('number')
                ->label('Número')
                ->required()
                ->default(fn (): string => 'ORD-' . strtoupper(Str::random(8)))
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending'   => 'Pendente',
                    'paid'      => 'Pago',
                    'shipped'   => 'Enviado',
                    'cancelled' => 'Cancelado',
                ])
                ->default('pending')
                ->native(false)
                ->required(),
            Forms\Components\TextInput::make('total')
                ->label('Total')
                ->numeric()
                ->prefix('R$')
                ->default(0)
                ->required(),
            Forms\Components\DateTimePicker::make('placed_at')
                ->label('Realizado em')
                ->default(now())
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('number')
            ->columns([
                Tables\Columns\TextColumn::make('number')->label('Número')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('items_count')->label('Itens')->counts('items')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('total')->label('Total')->money('BRL')->sortable(),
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
                Tables\Columns\TextColumn::make('placed_at')->label('Realizado em')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('placed_at', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Nenhum pedido')
            ->emptyStateDescription('Este cliente ainda não realizou pedidos.');
    }
}
