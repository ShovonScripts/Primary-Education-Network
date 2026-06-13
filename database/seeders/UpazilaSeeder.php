<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Upazila;
use Illuminate\Database\Seeder;

class UpazilaSeeder extends Seeder
{
    public function run(): void
    {
        $dhaka = District::where('slug', 'dhaka')->whereHas('division', fn ($q) => $q->where('slug', 'dhaka'))->first()->id;
        $gazipur = District::where('slug', 'gazipur')->first()->id;
        $narayanganj = District::where('slug', 'narayanganj')->first()->id;
        $chattogram = District::where('slug', 'chattogram')->first()->id;
        $coxsBazar = District::where('slug', 'coxs-bazar')->first()->id;
        $rajshahi = District::where('slug', 'rajshahi')->first()->id;
        $bogra = District::where('slug', 'bogra')->first()->id;
        $khulna = District::where('slug', 'khulna')->first()->id;
        $jessore = District::where('slug', 'jessore')->first()->id;
        $sylhet = District::where('slug', 'sylhet')->first()->id;
        $rangpur = District::where('slug', 'rangpur')->first()->id;
        $dinajpur = District::where('slug', 'dinajpur')->first()->id;
        $mymensingh = District::where('slug', 'mymensingh')->first()->id;
        $barishal = District::where('slug', 'barishal')->first()->id;
        $comilla = District::where('slug', 'comilla')->first()->id;
        $faridpur = District::where('slug', 'faridpur')->first()->id;
        $tangail = District::where('slug', 'tangail')->first()->id;
        $naogaon = District::where('slug', 'naogaon')->first()->id;
        $natore = District::where('slug', 'natore')->first()->id;
        $pabna = District::where('slug', 'pabna')->first()->id;
        $sirajganj = District::where('slug', 'sirajganj')->first()->id;
        $kishoreganj = District::where('slug', 'kishoreganj')->first()->id;

        $upazilas = [
            // Dhaka
            ['district_id' => $dhaka, 'name' => 'Dhamrai', 'name_bn' => 'ধামরাই', 'slug' => 'dhamrai'],
            ['district_id' => $dhaka, 'name' => 'Dohar', 'name_bn' => 'দোহার', 'slug' => 'dohar'],
            ['district_id' => $dhaka, 'name' => 'Keraniganj', 'name_bn' => 'কেরানীগঞ্জ', 'slug' => 'keraniganj'],
            ['district_id' => $dhaka, 'name' => 'Nawabganj', 'name_bn' => 'নবাবগঞ্জ', 'slug' => 'dhaka-nawabganj'],
            ['district_id' => $dhaka, 'name' => 'Savar', 'name_bn' => 'সাভার', 'slug' => 'savar'],

            // Gazipur
            ['district_id' => $gazipur, 'name' => 'Gazipur Sadar', 'name_bn' => 'গাজীপুর সদর', 'slug' => 'gazipur-sadar'],
            ['district_id' => $gazipur, 'name' => 'Kaliakair', 'name_bn' => 'কালিয়াকৈর', 'slug' => 'kaliakair'],
            ['district_id' => $gazipur, 'name' => 'Kapasia', 'name_bn' => 'কাপাসিয়া', 'slug' => 'kapasia'],
            ['district_id' => $gazipur, 'name' => 'Sreepur', 'name_bn' => 'শ্রীপুর', 'slug' => 'sreepur'],

            // Narayanganj
            ['district_id' => $narayanganj, 'name' => 'Araihazar', 'name_bn' => 'আড়াইহাজার', 'slug' => 'araihazar'],
            ['district_id' => $narayanganj, 'name' => 'Bandar', 'name_bn' => 'বন্দর', 'slug' => 'bandar'],
            ['district_id' => $narayanganj, 'name' => 'Narayanganj Sadar', 'name_bn' => 'নারায়ণগঞ্জ সদর', 'slug' => 'narayanganj-sadar'],
            ['district_id' => $narayanganj, 'name' => 'Rupganj', 'name_bn' => 'রূপগঞ্জ', 'slug' => 'rupganj'],
            ['district_id' => $narayanganj, 'name' => 'Sonargaon', 'name_bn' => 'সোনারগাঁও', 'slug' => 'sonargaon'],

            // Chattogram
            ['district_id' => $chattogram, 'name' => 'Anwara', 'name_bn' => 'আনোয়ারা', 'slug' => 'anwara'],
            ['district_id' => $chattogram, 'name' => 'Banshkhali', 'name_bn' => 'বাঁশখালী', 'slug' => 'banshkhali'],
            ['district_id' => $chattogram, 'name' => 'Boalkhali', 'name_bn' => 'বোয়ালখালী', 'slug' => 'boalkhali'],
            ['district_id' => $chattogram, 'name' => 'Chandanaish', 'name_bn' => 'চন্দনাইশ', 'slug' => 'chandanaish'],
            ['district_id' => $chattogram, 'name' => 'Fatikchhari', 'name_bn' => 'ফটিকছড়ি', 'slug' => 'fatikchhari'],
            ['district_id' => $chattogram, 'name' => 'Hathazari', 'name_bn' => 'হাটহাজারী', 'slug' => 'hathazari'],
            ['district_id' => $chattogram, 'name' => 'Lohagara', 'name_bn' => 'লোহাগাড়া', 'slug' => 'lohagara'],
            ['district_id' => $chattogram, 'name' => 'Mirsharai', 'name_bn' => 'মীরসরাই', 'slug' => 'mirsharai'],
            ['district_id' => $chattogram, 'name' => 'Patiya', 'name_bn' => 'পটিয়া', 'slug' => 'patiya'],
            ['district_id' => $chattogram, 'name' => 'Rangunia', 'name_bn' => 'রাঙ্গুনিয়া', 'slug' => 'rangunia'],
            ['district_id' => $chattogram, 'name' => 'Raozan', 'name_bn' => 'রাউজান', 'slug' => 'raozan'],
            ['district_id' => $chattogram, 'name' => 'Sandwip', 'name_bn' => 'সন্দ্বীপ', 'slug' => 'sandwip'],
            ['district_id' => $chattogram, 'name' => 'Satkania', 'name_bn' => 'সাতকানিয়া', 'slug' => 'satkania'],
            ['district_id' => $chattogram, 'name' => 'Sitakunda', 'name_bn' => 'সীতাকুণ্ড', 'slug' => 'sitakunda'],

            // Cox's Bazar
            ['district_id' => $coxsBazar, 'name' => "Cox's Bazar Sadar", 'name_bn' => 'কক্সবাজার সদর', 'slug' => 'coxs-bazar-sadar'],
            ['district_id' => $coxsBazar, 'name' => 'Chakaria', 'name_bn' => 'চকরিয়া', 'slug' => 'chakaria'],
            ['district_id' => $coxsBazar, 'name' => 'Kutubdia', 'name_bn' => 'কুতুবদিয়া', 'slug' => 'kutubdia'],
            ['district_id' => $coxsBazar, 'name' => 'Maheshkhali', 'name_bn' => 'মহেশখালী', 'slug' => 'maheshkhali'],
            ['district_id' => $coxsBazar, 'name' => 'Ramu', 'name_bn' => 'রামু', 'slug' => 'ramu'],
            ['district_id' => $coxsBazar, 'name' => 'Teknaf', 'name_bn' => 'টেকনাফ', 'slug' => 'teknaf'],
            ['district_id' => $coxsBazar, 'name' => 'Ukhia', 'name_bn' => 'উখিয়া', 'slug' => 'ukhia'],

            // Rajshahi
            ['district_id' => $rajshahi, 'name' => 'Bagha', 'name_bn' => 'বাঘা', 'slug' => 'bagha'],
            ['district_id' => $rajshahi, 'name' => 'Bagmara', 'name_bn' => 'বাগমারা', 'slug' => 'bagmara'],
            ['district_id' => $rajshahi, 'name' => 'Charghat', 'name_bn' => 'চারঘাট', 'slug' => 'charghat'],
            ['district_id' => $rajshahi, 'name' => 'Durgapur', 'name_bn' => 'দুর্গাপুর', 'slug' => 'durgapur'],
            ['district_id' => $rajshahi, 'name' => 'Godagari', 'name_bn' => 'গোদাগাড়ী', 'slug' => 'godagari'],
            ['district_id' => $rajshahi, 'name' => 'Mohanpur', 'name_bn' => 'মোহনপুর', 'slug' => 'mohanpur'],
            ['district_id' => $rajshahi, 'name' => 'Paba', 'name_bn' => 'পবা', 'slug' => 'paba'],
            ['district_id' => $rajshahi, 'name' => 'Puthia', 'name_bn' => 'পুঠিয়া', 'slug' => 'puthia'],
            ['district_id' => $rajshahi, 'name' => 'Tanore', 'name_bn' => 'তানোর', 'slug' => 'tanore'],

            // Bogra
            ['district_id' => $bogra, 'name' => 'Bogra Sadar', 'name_bn' => 'বগুড়া সদর', 'slug' => 'bogra-sadar'],
            ['district_id' => $bogra, 'name' => 'Adamdighi', 'name_bn' => 'আদমদীঘি', 'slug' => 'adamdighi'],
            ['district_id' => $bogra, 'name' => 'Dhunat', 'name_bn' => 'ধুনট', 'slug' => 'dhunat'],
            ['district_id' => $bogra, 'name' => 'Dhupchanchia', 'name_bn' => 'দুপচাঁচিয়া', 'slug' => 'dhupchanchia'],
            ['district_id' => $bogra, 'name' => 'Gabtali', 'name_bn' => 'গাবতলী', 'slug' => 'gabtali'],
            ['district_id' => $bogra, 'name' => 'Kahaloo', 'name_bn' => 'কাহালু', 'slug' => 'kahaloo'],
            ['district_id' => $bogra, 'name' => 'Nandigram', 'name_bn' => 'নন্দীগ্রাম', 'slug' => 'nandigram'],
            ['district_id' => $bogra, 'name' => 'Sariakandi', 'name_bn' => 'সারিয়াকান্দি', 'slug' => 'sariakandi'],
            ['district_id' => $bogra, 'name' => 'Sherpur', 'name_bn' => 'শেরপুর', 'slug' => 'sherpur'],
            ['district_id' => $bogra, 'name' => 'Shibganj', 'name_bn' => 'শিবগঞ্জ', 'slug' => 'shibganj'],
            ['district_id' => $bogra, 'name' => 'Sonatala', 'name_bn' => 'সোনাতলা', 'slug' => 'sonatala'],

            // Khulna
            ['district_id' => $khulna, 'name' => 'Batiaghata', 'name_bn' => 'বটিয়াঘাটা', 'slug' => 'batiaghata'],
            ['district_id' => $khulna, 'name' => 'Dacope', 'name_bn' => 'ডাকোপ', 'slug' => 'dacope'],
            ['district_id' => $khulna, 'name' => 'Dumuria', 'name_bn' => 'ডুমুরিয়া', 'slug' => 'dumuria'],
            ['district_id' => $khulna, 'name' => 'Dighalia', 'name_bn' => 'দিঘলিয়া', 'slug' => 'dighalia'],
            ['district_id' => $khulna, 'name' => 'Koyra', 'name_bn' => 'কয়রা', 'slug' => 'koyra'],
            ['district_id' => $khulna, 'name' => 'Paikgachha', 'name_bn' => 'পাইকগাছা', 'slug' => 'paikgachha'],
            ['district_id' => $khulna, 'name' => 'Phultala', 'name_bn' => 'ফুলতলা', 'slug' => 'phultala'],
            ['district_id' => $khulna, 'name' => 'Rupsha', 'name_bn' => 'রূপসা', 'slug' => 'rupsha'],
            ['district_id' => $khulna, 'name' => 'Terokhada', 'name_bn' => 'তেরখাদা', 'slug' => 'terokhada'],

            // Jessore
            ['district_id' => $jessore, 'name' => 'Jessore Sadar', 'name_bn' => 'যশোর সদর', 'slug' => 'jessore-sadar'],
            ['district_id' => $jessore, 'name' => 'Abhaynagar', 'name_bn' => 'অভয়নগর', 'slug' => 'abhaynagar'],
            ['district_id' => $jessore, 'name' => 'Bagherpara', 'name_bn' => 'বাঘারপাড়া', 'slug' => 'bagherpara'],
            ['district_id' => $jessore, 'name' => 'Chaugachha', 'name_bn' => 'চৌগাছা', 'slug' => 'chaugachha'],
            ['district_id' => $jessore, 'name' => 'Jhikargachha', 'name_bn' => 'ঝিকরগাছা', 'slug' => 'jhikargachha'],
            ['district_id' => $jessore, 'name' => 'Keshabpur', 'name_bn' => 'কেশবপুর', 'slug' => 'keshabpur'],
            ['district_id' => $jessore, 'name' => 'Manirampur', 'name_bn' => 'মনিরামপুর', 'slug' => 'manirampur'],
            ['district_id' => $jessore, 'name' => 'Sharsha', 'name_bn' => 'শার্শা', 'slug' => 'sharsha'],

            // Sylhet
            ['district_id' => $sylhet, 'name' => 'Sylhet Sadar', 'name_bn' => 'সিলেট সদর', 'slug' => 'sylhet-sadar'],
            ['district_id' => $sylhet, 'name' => 'Beanibazar', 'name_bn' => 'বিয়ানীবাজার', 'slug' => 'beanibazar'],
            ['district_id' => $sylhet, 'name' => 'Bishwanath', 'name_bn' => 'বিশ্বনাথ', 'slug' => 'bishwanath'],
            ['district_id' => $sylhet, 'name' => 'Companiganj', 'name_bn' => 'কোম্পানীগঞ্জ', 'slug' => 'companiganj'],
            ['district_id' => $sylhet, 'name' => 'Dakshin Surma', 'name_bn' => 'দক্ষিণ সুরমা', 'slug' => 'dakshin-surma'],
            ['district_id' => $sylhet, 'name' => 'Fenchuganj', 'name_bn' => 'ফেঞ্চুগঞ্জ', 'slug' => 'fenchuganj'],
            ['district_id' => $sylhet, 'name' => 'Golapganj', 'name_bn' => 'গোলাপগঞ্জ', 'slug' => 'golapganj'],
            ['district_id' => $sylhet, 'name' => 'Gowainghat', 'name_bn' => 'গোয়াইনঘাট', 'slug' => 'gowainghat'],
            ['district_id' => $sylhet, 'name' => 'Jaintiapur', 'name_bn' => 'জৈন্তাপুর', 'slug' => 'jaintiapur'],
            ['district_id' => $sylhet, 'name' => 'Kanaighat', 'name_bn' => 'কানাইঘাট', 'slug' => 'kanaighat'],
            ['district_id' => $sylhet, 'name' => 'Zakiganj', 'name_bn' => 'জকিগঞ্জ', 'slug' => 'zakiganj'],

            // Rangpur
            ['district_id' => $rangpur, 'name' => 'Rangpur Sadar', 'name_bn' => 'রংপুর সদর', 'slug' => 'rangpur-sadar'],
            ['district_id' => $rangpur, 'name' => 'Badarganj', 'name_bn' => 'বদরগঞ্জ', 'slug' => 'badarganj'],
            ['district_id' => $rangpur, 'name' => 'Gangachara', 'name_bn' => 'গঙ্গাচড়া', 'slug' => 'gangachara'],
            ['district_id' => $rangpur, 'name' => 'Kaunia', 'name_bn' => 'কাউনিয়া', 'slug' => 'kaunia'],
            ['district_id' => $rangpur, 'name' => 'Mithapukur', 'name_bn' => 'মিঠাপুকুর', 'slug' => 'mithapukur'],
            ['district_id' => $rangpur, 'name' => 'Pirgachha', 'name_bn' => 'পীরগাছা', 'slug' => 'pirgachha'],
            ['district_id' => $rangpur, 'name' => 'Pirganj', 'name_bn' => 'পীরগঞ্জ', 'slug' => 'pirganj'],
            ['district_id' => $rangpur, 'name' => 'Taraganj', 'name_bn' => 'তারাগঞ্জ', 'slug' => 'taraganj'],

            // Dinajpur
            ['district_id' => $dinajpur, 'name' => 'Dinajpur Sadar', 'name_bn' => 'দিনাজপুর সদর', 'slug' => 'dinajpur-sadar'],
            ['district_id' => $dinajpur, 'name' => 'Birampur', 'name_bn' => 'বিরামপুর', 'slug' => 'birampur'],
            ['district_id' => $dinajpur, 'name' => 'Birganj', 'name_bn' => 'বীরগঞ্জ', 'slug' => 'birganj'],
            ['district_id' => $dinajpur, 'name' => 'Biral', 'name_bn' => 'বিরল', 'slug' => 'biral'],
            ['district_id' => $dinajpur, 'name' => 'Bochaganj', 'name_bn' => 'বোচাগঞ্জ', 'slug' => 'bochaganj'],
            ['district_id' => $dinajpur, 'name' => 'Chirirbandar', 'name_bn' => 'চিরিরবন্দর', 'slug' => 'chirirbandar'],
            ['district_id' => $dinajpur, 'name' => 'Fulbari', 'name_bn' => 'ফুলবাড়ী', 'slug' => 'fulbari'],
            ['district_id' => $dinajpur, 'name' => 'Ghoraghat', 'name_bn' => 'ঘোড়াঘাট', 'slug' => 'ghoraghat'],
            ['district_id' => $dinajpur, 'name' => 'Hakimpur', 'name_bn' => 'হাকিমপুর', 'slug' => 'hakimpur'],
            ['district_id' => $dinajpur, 'name' => 'Kaharole', 'name_bn' => 'কাহারোল', 'slug' => 'kaharole'],
            ['district_id' => $dinajpur, 'name' => 'Khansama', 'name_bn' => 'খানসামা', 'slug' => 'khansama'],
            ['district_id' => $dinajpur, 'name' => 'Nawabganj', 'name_bn' => 'নবাবগঞ্জ', 'slug' => 'dinajpur-nawabganj'],
            ['district_id' => $dinajpur, 'name' => 'Parbatipur', 'name_bn' => 'পার্বতীপুর', 'slug' => 'parbatipur'],

            // Mymensingh
            ['district_id' => $mymensingh, 'name' => 'Mymensingh Sadar', 'name_bn' => 'ময়মনসিংহ সদর', 'slug' => 'mymensingh-sadar'],
            ['district_id' => $mymensingh, 'name' => 'Bhaluka', 'name_bn' => 'ভালুকা', 'slug' => 'bhaluka'],
            ['district_id' => $mymensingh, 'name' => 'Fulbaria', 'name_bn' => 'ফুলবাড়ীয়া', 'slug' => 'fulbaria'],
            ['district_id' => $mymensingh, 'name' => 'Gaffargaon', 'name_bn' => 'গফরগাঁও', 'slug' => 'gaffargaon'],
            ['district_id' => $mymensingh, 'name' => 'Gouripur', 'name_bn' => 'গৌরীপুর', 'slug' => 'gouripur'],
            ['district_id' => $mymensingh, 'name' => 'Haluaghat', 'name_bn' => 'হালুয়াঘাট', 'slug' => 'haluaghat'],
            ['district_id' => $mymensingh, 'name' => 'Ishwarganj', 'name_bn' => 'ঈশ্বরগঞ্জ', 'slug' => 'ishwarganj'],
            ['district_id' => $mymensingh, 'name' => 'Muktagachha', 'name_bn' => 'মুক্তাগাছা', 'slug' => 'muktagachha'],
            ['district_id' => $mymensingh, 'name' => 'Nandail', 'name_bn' => 'নান্দাইল', 'slug' => 'nandail'],
            ['district_id' => $mymensingh, 'name' => 'Phulpur', 'name_bn' => 'ফুলপুর', 'slug' => 'phulpur'],
            ['district_id' => $mymensingh, 'name' => 'Tara Khanda', 'name_bn' => 'তারাখন্দ', 'slug' => 'tara-khanda'],
            ['district_id' => $mymensingh, 'name' => 'Trishal', 'name_bn' => 'ত্রিশাল', 'slug' => 'trishal'],

            // Barishal
            ['district_id' => $barishal, 'name' => 'Barishal Sadar', 'name_bn' => 'বরিশাল সদর', 'slug' => 'barishal-sadar'],
            ['district_id' => $barishal, 'name' => 'Agailjhara', 'name_bn' => 'আগৈলঝারা', 'slug' => 'agailjhara'],
            ['district_id' => $barishal, 'name' => 'Babuganj', 'name_bn' => 'বাবুগঞ্জ', 'slug' => 'babuganj'],
            ['district_id' => $barishal, 'name' => 'Bakerganj', 'name_bn' => 'বাকেরগঞ্জ', 'slug' => 'bakerganj'],
            ['district_id' => $barishal, 'name' => 'Banaripara', 'name_bn' => 'বানারীপাড়া', 'slug' => 'banaripara'],
            ['district_id' => $barishal, 'name' => 'Gournadi', 'name_bn' => 'গৌরনদী', 'slug' => 'gournadi'],
            ['district_id' => $barishal, 'name' => 'Hizla', 'name_bn' => 'হিজলা', 'slug' => 'hizla'],
            ['district_id' => $barishal, 'name' => 'Mehendiganj', 'name_bn' => 'মেহেন্দিগঞ্জ', 'slug' => 'mehendiganj'],
            ['district_id' => $barishal, 'name' => 'Muladi', 'name_bn' => 'মুলাদী', 'slug' => 'muladi'],
            ['district_id' => $barishal, 'name' => 'Wazirpur', 'name_bn' => 'ওয়াজিরপুর', 'slug' => 'wazirpur'],

            // Comilla
            ['district_id' => $comilla, 'name' => 'Comilla Sadar', 'name_bn' => 'কুমিল্লা সদর', 'slug' => 'comilla-sadar'],
            ['district_id' => $comilla, 'name' => 'Barura', 'name_bn' => 'বরুড়া', 'slug' => 'barura'],
            ['district_id' => $comilla, 'name' => 'Brahmanpara', 'name_bn' => 'ব্রাহ্মণপাড়া', 'slug' => 'brahmanpara'],
            ['district_id' => $comilla, 'name' => 'Burichang', 'name_bn' => 'বুড়িচং', 'slug' => 'burichang'],
            ['district_id' => $comilla, 'name' => 'Chandina', 'name_bn' => 'চান্দিনা', 'slug' => 'chandina'],
            ['district_id' => $comilla, 'name' => 'Chauddagram', 'name_bn' => 'চৌদ্দগ্রাম', 'slug' => 'chauddagram'],
            ['district_id' => $comilla, 'name' => 'Daudkandi', 'name_bn' => 'দাউদকান্দি', 'slug' => 'daudkandi'],
            ['district_id' => $comilla, 'name' => 'Debidwar', 'name_bn' => 'দেবীদ্বার', 'slug' => 'debidwar'],
            ['district_id' => $comilla, 'name' => 'Homna', 'name_bn' => 'হোমনা', 'slug' => 'homna'],
            ['district_id' => $comilla, 'name' => 'Laksam', 'name_bn' => 'লাকসাম', 'slug' => 'laksam'],
            ['district_id' => $comilla, 'name' => 'Meghna', 'name_bn' => 'মেঘনা', 'slug' => 'meghna'],
            ['district_id' => $comilla, 'name' => 'Monohargonj', 'name_bn' => 'মনোহরগঞ্জ', 'slug' => 'monohargonj'],
            ['district_id' => $comilla, 'name' => 'Muradnagar', 'name_bn' => 'মুরাদনগর', 'slug' => 'muradnagar'],
            ['district_id' => $comilla, 'name' => 'Nangalkot', 'name_bn' => 'নাঙ্গলকোট', 'slug' => 'nangalkot'],
            ['district_id' => $comilla, 'name' => 'Titas', 'name_bn' => 'তিতাস', 'slug' => 'titas'],

            // Faridpur
            ['district_id' => $faridpur, 'name' => 'Faridpur Sadar', 'name_bn' => 'ফরিদপুর সদর', 'slug' => 'faridpur-sadar'],
            ['district_id' => $faridpur, 'name' => 'Alfadanga', 'name_bn' => 'আলফাডাঙ্গা', 'slug' => 'alfadanga'],
            ['district_id' => $faridpur, 'name' => 'Bhanga', 'name_bn' => 'ভাঙ্গা', 'slug' => 'bhanga'],
            ['district_id' => $faridpur, 'name' => 'Boalmari', 'name_bn' => 'বোয়ালমারী', 'slug' => 'boalmari'],
            ['district_id' => $faridpur, 'name' => 'Charbhadrasan', 'name_bn' => 'চরভদ্রাসন', 'slug' => 'charbhadrasan'],
            ['district_id' => $faridpur, 'name' => 'Madhukhali', 'name_bn' => 'মধুখালী', 'slug' => 'madhukhali'],
            ['district_id' => $faridpur, 'name' => 'Nagarkanda', 'name_bn' => 'নগরকান্দা', 'slug' => 'nagarkanda'],
            ['district_id' => $faridpur, 'name' => 'Sadarpur', 'name_bn' => 'সদরপুর', 'slug' => 'sadarpur'],
            ['district_id' => $faridpur, 'name' => 'Saltha', 'name_bn' => 'সালথা', 'slug' => 'saltha'],

            // Tangail
            ['district_id' => $tangail, 'name' => 'Tangail Sadar', 'name_bn' => 'টাঙ্গাইল সদর', 'slug' => 'tangail-sadar'],
            ['district_id' => $tangail, 'name' => 'Basail', 'name_bn' => 'বাসাইল', 'slug' => 'basail'],
            ['district_id' => $tangail, 'name' => 'Bhuapur', 'name_bn' => 'ভুয়াপুর', 'slug' => 'bhuapur'],
            ['district_id' => $tangail, 'name' => 'Delduar', 'name_bn' => 'দেলদুয়ার', 'slug' => 'delduar'],
            ['district_id' => $tangail, 'name' => 'Ghatail', 'name_bn' => 'ঘাটাইল', 'slug' => 'ghatail'],
            ['district_id' => $tangail, 'name' => 'Gopalpur', 'name_bn' => 'গোপালপুর', 'slug' => 'gopalpur'],
            ['district_id' => $tangail, 'name' => 'Kalihati', 'name_bn' => 'কালিহাতী', 'slug' => 'kalihati'],
            ['district_id' => $tangail, 'name' => 'Madhupur', 'name_bn' => 'মধুপুর', 'slug' => 'madhupur'],
            ['district_id' => $tangail, 'name' => 'Mirzapur', 'name_bn' => 'মির্জাপুর', 'slug' => 'mirzapur'],
            ['district_id' => $tangail, 'name' => 'Nagarpur', 'name_bn' => 'নাগরপুর', 'slug' => 'nagarpur'],
            ['district_id' => $tangail, 'name' => 'Sakhipur', 'name_bn' => 'সখিপুর', 'slug' => 'sakhipur'],
            ['district_id' => $tangail, 'name' => 'Dhanbari', 'name_bn' => 'ধনবাড়ী', 'slug' => 'dhanbari'],

            // Naogaon
            ['district_id' => $naogaon, 'name' => 'Naogaon Sadar', 'name_bn' => 'নওগাঁ সদর', 'slug' => 'naogaon-sadar'],
            ['district_id' => $naogaon, 'name' => 'Atrai', 'name_bn' => 'আত্রাই', 'slug' => 'atrai'],
            ['district_id' => $naogaon, 'name' => 'Badalgachhi', 'name_bn' => 'বদলগাছী', 'slug' => 'badalgachhi'],
            ['district_id' => $naogaon, 'name' => 'Dhamoirhat', 'name_bn' => 'ধামইরহাট', 'slug' => 'dhamoirhat'],
            ['district_id' => $naogaon, 'name' => 'Manda', 'name_bn' => 'মান্দা', 'slug' => 'manda'],
            ['district_id' => $naogaon, 'name' => 'Mohadevpur', 'name_bn' => 'মহাদেবপুর', 'slug' => 'mohadevpur'],
            ['district_id' => $naogaon, 'name' => 'Niamatpur', 'name_bn' => 'নিয়ামতপুর', 'slug' => 'niamatpur'],
            ['district_id' => $naogaon, 'name' => 'Patnitala', 'name_bn' => 'পত্নীতলা', 'slug' => 'patnitala'],
            ['district_id' => $naogaon, 'name' => 'Porsha', 'name_bn' => 'পোরশা', 'slug' => 'porsha'],
            ['district_id' => $naogaon, 'name' => 'Raninagar', 'name_bn' => 'রাণীনগর', 'slug' => 'raninagar'],
            ['district_id' => $naogaon, 'name' => 'Sapahar', 'name_bn' => 'সাপাহার', 'slug' => 'sapahar'],

            // Natore
            ['district_id' => $natore, 'name' => 'Natore Sadar', 'name_bn' => 'নাটোর সদর', 'slug' => 'natore-sadar'],
            ['district_id' => $natore, 'name' => 'Bagatipara', 'name_bn' => 'বাগাতিপাড়া', 'slug' => 'bagatipara'],
            ['district_id' => $natore, 'name' => 'Baraigram', 'name_bn' => 'বড়াইগ্রাম', 'slug' => 'baraigram'],
            ['district_id' => $natore, 'name' => 'Gurudaspur', 'name_bn' => 'গুরুদাসপুর', 'slug' => 'gurudaspur'],
            ['district_id' => $natore, 'name' => 'Lalpur', 'name_bn' => 'লালপুর', 'slug' => 'lalpur'],
            ['district_id' => $natore, 'name' => 'Naldanga', 'name_bn' => 'নলডাঙ্গা', 'slug' => 'naldanga'],
            ['district_id' => $natore, 'name' => 'Singra', 'name_bn' => 'সিংড়া', 'slug' => 'singra'],

            // Pabna
            ['district_id' => $pabna, 'name' => 'Pabna Sadar', 'name_bn' => 'পাবনা সদর', 'slug' => 'pabna-sadar'],
            ['district_id' => $pabna, 'name' => 'Atgharia', 'name_bn' => 'আটঘরিয়া', 'slug' => 'atgharia'],
            ['district_id' => $pabna, 'name' => 'Bera', 'name_bn' => 'বেড়া', 'slug' => 'bera'],
            ['district_id' => $pabna, 'name' => 'Bhangura', 'name_bn' => 'ভাঙ্গুড়া', 'slug' => 'bhangura'],
            ['district_id' => $pabna, 'name' => 'Chatmohar', 'name_bn' => 'চাটমোহর', 'slug' => 'chatmohar'],
            ['district_id' => $pabna, 'name' => 'Faridpur', 'name_bn' => 'ফরিদপুর', 'slug' => 'faridpur'],
            ['district_id' => $pabna, 'name' => 'Ishwardi', 'name_bn' => 'ঈশ্বরদী', 'slug' => 'ishwardi'],
            ['district_id' => $pabna, 'name' => 'Santhia', 'name_bn' => 'সাঁথিয়া', 'slug' => 'santhia'],
            ['district_id' => $pabna, 'name' => 'Sujanagar', 'name_bn' => 'সুজানগর', 'slug' => 'sujanagar'],

            // Sirajganj
            ['district_id' => $sirajganj, 'name' => 'Sirajganj Sadar', 'name_bn' => 'সিরাজগঞ্জ সদর', 'slug' => 'sirajganj-sadar'],
            ['district_id' => $sirajganj, 'name' => 'Belkuchi', 'name_bn' => 'বেলকুচি', 'slug' => 'belkuchi'],
            ['district_id' => $sirajganj, 'name' => 'Chauhali', 'name_bn' => 'চৌহালী', 'slug' => 'chauhali'],
            ['district_id' => $sirajganj, 'name' => 'Kamarkhand', 'name_bn' => 'কামারখন্দ', 'slug' => 'kamarkhand'],
            ['district_id' => $sirajganj, 'name' => 'Kazipur', 'name_bn' => 'কাজীপুর', 'slug' => 'kazipur'],
            ['district_id' => $sirajganj, 'name' => 'Raiganj', 'name_bn' => 'রায়গঞ্জ', 'slug' => 'raiganj'],
            ['district_id' => $sirajganj, 'name' => 'Shahjadpur', 'name_bn' => 'শাহজাদপুর', 'slug' => 'shahjadpur'],
            ['district_id' => $sirajganj, 'name' => 'Tarash', 'name_bn' => 'তারাশ', 'slug' => 'tarash'],
            ['district_id' => $sirajganj, 'name' => 'Ullahpara', 'name_bn' => 'উল্লাপাড়া', 'slug' => 'ullahpara'],

            // Kishoreganj
            ['district_id' => $kishoreganj, 'name' => 'Kishoreganj Sadar', 'name_bn' => 'কিশোরগঞ্জ সদর', 'slug' => 'kishoreganj-sadar'],
            ['district_id' => $kishoreganj, 'name' => 'Austagram', 'name_bn' => 'অষ্টগ্রাম', 'slug' => 'austagram'],
            ['district_id' => $kishoreganj, 'name' => 'Bajitpur', 'name_bn' => 'বাজিতপুর', 'slug' => 'bajitpur'],
            ['district_id' => $kishoreganj, 'name' => 'Bhairab', 'name_bn' => 'ভৈরব', 'slug' => 'bhairab'],
            ['district_id' => $kishoreganj, 'name' => 'Hossainpur', 'name_bn' => 'হোসেনপুর', 'slug' => 'hossainpur'],
            ['district_id' => $kishoreganj, 'name' => 'Itna', 'name_bn' => 'ইটনা', 'slug' => 'itna'],
            ['district_id' => $kishoreganj, 'name' => 'Karimganj', 'name_bn' => 'করিমগঞ্জ', 'slug' => 'karimganj'],
            ['district_id' => $kishoreganj, 'name' => 'Katiadi', 'name_bn' => 'কটিয়াদী', 'slug' => 'katiadi'],
            ['district_id' => $kishoreganj, 'name' => 'Kuliarchar', 'name_bn' => 'কুলিয়ারচর', 'slug' => 'kuliarchar'],
            ['district_id' => $kishoreganj, 'name' => 'Mithamain', 'name_bn' => 'মিঠামইন', 'slug' => 'mithamain'],
            ['district_id' => $kishoreganj, 'name' => 'Nikli', 'name_bn' => 'নিকলী', 'slug' => 'nikli'],
            ['district_id' => $kishoreganj, 'name' => 'Pakundia', 'name_bn' => 'পাকুন্দিয়া', 'slug' => 'pakundia'],
            ['district_id' => $kishoreganj, 'name' => 'Tarail', 'name_bn' => 'তারাইল', 'slug' => 'tarail'],
        ];

        foreach ($upazilas as $upazila) {
            Upazila::create($upazila);
        }
    }
}
