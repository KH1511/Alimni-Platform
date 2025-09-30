<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'Mahmoudi',
            'prenom'=>'Abdelhak',
            'email'=>'abdelhak.mahmoudi@ens.um5.ac.ma',
            'isAdmin'=>true,
            'password'=>Hash::make('abdelhak.mahmoudi.chef.filiere.informatique')

        ]);
        
    }
}
