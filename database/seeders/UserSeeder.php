<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //Add user:
        $user = new User();
    
        $user->name = "AppConsumer";
        $user->email = "app_consumer_001@gmail.com";
        $user->password = bcrypt("Aa123456");
        $user->save();
    }
}
