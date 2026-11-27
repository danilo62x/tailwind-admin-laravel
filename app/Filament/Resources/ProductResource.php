<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Average;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Loja';
    protected static ?string $navigationLabel = 'Produtos';
    protected static ?string $modelLabel = 'Produto';
    protected static ?string $pluralModelLabel = 'Produtos';
    protected static ?int $navigationSort = 2;

    protected const CATEGORIES = [
        'Eletrônicos' => 'Eletrônicos',
        'Vestuário'   => 'Vestuário',
        'Casa'        => 'Casa',
        'Esporte'     => 'Esporte',
        'Livros'      => 'Livros',
    ];

    protected const STATUSES = [
        'published' => 'Publicado',
        'draft'     => 'Rascunho',
    ];

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'sku', 'category'];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'SKU'       => $record->sku,
            'Categoria' => $record->category,
            'Preço'     => 'R$ ' . number_format((float) $record->price, 2, ',', '.'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Informações do produto')
                            ->description('Nome, identificação e descrição exibidos na loja.')
                            ->icon('heroicon-o-cube')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nome')
                                    ->required()
                                    ->maxLength(150)
                                    ->columnSpanFull(),
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('sku')
                                        ->label('SKU')
                                        ->required()
                                        ->unique(ignoreRecord: true)
                                        ->maxLength(50),
                                    Forms\Components\Select::make('category')
                                        ->label('Categoria')
                                        ->options(self::CATEGORIES)
                                        ->searchable()
                                        ->native(false)
                                        ->required(),
                                ]),
                                Forms\Components\RichEditor::make('description')
                                    ->label('Descrição')
                                    ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link', 'h2', 'h3', 'blockquote'])
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Section::make('Imagem')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('Imagem do produto')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('products')
                                    ->maxSize(2048)
                                    ->helperText('PNG ou JPG até 2 MB.'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Preço & estoque')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                Forms\Components\TextInput::make('price')
                                    ->label('Preço de venda')
                                    ->numeric()
                                    ->prefix('R$')
                                    ->required()
                                    ->minValue(0),
                                Forms\Components\TextInput::make('cost')
                                    ->label('Custo')
                                    ->numeric()
                                    ->prefix('R$')
                                    ->minValue(0)
                                    ->helperText('Usado para calcular a margem.'),
                                Forms\Components\TextInput::make('stock')
                                    ->label('Estoque')
                                    ->numeric()
                                    ->default(0)
                                    ->required()
                                    ->minValue(0)
                                    ->suffix('un.'),
                            ]),
                        Forms\Components\Section::make('Publicação')
                            ->icon('heroicon-o-megaphone')
                            ->schema([
                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options(self::STATUSES)
                                    ->default('published')
                                    ->native(false)
                                    ->required(),
                                Forms\Components\Toggle::make('is_featured')
                                    ->label('Produto em destaque')
                                    ->helperText('Aparece na vitrine inicial.'),
                                Forms\Components\DateTimePicker::make('published_at')
                                    ->label('Publicado em')
                                    ->displayFormat('d/m/Y H:i'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('')
                    ->square()
                    ->size(48)
                    ->defaultImageUrl(fn (Product $record): string => 'https://ui-avatars.com/api/?background=eef2ff&color=465fff&name=' . urlencode($record->name)),
                Tables\Columns\TextColumn::make('name')
                    ->label('Produto')
                    ->description(fn (Product $record): string => 'SKU: ' . $record->sku)
                    ->searchable(['name', 'sku'])
                    ->sortable()
                    ->weight('medium'),
                Tables\Columns\TextColumn::make('category')
                    ->label('Categoria')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Preço')
                    ->money('BRL')
                    ->sortable()
                    ->summarize(Average::make()->label('Média')->money('BRL')),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Estoque')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state < 10  => 'warning',
                        default      => 'success',
                    })
                    ->sortable()
                    ->summarize(Sum::make()->label('Total')),
                Tables\Columns\ToggleColumn::make('is_featured')
                    ->label('Destaque'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray')
                    ->formatStateUsing(fn (string $state): string => self::STATUSES[$state] ?? $state),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(self::STATUSES),
                Tables\Filters\SelectFilter::make('category')
                    ->label('Categoria')
                    ->options(self::CATEGORIES)
                    ->multiple(),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Destaque'),
                Tables\Filters\Filter::make('low_stock')
                    ->label('Estoque baixo (< 10)')
                    ->query(fn (Builder $query): Builder => $query->where('stock', '<', 10))
                    ->toggle(),
                Tables\Filters\Filter::make('price')
                    ->form([
                        Forms\Components\TextInput::make('price_from')->label('Preço de')->numeric()->prefix('R$'),
                        Forms\Components\TextInput::make('price_to')->label('Preço até')->numeric()->prefix('R$'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['price_from'], fn (Builder $q, $v): Builder => $q->where('price', '>=', $v))
                            ->when($data['price_to'], fn (Builder $q, $v): Builder => $q->where('price', '<=', $v));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['price_from'] ?? null) {
                            $indicators[] = 'A partir de R$ ' . $data['price_from'];
                        }
                        if ($data['price_to'] ?? null) {
                            $indicators[] = 'Até R$ ' . $data['price_to'];
                        }
                        return $indicators;
                    }),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\ReplicateAction::make()
                        ->excludeAttributes(['sku'])
                        ->beforeReplicaSaved(function (Product $replica): void {
                            $replica->sku = $replica->sku . '-COPIA-' . random_int(100, 999);
                            $replica->name = $replica->name . ' (cópia)';
                        }),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                    Tables\Actions\ForceDeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    \App\Filament\Support\ExportCsvBulkAction::make([
                        'name' => 'Produto', 'sku' => 'SKU', 'category' => 'Categoria',
                        'price' => 'Preço', 'cost' => 'Custo', 'stock' => 'Estoque', 'status' => 'Status',
                    ]),
                    Tables\Actions\BulkAction::make('publish')
                        ->label('Publicar')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['status' => 'published', 'published_at' => now()]))
                        ->deselectRecordsAfterCompletion()
                        ->after(fn () => Notification::make()->title('Produtos publicados')->success()->send()),
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label('Despublicar')
                        ->icon('heroicon-o-eye-slash')
                        ->color('gray')
                        ->action(fn ($records) => $records->each->update(['status' => 'draft']))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Split::make([
                    Infolists\Components\Section::make()
                        ->schema([
                            Infolists\Components\TextEntry::make('name')->label('Produto')->size('lg')->weight('bold'),
                            Infolists\Components\TextEntry::make('description')->label('Descrição')->html()->placeholder('—'),
                        ]),
                    Infolists\Components\ImageEntry::make('image')
                        ->label('')
                        ->height(180)
                        ->defaultImageUrl(fn (Product $record): string => 'https://ui-avatars.com/api/?background=eef2ff&color=465fff&size=200&name=' . urlencode($record->name))
                        ->grow(false),
                ])->from('md'),
                Infolists\Components\Section::make('Detalhes')
                    ->schema([
                        Infolists\Components\TextEntry::make('sku')->label('SKU')->copyable(),
                        Infolists\Components\TextEntry::make('category')->label('Categoria')->badge()->color('gray'),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray')
                            ->formatStateUsing(fn (string $state): string => self::STATUSES[$state] ?? $state),
                        Infolists\Components\IconEntry::make('is_featured')->label('Em destaque')->boolean(),
                        Infolists\Components\TextEntry::make('price')->label('Preço')->money('BRL')->weight('bold')->color('success'),
                        Infolists\Components\TextEntry::make('cost')->label('Custo')->money('BRL')->placeholder('—'),
                        Infolists\Components\TextEntry::make('stock')->label('Estoque')->suffix(' un.'),
                    ])
                    ->columns(4),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'view'   => Pages\ViewProduct::route('/{record}'),
            'edit'   => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
