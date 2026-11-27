<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    /** Colunas do Kanban / status possíveis (ordem importa para o board). */
    public const STATUSES = [
        'todo'        => 'A fazer',
        'in_progress' => 'Em andamento',
        'review'      => 'Revisão',
        'done'        => 'Concluído',
    ];

    public const STATUS_COLORS = [
        'todo'        => 'gray',
        'in_progress' => 'info',
        'review'      => 'warning',
        'done'        => 'success',
    ];

    public const PRIORITIES = [
        'low'    => 'Baixa',
        'medium' => 'Média',
        'high'   => 'Alta',
        'urgent' => 'Urgente',
    ];

    public const PRIORITY_COLORS = [
        'low'    => 'gray',
        'medium' => 'info',
        'high'   => 'warning',
        'urgent' => 'danger',
    ];

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'assignee_id',
        'customer_id',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** Tarefa vencida (com prazo no passado e ainda não concluída). */
    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->status !== 'done'
            && $this->due_date->isPast();
    }
}
