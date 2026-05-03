<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Admin ─────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@sklidn.sch.id'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'major'    => null,
                'class'    => null,
            ]
        );

        // ─── Guru ──────────────────────────────────
        User::updateOrCreate(
            ['email' => 'guru.rpl@sklidn.sch.id'],
            [
                'name'     => 'Bu Sari (Guru RPL)',
                'password' => Hash::make('password'),
                'role'     => 'guru',
                'major'    => null,
                'class'    => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru.english@sklidn.sch.id'],
            [
                'name'     => 'Pak Hendra (Guru English)',
                'password' => Hash::make('password'),
                'role'     => 'guru',
                'major'    => null,
                'class'    => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru.diniyah@sklidn.sch.id'],
            [
                'name'     => 'Ustadz Amin (Guru Diniyah)',
                'password' => Hash::make('password'),
                'role'     => 'guru',
                'major'    => null,
                'class'    => null,
            ]
        );

        // ─── Demo Siswa ─────────────────────────────
        User::updateOrCreate(
            ['email' => 'siswa.rpl@sklidn.sch.id'],
            [
                'name'     => 'Budi Cahyono',
                'password' => Hash::make('password'),
                'role'     => 'siswa',
                'major'    => 'RPL',
                'class'    => 'XII RPL 1',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa.tkj@sklidn.sch.id'],
            [
                'name'     => 'Dina Fitriani',
                'password' => Hash::make('password'),
                'role'     => 'siswa',
                'major'    => 'TKJ',
                'class'    => 'XII TKJ 2',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa.dkv@sklidn.sch.id'],
            [
                'name'     => 'Reza Pratama',
                'password' => Hash::make('password'),
                'role'     => 'siswa',
                'major'    => 'DKV',
                'class'    => 'XII DKV 1',
            ]
        );

        $this->command->info('✅ Users seeded successfully!');
        $this->command->line('');
        $this->command->line('  Admin   : admin@sklidn.sch.id      / password');
        $this->command->line('  Guru    : guru.rpl@sklidn.sch.id   / password');
        $this->command->line('  Siswa   : siswa.rpl@sklidn.sch.id  / password');
    }
}
