<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeSuperAdmin extends Command
{
    protected $signature = 'user:make-super-admin {email}';
    protected $description = 'Przypisz rolę super_admin do użytkownika';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error('Nie znaleziono użytkownika z podanym emailem.');
            return self::FAILURE;
        }

        $user->assignRole('super_admin');

        $this->info("Użytkownik {$user->email} jest teraz super adminem.");
        return self::SUCCESS;
    }
}
