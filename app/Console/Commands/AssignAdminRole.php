<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignAdminRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:make-admin {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Asignar rol Admin a un usuario por email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("Usuario con email {$email} no encontrado.");
            return 1;
        }
        
        $adminRole = Role::where('name', 'Admin')->first();
        
        if (!$adminRole) {
            $this->error("Rol Admin no encontrado. Ejecuta primero el seeder.");
            return 1;
        }
        
        // Remover roles existentes y asignar Admin
        $user->syncRoles(['Admin']);
        
        $this->info("Usuario {$user->name} ({$email}) ahora tiene rol Admin.");
        
        return 0;
    }
}
