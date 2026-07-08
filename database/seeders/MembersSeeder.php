<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;

class MembersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $table->id();
        // $table->string('name');
        // $table->string('phone');
        // $table->string('address');
        // $table->date('join_date');
        // $table->enum('status', ['active', 'inactive'])->default('inactive');
        // $table->date('expired_membership')->nullable();
        // $table->foreignId('membership_id')->constrained()->cascadeOnDelete(); 
        // $table->timestamps();

        $members = [
            [
                'name' => 'Ahmad',
                'phone' => '081212341234',
                'address' => 'kenangan indah',
                'join_date' => "2026-06-01",
                'status' => 'active',
                'expired_membership' => '2026-06-02',
                'membership_id' => 1,
            ],
            [
                'name' => 'Nasser',
                'phone' => '081212232334',
                'address' => 'kenangan gila',
                'join_date' => "2026-06-02",
                'status' => 'inactive',
                'expired_membership' => '2026-06-03',
                'membership_id' => 3,
            ],
            [
                'name' => 'Ambari',
                'phone' => '08121233432',
                'address' => 'kenangan mantul',
                'join_date' => "2026-06-04",
                'status' => 'active',
                'expired_membership' => '2026-06-05',
                'membership_id' => 2,
            ]
        ];

        foreach($members as $member) {
            Member::create($member);
        }
    }
}
