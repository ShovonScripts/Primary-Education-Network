<?php

namespace Database\Seeders;

use App\Enums\Designation;
use App\Enums\Gender;
use App\Enums\OpinionStatus;
use App\Models\Division;
use App\Models\Event;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Models\Role;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DivisionSeeder::class,
            DistrictSeeder::class,
            UpazilaSeeder::class,
            RolePermissionSeeder::class,
            OpinionCategorySeeder::class,
            ResourceCategorySeeder::class,
            PageSettingSeeder::class,
            SettingsSeeder::class,
            SeoMetadataSeeder::class,
        ]);

        $adminRole = Role::where('name', 'admin')->first();
        $memberRole = Role::where('name', 'member')->first();
        $dhaka = Division::where('slug', 'dhaka')->first();

        // Admin user
        $adminDistrict = \App\Models\District::where('division_id', $dhaka->id)->first();
        $adminUpazila = \App\Models\Upazila::where('district_id', $adminDistrict?->id)->first();

        $admin = User::factory()->create([
            'name' => 'প্রশাসক',
            'email' => 'admin@pen.gov.bd',
            'password' => Hash::make('password'),
            'mobile' => '01711111111',
            'gender' => Gender::Male->value,
            'designation' => Designation::UpazilaEducationOfficer->value,
            'school' => 'প্রাথমিক শিক্ষা নেটওয়ার্ক',
            'division_id' => $dhaka->id,
            'district_id' => $adminDistrict?->id,
            'upazila_id' => $adminUpazila?->id,
            'status' => 'active',
        ]);
        $admin->roles()->attach($adminRole->id);

        TeacherProfile::create([
            'user_id' => $admin->id,
            'employee_id' => 'ADM-001',
            'experience_years' => 15,
            'is_featured' => true,
        ]);

        // Demo teachers
        $teachers = [
            ['name' => 'শিক্ষক মোহাম্মদ আলী', 'email' => 'mohammad.ali@pen.gov.bd', 'mobile' => '01712223344', 'gender' => Gender::Male, 'designation' => Designation::AssistantTeacher, 'bio' => 'প্রাথমিক শিক্ষার মানোন্নয়ন নিয়ে লেখালেখি করি। ১০ বছরের শিক্ষকতা অভিজ্ঞতা।'],
            ['name' => 'ফাতিমা বেগম', 'email' => 'fatima.begum@pen.gov.bd', 'mobile' => '01712223345', 'gender' => Gender::Female, 'designation' => Designation::AssistantTeacher, 'bio' => 'শিশু শিক্ষা নিয়ে আগ্রহী। ৮ বছরের শিক্ষকতা অভিজ্ঞতা।'],
            ['name' => 'করিম মিয়া', 'email' => 'karim.mia@pen.gov.bd', 'mobile' => '01712223346', 'gender' => Gender::Male, 'designation' => Designation::HeadTeacher, 'bio' => 'প্রধান শিক্ষক হিসেবে ১২ বছর। শিক্ষা প্রশাসন ও ব্যবস্থাপনায় দক্ষ।'],
            ['name' => 'শামীমা বেগম', 'email' => 'shamima.begum@pen.gov.bd', 'mobile' => '01712223347', 'gender' => Gender::Female, 'designation' => Designation::AssistantTeacher, 'bio' => 'শিক্ষার্থীদের মানসিক স্বাস্থ্য ও সৃজনশীল শিক্ষা নিয়ে কাজ করছি।'],
            ['name' => 'আয়েশা খাতুন', 'email' => 'ayesha.khatun@pen.gov.bd', 'mobile' => '01712223348', 'gender' => Gender::Female, 'designation' => Designation::Lecturer, 'bio' => 'প্রভাষক হিসেবে ৫ বছর। প্রযুক্তি নির্ভর শিক্ষায় আগ্রহী।'],
            ['name' => 'রহিমা আক্তার', 'email' => 'rahima.akter@pen.gov.bd', 'mobile' => '01712223349', 'gender' => Gender::Female, 'designation' => Designation::AssistantTeacher, 'bio' => 'গ্রামীণ এলাকায় শিক্ষার প্রসারে কাজ করছি।'],
        ];

        $categories = OpinionCategory::all();
        $districts = \App\Models\District::where('division_id', $dhaka->id)->get();

        $upazilas = \App\Models\Upazila::whereIn('district_id', $districts->pluck('id'))->get();

        foreach ($teachers as $i => $teacherData) {
            $user = User::factory()->create([
                'name' => $teacherData['name'],
                'email' => $teacherData['email'],
                'password' => Hash::make('password'),
                'mobile' => $teacherData['mobile'],
                'gender' => $teacherData['gender']->value,
                'designation' => $teacherData['designation']->value,
                'school' => 'সরকারি প্রাথমিক বিদ্যালয়',
                'bio' => $teacherData['bio'],
                'division_id' => $dhaka->id,
                'district_id' => $districts->random()->id,
                'upazila_id' => $upazilas->random()->id,
                'status' => 'active',
            ]);
            $user->roles()->attach($memberRole->id);

            TeacherProfile::factory()->create([
                'user_id' => $user->id,
                'experience_years' => rand(3, 20),
                'is_featured' => $i < 4,
            ]);
        }

        // Opinions
        $allUsers = User::where('email', '!=', 'admin@pen.gov.bd')->get();
        $opinionTitles = [
            ['title' => 'প্রাথমিক শিক্ষার গুণগত মান উন্নয়নে করণীয়', 'summary' => 'প্রাথমিক শিক্ষার মানোন্নয়নে শিক্ষক-শিক্ষার্থী অনুপাত কমানো, শিক্ষক প্রশিক্ষণ ও আধুনিক পাঠ্যক্রমের প্রয়োজনীয়তা নিয়ে বিস্তারিত আলোচনা।'],
            ['title' => 'শ্রেণীকক্ষে প্রযুক্তির ব্যবহার: একটি পর্যালোচনা', 'summary' => 'ডিজিটাল প্রযুক্তি কীভাবে শ্রেণীকক্ষের শিক্ষাদানকে আরও কার্যকর করতে পারে তা নিয়ে বিশ্লেষণ।'],
            ['title' => 'শিক্ষার্থীদের মূল্যায়ন পদ্ধতি: বর্তমান অবস্থা ও ভবিষ্যৎ', 'summary' => 'বর্তমান মূল্যায়ন পদ্ধতির সীমাবদ্ধতা এবং বিকল্প পদ্ধতি সম্পর্কে একটি বিশ্লেষণধর্মী মতামত।'],
            ['title' => 'শিক্ষক প্রশিক্ষণ কর্মসূচির কার্যকারিতা', 'summary' => 'বিদ্যমান শিক্ষক প্রশিক্ষণ কর্মসূচিগুলো কতটা কার্যকর এবং কীভাবে আরও উন্নত করা যায়।'],
            ['title' => 'গ্রামীণ এলাকায় শিক্ষার প্রসার: সমস্যা ও সম্ভাবনা', 'summary' => 'গ্রামীণ এলাকায় শিক্ষার প্রসারে বিদ্যমান বাধাগুলো এবং সেগুলো অতিক্রমের কৌশল।'],
            ['title' => 'প্রাক-প্রাথমিক শিক্ষার গুরুত্ব ও প্রয়োজনীয়তা', 'summary' => 'প্রাক-প্রাথমিক শিক্ষার গুরুত্ব ও এর প্রসারে করণীয় সম্পর্কে শিক্ষকদের দৃষ্টিভঙ্গি।'],
            ['title' => 'শ্রেণীকক্ষ ব্যবস্থাপনার আধুনিক কৌশল', 'summary' => 'আধুনিক শ্রেণীকক্ষ ব্যবস্থাপনার বিভিন্ন কৌশল ও তাদের কার্যকারিতা নিয়ে আলোচনা।'],
            ['title' => 'বাংলাদেশের প্রাথমিক শিক্ষা: চ্যালেঞ্জ ও সম্ভাবনা', 'summary' => 'বাংলাদেশের প্রাথমিক শিক্ষার বর্তমান চ্যালেঞ্জ ও ভবিষ্যৎ সম্ভাবনা নিয়ে বিস্তারিত বিশ্লেষণ।'],
            ['title' => 'ডিজিটাল কন্টেন্ট তৈরিতে শিক্ষকদের দক্ষতা বাড়ানোর উপায়', 'summary' => 'শিক্ষকদের ডিজিটাল কন্টেন্ট তৈরি ও ব্যবহারের দক্ষতা বাড়ানোর বিভিন্ন উপায় নিয়ে আলোচনা।'],
            ['title' => 'শিক্ষার্থীদের মানসিক স্বাস্থ্য: শিক্ষকদের করণীয়', 'summary' => 'শিক্ষার্থীদের মানসিক স্বাস্থ্য সুরক্ষায় শিক্ষকদের ভূমিকা ও করণীয় সম্পর্কে মতামত।'],
            ['title' => 'সৃজনশীল পাঠ পরিকল্পনা তৈরির কৌশল', 'summary' => 'শিক্ষার্থীদের জন্য সৃজনশীল ও কার্যকর পাঠ পরিকল্পনা তৈরির বিভিন্ন কৌশল নিয়ে আলোচনা।'],
            ['title' => 'শিক্ষা ব্যবস্থায় অভিভাবকদের সম্পৃক্ততা বৃদ্ধির উপায়', 'summary' => 'শিক্ষা ব্যবস্থায় অভিভাবকদের সক্রিয় অংশগ্রহণ নিশ্চিত করার বিভিন্ন উপায় নিয়ে মতামত।'],
        ];

        $statuses = [OpinionStatus::Published, OpinionStatus::Published, OpinionStatus::Published, OpinionStatus::Published, OpinionStatus::Pending, OpinionStatus::Approved, OpinionStatus::Rejected, OpinionStatus::Draft];

        foreach ($opinionTitles as $i => $data) {
            $user = $allUsers->random();
            $category = $categories->random();
            $status = $statuses[$i % count($statuses)];

            Opinion::factory()->create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $data['title'],
                'summary' => $data['summary'],
                'content' => "<p>" . fake()->paragraph(15) . "</p><p>" . fake()->paragraph(20) . "</p><p>" . fake()->paragraph(18) . "</p><p>" . fake()->paragraph(22) . "</p>",
                'reading_time' => rand(5, 12),
                'view_count' => $status === OpinionStatus::Published ? rand(50, 1500) : 0,
                'is_featured' => $i < 2,
                'is_on_homepage' => $i < 3,
                'status' => $status->value,
                'submitted_at' => in_array($status, [OpinionStatus::Pending, OpinionStatus::Approved, OpinionStatus::Published, OpinionStatus::Rejected]) ? now()->subDays(rand(1, 30)) : null,
                'published_at' => $status === OpinionStatus::Published ? now()->subDays(rand(0, 15)) : null,
            ]);
        }

        // Demo events
        $organizers = User::where('email', '!=', 'admin@pen.gov.bd')->get();
        $events = [
            ['title' => 'বার্ষিক শিক্ষক সম্মেলন ২০২৬', 'location' => 'ঢাকা', 'type' => 'conference', 'category' => 'academic', 'desc' => 'সারাদেশের শিক্ষকদের নিয়ে বার্ষিক সম্মেলন। থাকছে কর্মশালা, সেমিনার ও নেটওয়ার্কিং।'],
            ['title' => 'শ্রেণিকক্ষে প্রযুক্তি: ওয়েবিনার', 'location' => 'জুম অনলাইন', 'type' => 'seminar', 'category' => 'academic', 'desc' => 'আধুনিক শিক্ষণ প্রযুক্তি নিয়ে বিশেষজ্ঞদের সাথে অনলাইন ওয়েবিনার। অংশগ্রহণ বিনামূল্যে।'],
            ['title' => 'শিক্ষক-অভিভাবক মতবিনিময় সভা', 'location' => 'চট্টগ্রাম', 'type' => 'meeting', 'category' => 'administrative', 'desc' => 'শিক্ষক ও অভিভাবকদের মধ্যে সেতুবন্ধন তৈরি এবং শিক্ষার্থীদের অগ্রগতি নিয়ে আলোচনা।'],
            ['title' => 'প্রাথমিক শিক্ষা কর্মশালা', 'location' => 'রাজশাহী', 'type' => 'workshop', 'category' => 'academic', 'desc' => 'প্রাথমিক শিক্ষার মানোন্নয়নে ব্যবহারিক কর্মশালা। অংশগ্রহণকারীরা হাতে-কলমে প্রশিক্ষণ পাবেন।'],
            ['title' => 'ক্রীড়া ও সাংস্কৃতিক প্রতিযোগিতা', 'location' => 'খুলনা', 'type' => 'training', 'category' => 'sports', 'desc' => 'শিক্ষার্থীদের জন্য ক্রীড়া ও সাংস্কৃতিক প্রতিযোগিতার আয়োজন। অংশগ্রহণের জন্য রেজিস্ট্রেশন আবশ্যক।'],
        ];

        foreach ($events as $i => $data) {
            $start = now()->addDays(rand(3, 45))->setTime(rand(9, 16), 0, 0);
            Event::factory()->published()->create([
                'user_id' => $organizers->random()->id,
                'title' => $data['title'],
                'description' => $data['desc'],
                'location' => $data['location'],
                'event_type' => $data['type'],
                'event_category' => $data['category'],
                'start_date' => $start,
                'end_date' => (clone $start)->addHours(rand(2, 6)),
            ]);
        }
    }
}
