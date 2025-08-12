<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignUserRoleToExistingUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:assign-user-role';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Asignar rol User a todos los usuarios existentes que no tengan rol';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userRole = Role::where('name', 'User')->first();
        
        if (!$userRole) {
            $this->error("Rol User no encontrado. Ejecuta primero el seeder.");
            return 1;
        }
        
        $usersWithoutRole = User::whereDoesntHave('roles')->get();
        
        if ($usersWithoutRole->isEmpty()) {
            $this->info("Todos los usuarios ya tienen roles asignados.");
            return 0;
        }
        
        $count = 0;
        foreach ($usersWithoutRole as $user) {
            $user->assignRole($userRole);
            $count++;
            $this->line("Rol User asignado a: {$user->name} ({$user->email})");
        }
        
        $this->info("Se asignó el rol User a {$count} usuario(s).");
        
        return 0;
    }
}
