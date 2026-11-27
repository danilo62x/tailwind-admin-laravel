<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TaskResource\Pages;
use App\Models\Task;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;

class TaskResource extends Resource
{
    protected static ?string $model = Task::class;
    protected static ?string $recordTitleAttribute = 'title';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Aplicações';
    protected static ?string $navigationLabel = 'Tarefas';
    protected static ?string $modelLabel = 'Tarefa';
    protected static ?string $pluralModelLabel = 'Tarefas';
    protected static ?int $navigationSort = 1;

    public static function getGloballySearchableAttributes(): array
    {
        return ['title'];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'Status'     => Task::STATUSES[$record->status] ?? $record->status,
            'Responsável' => $record->assignee?->name ?? '—',
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', '!=', 'done')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Tarefa')
                ->icon('heroicon-o-clipboard-document-check')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Título')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description')
                        ->label('Descrição')
                        ->rows(4)
                        ->columnSpanFull(),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options(Task::STATUSES)
                        ->default('todo')
                        ->native(false)
                        ->required(),
                    Forms\Components\Select::make('priority')
                        ->label('Prioridade')
                        ->options(Task::PRIORITIES)
                        ->default('medium')
                        ->native(false)
                        ->required(),
                    Forms\Components\DatePicker::make('due_date')
                        ->label('Prazo')
                        ->displayFormat('d/m/Y')
                        ->native(false),
                    Forms\Components\Select::make('assignee_id')
                        ->label('Responsável')
                        ->relationship('assignee', 'name')
                        ->searchable()
                        ->preload(),
                    Forms\Components\Select::make('customer_id')
                        ->label('Cliente')
                        ->relationship('customer', 'name')
                        ->searchable()
                        ->preload(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => Task::STATUS_COLORS[$state] ?? 'gray')
                    ->formatStateUsing(fn (string $state): string => Task::STATUSES[$state] ?? $state)
                    ->sortable(),
                Tables\Columns\TextColumn::make('priority')
                    ->label('Prioridade')
                    ->badge()
                    ->color(fn (string $state): string => Task::PRIORITY_COLORS[$state] ?? 'gray')
                    ->formatStateUsing(fn (string $state): string => Task::PRIORITIES[$state] ?? $state)
                    ->sortable(),
                Tables\Columns\TextColumn::make('assignee.name')
                    ->label('Responsável')
                    ->default('—')
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Prazo')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('—')
                    ->color(fn (?Task $record): string => $record?->isOverdue() ? 'danger' : 'gray'),
                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Cliente')
                    ->default('—')
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(Task::STATUSES)
                    ->multiple(),
                Tables\Filters\SelectFilter::make('priority')
                    ->label('Prioridade')
                    ->options(Task::PRIORITIES)
                    ->multiple(),
                Tables\Filters\SelectFilter::make('assignee')
                    ->label('Responsável')
                    ->relationship('assignee', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\TernaryFilter::make('overdue')
                    ->label('Atrasadas')
                    ->placeholder('Todas')
                    ->trueLabel('Só atrasadas')
                    ->falseLabel('Sem atraso')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereDate('due_date', '<', now())->where('status', '!=', 'done'),
                        false: fn (Builder $query): Builder => $query->where(fn (Builder $q) => $q->whereNull('due_date')->orWhereDate('due_date', '>=', now())->orWhere('status', 'done')),
                        blank: fn (Builder $query): Builder => $query,
                    ),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('done')
                    ->label('Concluir')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Task $record): bool => $record->status !== 'done')
                    ->action(function (Task $record): void {
                        $record->update(['status' => 'done']);
                        Notification::make()->title('Tarefa concluída')->success()->send();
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
                    Tables\Actions\BulkAction::make('setStatus')
                        ->label('Mudar status')
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->label('Novo status')
                                ->options(Task::STATUSES)
                                ->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['status' => $data['status']]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('due_date', 'asc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make()
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('title')->label('Título')->weight('bold')->columnSpanFull(),
                    Infolists\Components\TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->color(fn (string $state): string => Task::STATUS_COLORS[$state] ?? 'gray')
                        ->formatStateUsing(fn (string $state): string => Task::STATUSES[$state] ?? $state),
                    Infolists\Components\TextEntry::make('priority')
                        ->label('Prioridade')
                        ->badge()
                        ->color(fn (string $state): string => Task::PRIORITY_COLORS[$state] ?? 'gray')
                        ->formatStateUsing(fn (string $state): string => Task::PRIORITIES[$state] ?? $state),
                    Infolists\Components\TextEntry::make('due_date')->label('Prazo')->date('d/m/Y')->placeholder('—'),
                    Infolists\Components\TextEntry::make('assignee.name')->label('Responsável')->placeholder('—'),
                    Infolists\Components\TextEntry::make('customer.name')->label('Cliente')->placeholder('—'),
                    Infolists\Components\TextEntry::make('description')->label('Descrição')->placeholder('—')->columnSpanFull(),
                ]),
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
            'index'  => Pages\ListTasks::route('/'),
            'create' => Pages\CreateTask::route('/create'),
            'view'   => Pages\ViewTask::route('/{record}'),
            'edit'   => Pages\EditTask::route('/{record}/edit'),
        ];
    }
}
