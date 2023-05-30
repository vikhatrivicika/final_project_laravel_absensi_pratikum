<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Location;
use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::insert([
            'number_id_tmu' => '1',
            'name_tmu' => 'admin',
            'email_tmu' => 'admin@admin.com',
            'role_tmu' => 'admin',
            'password_tmu' => bcrypt('admin')
        ]);

        Location::create([
            'first_longitude_tmlo'=>'107.30029',
            'first_latitude_tmlo'=>'-6.3236',
            'second_longitude_tmlo'=>'107.30047',
            'second_latitude_tmlo'=>'-6.32496',
            'status_deactive_tmlo'=>1,
            'created_by_tmlo' =>1
        ]);

        Location::create([
            'first_longitude_tmlo'=>'107.30047',
            'first_latitude_tmlo'=>'-6.32496',
            'second_longitude_tmlo'=>'107.30166',
            'second_latitude_tmlo'=>'-6.32426',
            'status_deactive_tmlo'=>1,
            'created_by_tmlo' =>1
        ]);

        Location::create([
            'first_longitude_tmlo'=>'107.30166',
            'first_latitude_tmlo'=>'-6.32426',
            'second_longitude_tmlo'=>'107.3016',
            'second_latitude_tmlo'=>'-6.32346',
            'status_deactive_tmlo'=>1,
            'created_by_tmlo' =>1
        ]);

        Location::create([
            'first_longitude_tmlo'=>'107.3016',
            'first_latitude_tmlo'=>'-6.32346',
            'second_longitude_tmlo'=>'107.30029',
            'second_latitude_tmlo'=>'-6.3236',
            'status_deactive_tmlo'=>1,
            'created_by_tmlo' =>1
        ]);

        // User::factory()->count(50)->create();
    }
}