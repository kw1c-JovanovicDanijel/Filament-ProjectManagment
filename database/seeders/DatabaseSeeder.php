<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Note;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Specifieke test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        // Extra users
        User::factory(20)->create();

            // Alle users ophalen
            $users = User::all();

            foreach ($users as $user) {
                $projects = Project::factory(5)->create([
                    'user_id' => $user->id,
                ]);

                foreach ($projects as $project) {
                    Note::factory()->create([
                        'project_id' => $project->id,
                    ]);

                    Appointment::factory()->create([
                        'project_id' => $project->id,
                    ]);

                    Task::factory(5)->create([
                        'project_id' => $project->id,
                    ]);
                }
            }
        }
}
