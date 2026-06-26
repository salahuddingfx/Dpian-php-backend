<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Member;
use App\Models\Event;
use App\Models\Notice;
use App\Models\Committee;
use App\Models\Blog;
use App\Models\Partner;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ──
        User::firstOrCreate(
            ['email' => 'admin@practonalumni.org'],
            [
                'username' => 'admin',
                'phone' => '+8801711234567',
                'password' => 'password',
                'role' => 'superadmin',
                'is_approved' => true,
            ]
        );

        // ── Settings ──
        $generalSettings = [
            'schoolNameEn' => 'Dhuapalong Govt. Primary School',
            'schoolNameBn' => 'ধোয়াপালং সরকারি প্রাথমিক বিদ্যালয়',
            'siteTitleEn' => 'Practon Alumni Association',
            'siteTitleBn' => 'প্রাক্তন শিক্ষার্থী পরিষদ',
            'email' => 'info@practonalumni.org',
            'phone' => '+880 1711 234567',
            'addressEn' => 'Dhuapalong, Ukhia, Cox\'s Bazar, Bangladesh',
            'addressBn' => 'ধোয়াপালং, উখিয়া, কক্সবাজার, বাংলাদেশ',
        ];
        $heroSlides = [
            'slides' => [
                [
                    'titleEn' => 'Welcome to Practon Alumni Association',
                    'titleBn' => 'প্রাক্তন শিক্ষার্থী পরিষদে আপনাকে স্বাগতম',
                    'subtitleEn' => 'Connecting generations of Dhuapalong Primary School alumni.',
                    'subtitleBn' => 'ধোয়াপালং প্রাথমিক বিদ্যালয়ের সকল প্রাক্তন শিক্ষার্থীদের একত্রিত করার প্রয়াস।',
                    'btnTextEn' => 'Join Our Community',
                    'btnTextBn' => 'আমাদের সাথে যোগ দিন',
                    'image' => '',
                ],
            ],
        ];
        $settings = [
            ['key' => 'general_settings', 'value' => $generalSettings],
            ['key' => 'hero_slides', 'value' => $heroSlides],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], ['value' => $s['value']]);
        }

        // ── Events ──
        if (Event::count() === 0) {
            Event::create([
                'title' => ['en' => 'Grand Alumni Reunion 2026', 'bn' => 'বার্ষিক প্রাক্তন পুনর্মিলনী ২০২৬'],
                'description' => ['en' => 'Our grand annual reunion.', 'bn' => 'বার্ষিক পুনর্মিলনী।'],
                'date' => '2026-12-26 18:00:00',
                'location' => ['en' => 'Dhuapalong Community Hall', 'bn' => 'ধোয়াপালং কমিউনিটি হল'],
                'category' => 'reunion',
                'capacity' => 500,
                'is_featured' => true,
            ]);
            Event::create([
                'title' => ['en' => 'Eid Reunion 2026', 'bn' => 'ঈদ পুনর্মিলনী ২০২৬'],
                'description' => ['en' => 'Celebrate Eid with your school family!', 'bn' => 'আপনার স্কুল পরিবারের সাথে ঈদ উদযাপন!'],
                'date' => '2026-06-15 11:00:00',
                'location' => ['en' => 'School Premises', 'bn' => 'বিদ্যালয় প্রাঙ্গণ'],
                'category' => 'social',
                'capacity' => 200,
                'is_featured' => true,
            ]);
        }

        // ── Notices ──
        if (Notice::count() === 0) {
            Notice::create([
                'title' => ['en' => 'Registration Open — Grand Reunion 2026', 'bn' => 'রেজিস্ট্রেশন চালু — বার্ষিক পুনর্মিলনী ২০২৬'],
                'content' => ['en' => 'Registration is now open!', 'bn' => 'নিবন্ধন এখন চালু!'],
                'priority' => 'high',
                'is_sticky' => true,
                'publish_date' => '2026-05-01 00:00:00',
            ]);
            Notice::create([
                'title' => ['en' => 'Member Verification', 'bn' => 'সদস্য যাচাইকরণ'],
                'content' => ['en' => 'Complete your profile today.', 'bn' => 'আজই আপনার প্রোফাইল সম্পূর্ণ করুন।'],
                'priority' => 'medium',
                'is_sticky' => true,
                'publish_date' => '2026-05-15 00:00:00',
            ]);
        }

        // ── Committee ──
        if (Committee::count() === 0) {
            Committee::create([
                'name' => ['en' => 'Prof. Dr. Abdul Karim Chowdhury', 'bn' => 'অধ্যাপক ড. আব্দুল করিম চৌধুরী'],
                'role' => ['en' => 'Chief Advisor', 'bn' => 'প্রধান উপদেষ্টা'],
                'type' => 'advisor',
                'priority' => 1,
                'social_links' => ['email' => 'chief.advisor@practonalumni.org'],
            ]);
            Committee::create([
                'name' => ['en' => 'Engr. Md. Ashraful Islam', 'bn' => 'ইঞ্জিনিয়ার মোঃ আশরাফুল ইসলাম'],
                'role' => ['en' => 'President', 'bn' => 'সভাপতি'],
                'type' => 'president',
                'priority' => 1,
                'social_links' => ['facebook' => 'https://facebook.com'],
            ]);
            Committee::create([
                'name' => ['en' => 'Md. Salimullah', 'bn' => 'মোঃ সালিমুল্লাহ'],
                'role' => ['en' => 'General Secretary', 'bn' => 'সাধারণ সম্পাদক'],
                'type' => 'secretary',
                'priority' => 1,
                'social_links' => ['email' => 'secretary@practonalumni.org'],
            ]);
        }

        // ── Blogs ──
        if (Blog::count() === 0) {
            Blog::create([
                'title' => ['en' => 'Memories That Never Fade', 'bn' => 'যে স্মৃতি কখনো মুছে যায় না'],
                'content' => ['en' => 'The corridors of Dhuapalong hold decades of laughter.', 'bn' => 'ধোয়াপালং সরকারি প্রাথমিক বিদ্যালয়ের করিডোর।'],
                'slug' => 'memories-that-never-fade',
                'author' => 'Salah Uddin Kader',
                'category' => 'memories',
                'is_featured' => true,
            ]);
            Blog::create([
                'title' => ['en' => 'How Alumni Networks Transform Lives', 'bn' => 'কিভাবে প্রাক্তনী নেটওয়ার্ক জীবন বদলে দেয়'],
                'content' => ['en' => 'Strong alumni networks are engines of opportunity.', 'bn' => 'শক্তিশালী প্রাক্তনী নেটওয়ার্ক।'],
                'slug' => 'alumni-networks-transform',
                'author' => 'Editorial Team',
                'category' => 'news',
            ]);
        }

        // ── Partners ──
        if (Partner::count() === 0) {
            Partner::create([
                'name' => ['en' => 'Dhuapalong Union Parishad', 'bn' => 'ধোয়াপালং ইউনিয়ন পরিষদ'],
                'logo' => '',
                'type' => 'local_gov',
                'priority' => 1,
            ]);
            Partner::create([
                'name' => ['en' => 'Dpian ICT Solutions', 'bn' => 'দ্বীপান আইসিটি সলিউশনস'],
                'logo' => '',
                'type' => 'tech_partner',
                'priority' => 4,
            ]);
        }

        // ── Seed Members ──
        if (Member::count() === 0) {
            $members = [
                ['name' => ['en' => 'Md. Rafiqul Islam', 'bn' => 'মোঃ রফিকুল ইসলাম'], 'batch' => '2008', 'psc_batch' => '2003', 'blood_group' => 'B+', 'profession' => 'Software Engineer', 'current_organization' => 'BJIT Limited', 'phone' => '+880 1711 111111', 'email' => 'rafiq.seed@example.com', 'gender' => 'Male', 'is_approved' => true, 'slug' => 'rafiqul-islam'],
                ['name' => ['en' => 'Nusrat Jahan', 'bn' => 'নুসরাত জাহান'], 'batch' => '2009', 'psc_batch' => '2004', 'blood_group' => 'A+', 'profession' => 'Doctor', 'current_organization' => "Cox's Bazar Medical College", 'phone' => '+880 1722 222222', 'email' => 'nusrat.seed@example.com', 'gender' => 'Female', 'is_approved' => true, 'slug' => 'nusrat-jahan'],
                ['name' => ['en' => 'Salah Uddin Kader', 'bn' => 'সালাহ উদ্দিন কাদের'], 'batch' => '2013', 'psc_batch' => '2008', 'blood_group' => 'AB-', 'profession' => 'Full Stack Developer', 'current_organization' => 'Dpian Tech', 'phone' => '+880 1799 999999', 'email' => 'salah.seed@example.com', 'gender' => 'Male', 'is_approved' => true, 'slug' => 'salah-uddin-kader'],
                ['name' => ['en' => 'Md. Jubayer Ahmed', 'bn' => 'মোঃ জুবায়ের আহমেদ'], 'batch' => '2011', 'psc_batch' => '2006', 'blood_group' => 'B-', 'profession' => 'Businessman', 'current_organization' => 'Ahmed Trading Co.', 'phone' => '+880 1755 555555', 'email' => 'jubayer.seed@example.com', 'gender' => 'Male', 'is_approved' => true, 'slug' => 'jubayer-ahmed'],
                ['name' => ['en' => 'Md. Sohel Rana', 'bn' => 'মোঃ সোহেল রানা'], 'batch' => '2006', 'psc_batch' => '2001', 'blood_group' => 'A-', 'profession' => 'Banker', 'current_organization' => 'Dutch Bangla Bank', 'phone' => '+880 1766 666666', 'email' => 'sohel.seed@example.com', 'gender' => 'Male', 'is_approved' => true, 'slug' => 'sohel-rana'],
            ];

            foreach ($members as $m) {
                Member::create($m);
            }
        }

        echo "Seed completed successfully!\n";
    }
}
