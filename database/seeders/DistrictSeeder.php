<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Division;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $dhaka = Division::where('slug', 'dhaka')->first()->id;
        $chattogram = Division::where('slug', 'chattogram')->first()->id;
        $rajshahi = Division::where('slug', 'rajshahi')->first()->id;
        $khulna = Division::where('slug', 'khulna')->first()->id;
        $barishal = Division::where('slug', 'barishal')->first()->id;
        $sylhet = Division::where('slug', 'sylhet')->first()->id;
        $rangpur = Division::where('slug', 'rangpur')->first()->id;
        $mymensingh = Division::where('slug', 'mymensingh')->first()->id;

        $districts = [
            // Dhaka (13)
            ['division_id' => $dhaka, 'name' => 'Dhaka', 'name_bn' => 'ঢাকা', 'slug' => 'dhaka'],
            ['division_id' => $dhaka, 'name' => 'Gazipur', 'name_bn' => 'গাজীপুর', 'slug' => 'gazipur'],
            ['division_id' => $dhaka, 'name' => 'Narayanganj', 'name_bn' => 'নারায়ণগঞ্জ', 'slug' => 'narayanganj'],
            ['division_id' => $dhaka, 'name' => 'Tangail', 'name_bn' => 'টাঙ্গাইল', 'slug' => 'tangail'],
            ['division_id' => $dhaka, 'name' => 'Kishoreganj', 'name_bn' => 'কিশোরগঞ্জ', 'slug' => 'kishoreganj'],
            ['division_id' => $dhaka, 'name' => 'Manikganj', 'name_bn' => 'মানিকগঞ্জ', 'slug' => 'manikganj'],
            ['division_id' => $dhaka, 'name' => 'Munshiganj', 'name_bn' => 'মুন্সীগঞ্জ', 'slug' => 'munshiganj'],
            ['division_id' => $dhaka, 'name' => 'Narsingdi', 'name_bn' => 'নরসিংদী', 'slug' => 'narsingdi'],
            ['division_id' => $dhaka, 'name' => 'Faridpur', 'name_bn' => 'ফরিদপুর', 'slug' => 'faridpur'],
            ['division_id' => $dhaka, 'name' => 'Gopalganj', 'name_bn' => 'গোপালগঞ্জ', 'slug' => 'gopalganj'],
            ['division_id' => $dhaka, 'name' => 'Madaripur', 'name_bn' => 'মাদারীপুর', 'slug' => 'madaripur'],
            ['division_id' => $dhaka, 'name' => 'Rajbari', 'name_bn' => 'রাজবাড়ী', 'slug' => 'rajbari'],
            ['division_id' => $dhaka, 'name' => 'Shariatpur', 'name_bn' => 'শরীয়তপুর', 'slug' => 'shariatpur'],

            // Chattogram (11)
            ['division_id' => $chattogram, 'name' => 'Chattogram', 'name_bn' => 'চট্টগ্রাম', 'slug' => 'chattogram'],
            ['division_id' => $chattogram, 'name' => "Cox's Bazar", 'name_bn' => 'কক্সবাজার', 'slug' => 'coxs-bazar'],
            ['division_id' => $chattogram, 'name' => 'Comilla', 'name_bn' => 'কুমিল্লা', 'slug' => 'comilla'],
            ['division_id' => $chattogram, 'name' => 'Noakhali', 'name_bn' => 'নোয়াখালী', 'slug' => 'noakhali'],
            ['division_id' => $chattogram, 'name' => 'Feni', 'name_bn' => 'ফেনী', 'slug' => 'feni'],
            ['division_id' => $chattogram, 'name' => 'Lakshmipur', 'name_bn' => 'লক্ষ্মীপুর', 'slug' => 'lakshmipur'],
            ['division_id' => $chattogram, 'name' => 'Brahmanbaria', 'name_bn' => 'ব্রাহ্মণবাড়িয়া', 'slug' => 'brahmanbaria'],
            ['division_id' => $chattogram, 'name' => 'Chandpur', 'name_bn' => 'চাঁদপুর', 'slug' => 'chandpur'],
            ['division_id' => $chattogram, 'name' => 'Khagrachhari', 'name_bn' => 'খাগড়াছড়ি', 'slug' => 'khagrachhari'],
            ['division_id' => $chattogram, 'name' => 'Rangamati', 'name_bn' => 'রাঙ্গামাটি', 'slug' => 'rangamati'],
            ['division_id' => $chattogram, 'name' => 'Bandarban', 'name_bn' => 'বান্দরবান', 'slug' => 'bandarban'],

            // Rajshahi (8)
            ['division_id' => $rajshahi, 'name' => 'Rajshahi', 'name_bn' => 'রাজশাহী', 'slug' => 'rajshahi'],
            ['division_id' => $rajshahi, 'name' => 'Bogra', 'name_bn' => 'বগুড়া', 'slug' => 'bogra'],
            ['division_id' => $rajshahi, 'name' => 'Naogaon', 'name_bn' => 'নওগাঁ', 'slug' => 'naogaon'],
            ['division_id' => $rajshahi, 'name' => 'Natore', 'name_bn' => 'নাটোর', 'slug' => 'natore'],
            ['division_id' => $rajshahi, 'name' => 'Pabna', 'name_bn' => 'পাবনা', 'slug' => 'pabna'],
            ['division_id' => $rajshahi, 'name' => 'Sirajganj', 'name_bn' => 'সিরাজগঞ্জ', 'slug' => 'sirajganj'],
            ['division_id' => $rajshahi, 'name' => 'Joypurhat', 'name_bn' => 'জয়পুরহাট', 'slug' => 'joypurhat'],
            ['division_id' => $rajshahi, 'name' => 'Chapainawabganj', 'name_bn' => 'চাঁপাইনবাবগঞ্জ', 'slug' => 'chapainawabganj'],

            // Khulna (10)
            ['division_id' => $khulna, 'name' => 'Khulna', 'name_bn' => 'খুলনা', 'slug' => 'khulna'],
            ['division_id' => $khulna, 'name' => 'Jessore', 'name_bn' => 'যশোর', 'slug' => 'jessore'],
            ['division_id' => $khulna, 'name' => 'Kushtia', 'name_bn' => 'কুষ্টিয়া', 'slug' => 'kushtia'],
            ['division_id' => $khulna, 'name' => 'Jhenaidah', 'name_bn' => 'ঝিনাইদহ', 'slug' => 'jhenaidah'],
            ['division_id' => $khulna, 'name' => 'Magura', 'name_bn' => 'মাগুরা', 'slug' => 'magura'],
            ['division_id' => $khulna, 'name' => 'Chuadanga', 'name_bn' => 'চুয়াডাঙ্গা', 'slug' => 'chuadanga'],
            ['division_id' => $khulna, 'name' => 'Meherpur', 'name_bn' => 'মেহেরপুর', 'slug' => 'meherpur'],
            ['division_id' => $khulna, 'name' => 'Narail', 'name_bn' => 'নড়াইল', 'slug' => 'narail'],
            ['division_id' => $khulna, 'name' => 'Bagerhat', 'name_bn' => 'বাগেরহাট', 'slug' => 'bagerhat'],
            ['division_id' => $khulna, 'name' => 'Satkhira', 'name_bn' => 'সাতক্ষীরা', 'slug' => 'satkhira'],

            // Barishal (6)
            ['division_id' => $barishal, 'name' => 'Barishal', 'name_bn' => 'বরিশাল', 'slug' => 'barishal'],
            ['division_id' => $barishal, 'name' => 'Patuakhali', 'name_bn' => 'পটুয়াখালী', 'slug' => 'patuakhali'],
            ['division_id' => $barishal, 'name' => 'Bhola', 'name_bn' => 'ভোলা', 'slug' => 'bhola'],
            ['division_id' => $barishal, 'name' => 'Pirojpur', 'name_bn' => 'পিরোজপুর', 'slug' => 'pirojpur'],
            ['division_id' => $barishal, 'name' => 'Barguna', 'name_bn' => 'বরগুনা', 'slug' => 'barguna'],
            ['division_id' => $barishal, 'name' => 'Jhalokati', 'name_bn' => 'ঝালকাঠি', 'slug' => 'jhalokati'],

            // Sylhet (4)
            ['division_id' => $sylhet, 'name' => 'Sylhet', 'name_bn' => 'সিলেট', 'slug' => 'sylhet'],
            ['division_id' => $sylhet, 'name' => 'Moulvibazar', 'name_bn' => 'মৌলভীবাজার', 'slug' => 'moulvibazar'],
            ['division_id' => $sylhet, 'name' => 'Habiganj', 'name_bn' => 'হবিগঞ্জ', 'slug' => 'habiganj'],
            ['division_id' => $sylhet, 'name' => 'Sunamganj', 'name_bn' => 'সুনামগঞ্জ', 'slug' => 'sunamganj'],

            // Rangpur (8)
            ['division_id' => $rangpur, 'name' => 'Rangpur', 'name_bn' => 'রংপুর', 'slug' => 'rangpur'],
            ['division_id' => $rangpur, 'name' => 'Dinajpur', 'name_bn' => 'দিনাজপুর', 'slug' => 'dinajpur'],
            ['division_id' => $rangpur, 'name' => 'Kurigram', 'name_bn' => 'কুড়িগ্রাম', 'slug' => 'kurigram'],
            ['division_id' => $rangpur, 'name' => 'Gaibandha', 'name_bn' => 'গাইবান্ধা', 'slug' => 'gaibandha'],
            ['division_id' => $rangpur, 'name' => 'Lalmonirhat', 'name_bn' => 'লালমনিরহাট', 'slug' => 'lalmonirhat'],
            ['division_id' => $rangpur, 'name' => 'Nilphamari', 'name_bn' => 'নীলফামারী', 'slug' => 'nilphamari'],
            ['division_id' => $rangpur, 'name' => 'Panchagarh', 'name_bn' => 'পঞ্চগড়', 'slug' => 'panchagarh'],
            ['division_id' => $rangpur, 'name' => 'Thakurgaon', 'name_bn' => 'ঠাকুরগাঁও', 'slug' => 'thakurgaon'],

            // Mymensingh (4)
            ['division_id' => $mymensingh, 'name' => 'Mymensingh', 'name_bn' => 'ময়মনসিংহ', 'slug' => 'mymensingh'],
            ['division_id' => $mymensingh, 'name' => 'Jamalpur', 'name_bn' => 'জামালপুর', 'slug' => 'jamalpur'],
            ['division_id' => $mymensingh, 'name' => 'Netrokona', 'name_bn' => 'নেত্রকোনা', 'slug' => 'netrokona'],
            ['division_id' => $mymensingh, 'name' => 'Sherpur', 'name_bn' => 'শেরপুর', 'slug' => 'sherpur'],
        ];

        foreach ($districts as $district) {
            District::create($district);
        }
    }
}
