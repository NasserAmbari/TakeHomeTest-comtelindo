<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Membership;

class MembershipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $memberships = [
            [
                'name' => 'Basic',
                'description' => 'Basic membership plan',
                'price' => 50,
            ],
            [
                'name' => 'Premium',
                'description' => 'Premium membership plan',
                'price' => 100,
            ],
            [
                'name' => 'VIP',
                'description' => 'VIP membership plan',
                'price' => 200,
            ],
        ];

        foreach ($memberships as $membership) {
            Membership::create($membership);
        }
    }
}
