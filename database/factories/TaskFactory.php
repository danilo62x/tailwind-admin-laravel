<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $titles = [
            'Revisar layout do dashboard',
            'Corrigir bug no checkout',
            'Publicar release da semana',
            'Atualizar documentação da API',
            'Preparar campanha de e-mail',
            'Refatorar componente de tabela',
            'Configurar pipeline de deploy',
            'Escrever testes de integração',
            'Redesenhar tela de login',
            'Otimizar consultas do relatório',
            'Migrar ícones para SVG',
            'Revisar acessibilidade (a11y)',
            'Ajustar responsividade mobile',
            'Integrar gateway de pagamento',
            'Criar seed de dados demo',
            'Documentar o design system',
            'Auditar dependências',
            'Configurar cache de assets',
            'Traduzir strings (i18n)',
            'Planejar sprint seguinte',
        ];

        return [
            'title'       => $this->faker->unique()->randomElement($titles),
            'description' => $this->faker->boolean(70) ? $this->faker->sentence(12) : null,
            'status'      => $this->faker->randomElement(array_keys(Task::STATUSES)),
            'priority'    => $this->faker->randomElement(array_keys(Task::PRIORITIES)),
            'due_date'    => $this->faker->boolean(80)
                ? $this->faker->dateTimeBetween('-10 days', '+21 days')->format('Y-m-d')
                : null,
            'assignee_id' => User::query()->inRandomOrder()->value('id'),
            'customer_id' => Customer::query()->inRandomOrder()->value('id'),
            'position'    => $this->faker->numberBetween(0, 100),
        ];
    }
}
