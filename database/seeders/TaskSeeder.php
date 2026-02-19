<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use Carbon\Carbon;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::truncate();

        $tasks = [
            [
                'title' => 'Закончить тестовое задание',
                'description' => 'Доделать API для управления задачами и загрузить на GitHub',
                'status' => 'in_progress',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'title' => 'Изучить Docker',
                'description' => 'Разобраться с docker-compose, контейнерами и сетями',
                'status' => 'completed',
                'created_at' => Carbon::now()->subWeeks(1),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'title' => 'Купить продукты',
                'description' => 'Молоко, хлеб, яйца, сыр, овощи',
                'status' => 'pending',
                'created_at' => Carbon::now()->subHours(5),
                'updated_at' => Carbon::now()->subHours(5),
            ],
            [
                'title' => 'Сходить в спортзал',
                'description' => 'Тренировка спины и бицепса',
                'status' => 'pending',
                'created_at' => Carbon::now()->subDay(),
                'updated_at' => Carbon::now()->subDay(),
            ],
            [
                'title' => 'Почитать книгу',
                'description' => 'Clean Architecture - Роберт Мартин',
                'status' => 'in_progress',
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDay(),
            ],
            [
                'title' => 'Заплатить за интернет',
                'description' => 'Оплатить до конца месяца',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(4),
            ],
            [
                'title' => 'Позвонить родителям',
                'description' => 'Узнать как дела',
                'status' => 'pending',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'title' => 'Сделать уборку',
                'description' => 'Пропылесосить, помыть полы, вытереть пыль',
                'status' => 'pending',
                'created_at' => Carbon::now()->subHours(10),
                'updated_at' => Carbon::now()->subHours(10),
            ],
            [
                'title' => 'Написать документацию API',
                'description' => 'Описать все эндпоинты в README.md',
                'status' => 'in_progress',
                'created_at' => Carbon::now()->subHours(3),
                'updated_at' => Carbon::now()->subHours(2),
            ],
            [
                'title' => 'Выучить Laravel',
                'description' => 'Пройти туториалы по Eloquent, миграциям и роутингу',
                'status' => 'in_progress',
                'created_at' => Carbon::now()->subWeeks(2),
                'updated_at' => Carbon::now()->subDays(1),
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }

        $this->command->info('10 тестовых задач успешно созданы!');
    }
}