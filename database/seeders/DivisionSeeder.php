<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = [
            ['name' => 'Dhaka', 'name_bn' => 'ঢাকা', 'slug' => 'dhaka'],
            ['name' => 'Chattogram', 'name_bn' => 'চট্টগ্রাম', 'slug' => 'chattogram'],
            ['name' => 'Rajshahi', 'name_bn' => 'রাজশাহী', 'slug' => 'rajshahi'],
            ['name' => 'Khulna', 'name_bn' => 'খুলনা', 'slug' => 'khulna'],
            ['name' => 'Barishal', 'name_bn' => 'বরিশাল', 'slug' => 'barishal'],
            ['name' => 'Sylhet', 'name_bn' => 'সিলেট', 'slug' => 'sylhet'],
            ['name' => 'Rangpur', 'name_bn' => 'রংপুর', 'slug' => 'rangpur'],
            ['name' => 'Mymensingh', 'name_bn' => 'ময়মনসিংহ', 'slug' => 'mymensingh'],
        ];

        foreach ($divisions as $division) {
            Division::create($division);
        }
    }
}
