<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // Idempotente: só popula se ainda não houver tarefas.
        if (Task::query()->exists()) {
            return;
        }

        // 20 títulos únicos disponíveis na factory — cria todos.
        Task::factory()->count(20)->create();
    }
}
