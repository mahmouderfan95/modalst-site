<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'full_name'   => 'Ahmed Ali',
                'email'       => 'ahmed@example.com',
                'password'    => Hash::make('password123'),
                'mobile'      => '1011962623',
                'country_id'  => 23,
                'currency_id' => 1,
                'phone_code_id' => 15,
                'role_id'     => 2,
                'details'     => [
                    'date_of_birth' => '1995-05-15',
                    'interest_type' => 'men',
                ],
            ],
            [
                'full_name'   => 'Sara Mohamed',
                'email'       => 'sara@example.com',
                'password'    => Hash::make('password123'),
                'mobile'      => '+201223344556',
                'country_id'  => 23,
                'currency_id' => 2,
                'phone_code_id' => 15,
                'role_id'     => 2,
                'details'     => [
                    'date_of_birth' => '1998-08-20',
                    'interest_type' => 'women',
                ],
            ],
        ];

        foreach ($users as $data) {
            $details = $data['details'];
            unset($data['details']);

            $user = User::create($data);

            UserDetail::create([
                'user_id'       => $user->id,
                'date_of_birth' => $details['date_of_birth'],
                'interest_type' => $details['interest_type'],
            ]);
        }
    }
}
