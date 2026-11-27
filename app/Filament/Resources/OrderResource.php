<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $recordTitleAttribute = 'number';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Loja';
    protected static ?string $navigationLabel = 'Pedidos';
    protected static ?string $modelLabel = 'Pedido';
    protected static ?string $pluralModelLabel = 'Pedidos';
    protected static ?int $navigationSort = 3;

    protected const STATUSES = [
        'pending'   => 'Pendente',
        'paid'      => 'Pago',
        'shipped'   => 'Enviado',
        'cancelled' => 'Cancelado',
    ];

    protected const STATUS_COLORS = [
        'pending'   => 'warning',
        'paid'      => 'success',
        'shipped'   => 'info',
        'cancelled' => 'danger',
    ];

    protected const PAYMENT_METHODS = [
        'credit_card' => 'Cartão de crédito',
        'pix'         => 'Pix',
        'boleto'      => 'Boleto',
        'paypal'      => 'PayPal',
    ];

    public static function getGloballySearchableAttributes(): array
    {
        return ['number'];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'Cliente' => $record->customer?->name ?? '—',
            'Total'   => 'R$ ' . number_format((float) $record->total, 2, ',', '.'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Dados do pedido')
                    ->icon('heroicon-o-shopping-cart')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('number')
                            ->label('Número')
                            ->required()
                            ->default(fn (): string => 'ORD-' . strtoupper(Str::random(8)))
                            ->unique(ignoreRecord: true)
                            ->maxLength(50),
                        Forms\Components\Select::make('customer_id')
                            ->label('Cliente')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')->label('Nome')->required(),
                                Forms\Components\TextInput::make('email')->label('Email')->email()->required()->unique('customers', 'email'),
                            ]),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options(self::STATUSES)
                            ->default('pending')
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('payment_method')
                            ->label('Pagamento')
                            ->options(self::PAYMENT_METHODS)
                            ->native(false),
                        Forms\Components\DateTimePicker::make('placed_at')
                            ->label('Realizado em')
                            ->default(now())
                            ->displayFormat('d/m/Y H:i')
                            ->required(),
                    ]),

                Forms\Components\Section::make('Itens do pedido')
                    ->icon('heroicon-o-list-bullet')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->label('')
                            ->schema([
                                Forms\Components\Select::make('product_id')
                                    ->label('Produto')
                                    ->relationship('product', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function ($state, Set $set): void {
                                        $product = Product::find($state);
                                        if ($product) {
                                            $set('description', $product->name);
                                            $set('unit_price', $product->price);
                                        }
                                    })
                                    ->columnSpan(4),
                                Forms\Components\TextInput::make('description')
                                    ->label('Descrição')
                                    ->required()
                                    ->columnSpan(4),
                                Forms\Components\TextInput::make('quantity')
                                    ->label('Qtd')
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('unit_price')
                                    ->label('Preço un.')
                                    ->numeric()
                                    ->prefix('R$')
                                    ->default(0)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->columnSpan(2),
                            ])
                            ->columns(12)
                            ->live()
                            ->defaultItems(1)
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['description'] ?? 'Novo item')
                            ->addActionLabel('Adicionar item'),

                        Forms\Components\Grid::make(2)->schema([
                            Forms\Components\TextInput::make('shipping')
                                ->label('Frete')
                                ->numeric()
                                ->prefix('R$')
                                ->default(0)
                                ->live(onBlur: true),
                            Forms\Components\Placeholder::make('resumo')
                                ->label('Resumo')
                                ->content(function (Get $get): string {
                                    $subtotal = collect($get('items') ?? [])
                                        ->sum(fn ($i): float => (float) ($i['quantity'] ?? 0) * (float) ($i['unit_price'] ?? 0));
                                    $shipping = (float) ($get('shipping') ?? 0);
                                    $fmt = fn (float $v): string => 'R$ ' . number_format($v, 2, ',', '.');

                                    return "Subtotal: {$fmt($subtotal)}  •  Frete: {$fmt($shipping)}  •  Total: {$fmt($subtotal + $shipping)}";
                                }),
                        ]),
                    ]),

                Forms\Components\Section::make('Entrega & observações')
                    ->icon('heroicon-o-truck')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('shipping_address')->label('Endereço de entrega')->rows(3),
                        Forms\Components\Textarea::make('notes')->label('Observações')->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number')
                    ->label('Número')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->copyable(),
                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable()
                    ->default('—'),
                Tables\Columns\TextColumn::make('items_count')
                    ->label('Itens')
                    ->counts('items')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->money('BRL')
                    ->sortable()
                    ->summarize(Sum::make()->label('Total')->money('BRL')),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => self::STATUS_COLORS[$state] ?? 'gray')
                    ->formatStateUsing(fn (string $state): string => self::STATUSES[$state] ?? $state),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Pagamento')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (?string $state): string => self::PAYMENT_METHODS[$state] ?? '—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('placed_at')
                    ->label('Realizado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(self::STATUSES)
                    ->multiple(),
                Tables\Filters\SelectFilter::make('customer')
                    ->label('Cliente')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Pagamento')
                    ->options(self::PAYMENT_METHODS),
                Tables\Filters\Filter::make('placed_at')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('De'),
                        Forms\Components\DatePicker::make('until')->label('Até'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn (Builder $q, $v): Builder => $q->whereDate('placed_at', '>=', $v))
                            ->when($data['until'], fn (Builder $q, $v): Builder => $q->whereDate('placed_at', '<=', $v));
                    }),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('markPaid')
                    ->label('Marcar pago')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record): bool => $record->status === 'pending')
                    ->action(function (Order $record): void {
                        $record->update(['status' => 'paid']);
                        Notification::make()->title('Pedido marcado como pago')->success()->send();
                    }),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                    Tables\Actions\ForceDeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    \App\Filament\Support\ExportCsvBulkAction::make([
                        'number' => 'Número', 'customer.name' => 'Cliente', 'status' => 'Status',
                        'payment_method' => 'Pagamento', 'total' => 'Total', 'placed_at' => 'Realizado em',
                    ]),
                    Tables\Actions\BulkAction::make('markPaid')
                        ->label('Marcar como pago')
                        ->icon('heroicon-o-banknotes')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['status' => 'paid']))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('markShipped')
                        ->label('Marcar como enviado')
                        ->icon('heroicon-o-truck')
                        ->color('info')
                        ->action(fn ($records) => $records->each->update(['status' => 'shipped']))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('placed_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Split::make([
                    Infolists\Components\Section::make('Pedido')
                        ->schema([
                            Infolists\Components\TextEntry::make('number')->label('Número')->weight('bold')->copyable(),
                            Infolists\Components\TextEntry::make('customer.name')->label('Cliente')->placeholder('—'),
                            Infolists\Components\TextEntry::make('status')
                                ->label('Status')
                                ->badge()
                                ->color(fn (string $state): string => self::STATUS_COLORS[$state] ?? 'gray')
                                ->formatStateUsing(fn (string $state): string => self::STATUSES[$state] ?? $state),
                            Infolists\Components\TextEntry::make('payment_method')
                                ->label('Pagamento')
                                ->formatStateUsing(fn (?string $state): string => self::PAYMENT_METHODS[$state] ?? '—'),
                            Infolists\Components\TextEntry::make('placed_at')->label('Realizado em')->dateTime('d/m/Y H:i'),
                        ])
                        ->columns(2),
                    Infolists\Components\Section::make('Totais')
                        ->schema([
                            Infolists\Components\TextEntry::make('subtotal')->label('Subtotal')->money('BRL'),
                            Infolists\Components\TextEntry::make('shipping')->label('Frete')->money('BRL'),
                            Infolists\Components\TextEntry::make('total')->label('Total')->money('BRL')->size('lg')->weight('bold')->color('success'),
                        ])
                        ->grow(false),
                ])->from('md'),
                Infolists\Components\Section::make('Itens')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('description')->label('Item')->columnSpan(2),
                                Infolists\Components\TextEntry::make('quantity')->label('Qtd'),
                                Infolists\Components\TextEntry::make('unit_price')->label('Preço un.')->money('BRL'),
                                Infolists\Components\TextEntry::make('total')->label('Total')->money('BRL'),
                            ])
                            ->columns(5),
                    ]),
                Infolists\Components\Section::make('Entrega & observações')
                    ->collapsed()
                    ->schema([
                        Infolists\Components\TextEntry::make('shipping_address')->label('Endereço de entrega')->placeholder('—'),
                        Infolists\Components\TextEntry::make('notes')->label('Observações')->placeholder('—'),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ItemsRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view'   => Pages\ViewOrder::route('/{record}'),
            'edit'   => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
