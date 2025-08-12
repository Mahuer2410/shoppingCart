<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckUserRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:check-role {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verificar el rol de un usuario por email';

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
        
        $this->info("Usuario: {$user->name} ({$email})");
        $this->info("Fecha de registro: {$user->created_at}");
        
        if ($user->roles->isEmpty()) {
            $this->warn("Este usuario NO tiene roles asignados.");
        } else {
            $this->info("Roles asignados:");
            foreach ($user->roles as $role) {
                $this->line("  - {$role->name}");
            }
        }
        
        if ($user->permissions->isNotEmpty()) {
            $this->info("Permisos directos:");
            foreach ($user->permissions as $permission) {
                $this->line("  - {$permission->name}");
            }
        }
        
        return 0;
    }
}
