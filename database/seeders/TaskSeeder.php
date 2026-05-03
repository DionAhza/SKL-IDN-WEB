<?php
namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('role','guru')->first();
        if (!$guru) return;

        $tasks = [
            'RPL'     => ['E-Library','Payroll App','Sistem Kasir','Final Project'],
            'TKJ'     => ['Server Configuration','Network Design','Mikrotik Setup','Final Project'],
            'DKV'     => ['Logo Design','Poster','Ilustrasi Digital','Final Project'],
            'English' => ['Speaking Project','Presentation','Interview Simulation','Debate'],
            'Diniyah' => ['Tilawah','Hafalan Surah','Ceramah','Kaligrafi'],
        ];

        foreach ($tasks as $subject => $names) {
            foreach ($names as $name) {
                Task::updateOrCreate(
                    ['subject' => $subject, 'task_name' => $name],
                    ['created_by' => $guru->id, 'is_active' => true]
                );
            }
        }

        $this->command->info('✅ Tasks seeded: ' . Task::count() . ' tasks');
    }
}
