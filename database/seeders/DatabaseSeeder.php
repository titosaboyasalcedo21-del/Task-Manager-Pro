<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario de prueba
        $user = User::factory()->create([
            'name'     => 'Juan Dev',
            'email'    => 'juan@test.com',
            'password' => bcrypt('password'),
        ]);

        // 4 proyectos con 8 tareas cada uno
        Project::factory(4)
            ->for($user)
            ->has(Task::factory(8))
            ->create();
    }
}
