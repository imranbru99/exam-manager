<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ExamManagerRecord;
use App\Models\ExamManagerParty;
use App\Models\ExamManagerCash;
use App\Models\ExamManagerCrew;
use App\Models\ExamManagerSupply;
use App\Models\ExamManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Timberandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000346',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@exam-manager.test'],
            [
                'name' => 'Omar Qureshi Timberandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000003461',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@exam-manager.test'],
            [
                'name' => 'Layla Haddad Timberandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000003462',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timberandco',
            'legal_name' => 'Timberandco Exam Manager',
            'tagline' => 'Exam Manager in Istanbul',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '446 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000346',
            'company_email' => 'hello@exam-manager.test',
            'whatsapp' => '9000000346',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'TIMB-0346',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ExamManagerRecord::query()->updateOrCreate(
            ['student_code' => 'Exam Manager record 1 · Omar Qureshi Timberandco · Timberandco'],
            [
                'student_code' => 'Exam Manager record 1 · Omar Qureshi Timberandco · Timberandco',
                'course_name' => 'Omar Qureshi Timberandco',
                'fee_balance' => 1814.00,
                'quantity_count' => 78,
                'external_ref' => 'Istanbul External reference 1',
                'condition_note' => 'Exam Manager record 1 · Omar Qureshi Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1814.00 TRY. It belongs on the Exam Manager book and is not reused by another application.'
            ]
        );
        ExamManagerRecord::query()->updateOrCreate(
            ['student_code' => 'Exam Manager record 2 · Layla Haddad Timberandco · Timberandco'],
            [
                'student_code' => 'Exam Manager record 2 · Layla Haddad Timberandco · Timberandco',
                'course_name' => 'Layla Haddad Timberandco',
                'fee_balance' => 1838.00,
                'quantity_count' => 83,
                'external_ref' => 'Istanbul External reference 2',
                'condition_note' => 'Exam Manager record 2 · Layla Haddad Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1838.00 TRY. It belongs on the Exam Manager book and is not reused by another application.'
            ]
        );
        ExamManagerRecord::query()->updateOrCreate(
            ['student_code' => 'Exam Manager record 3 · Hassan Qureshi Timberandco · Timberandco'],
            [
                'student_code' => 'Exam Manager record 3 · Hassan Qureshi Timberandco · Timberandco',
                'course_name' => 'Hassan Qureshi Timberandco',
                'fee_balance' => 1862.00,
                'quantity_count' => 88,
                'external_ref' => 'Istanbul External reference 3',
                'condition_note' => 'Exam Manager record 3 · Hassan Qureshi Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1862.00 TRY. It belongs on the Exam Manager book and is not reused by another application.'
            ]
        );
        ExamManagerRecord::query()->updateOrCreate(
            ['student_code' => 'Exam Manager record 4 · Yara Haddad Timberandco · Timberandco'],
            [
                'student_code' => 'Exam Manager record 4 · Yara Haddad Timberandco · Timberandco',
                'course_name' => 'Yara Haddad Timberandco',
                'fee_balance' => 1886.00,
                'quantity_count' => 3,
                'external_ref' => 'Istanbul External reference 4',
                'condition_note' => 'Exam Manager record 4 · Yara Haddad Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1886.00 TRY. It belongs on the Exam Manager book and is not reused by another application.'
            ]
        );
        ExamManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Exam Manager party 1 · Karim Qureshi Timberandco · Timberandco'],
            [
                'learner_name' => 'Exam Manager party 1 · Karim Qureshi Timberandco · Timberandco',
                'guardian_name' => 'Karim Qureshi Timberandco',
                'attendance_pct' => 78,
                'enrolled_on' => '2026-12-23',
                'account_name' => 'Karim Qureshi Timberandco',
                'window_end' => '2026-12-23 08:15:00'
            ]
        );
        ExamManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Exam Manager party 2 · Hiba Haddad Timberandco · Timberandco'],
            [
                'learner_name' => 'Exam Manager party 2 · Hiba Haddad Timberandco · Timberandco',
                'guardian_name' => 'Hiba Haddad Timberandco',
                'attendance_pct' => 83,
                'enrolled_on' => '2026-12-24',
                'account_name' => 'Hiba Haddad Timberandco',
                'window_end' => '2026-12-24 09:15:00'
            ]
        );
        ExamManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Exam Manager party 3 · Samir Qureshi Timberandco · Timberandco'],
            [
                'learner_name' => 'Exam Manager party 3 · Samir Qureshi Timberandco · Timberandco',
                'guardian_name' => 'Samir Qureshi Timberandco',
                'attendance_pct' => 88,
                'enrolled_on' => '2026-12-25',
                'account_name' => 'Samir Qureshi Timberandco',
                'window_end' => '2026-12-25 10:15:00'
            ]
        );
        ExamManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Exam Manager party 4 · Dina Haddad Timberandco · Timberandco'],
            [
                'learner_name' => 'Exam Manager party 4 · Dina Haddad Timberandco · Timberandco',
                'guardian_name' => 'Dina Haddad Timberandco',
                'attendance_pct' => 3,
                'enrolled_on' => '2026-12-26',
                'account_name' => 'Dina Haddad Timberandco',
                'window_end' => '2026-12-26 11:15:00'
            ]
        );
        ExamManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Exam Manager cash 1 · Rashid Qureshi Timberandco · Timberandco'],
            [
                'currency_code' => 'Exam Manager cash 1 · Rashid Qureshi Timberandco · Timberandco',
                'late_fee' => 1836.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-23',
                'paid_amount' => 1836.00,
                'money_state' => 'draft'
            ]
        );
        ExamManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Exam Manager cash 2 · Salma Haddad Timberandco · Timberandco'],
            [
                'currency_code' => 'Exam Manager cash 2 · Salma Haddad Timberandco · Timberandco',
                'late_fee' => 1860.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-24',
                'paid_amount' => 1860.00,
                'money_state' => 'sent'
            ]
        );
        ExamManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Exam Manager cash 3 · Farid Qureshi Timberandco · Timberandco'],
            [
                'currency_code' => 'Exam Manager cash 3 · Farid Qureshi Timberandco · Timberandco',
                'late_fee' => 1884.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-25',
                'paid_amount' => 1884.00,
                'money_state' => 'partial'
            ]
        );
        ExamManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Exam Manager cash 4 · Amira Haddad Timberandco · Timberandco'],
            [
                'currency_code' => 'Exam Manager cash 4 · Amira Haddad Timberandco · Timberandco',
                'late_fee' => 1908.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-26',
                'paid_amount' => 1908.00,
                'money_state' => 'paid'
            ]
        );
        ExamManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Exam Manager crew 1 · Omar Qureshi Timberandco · Timberandco'],
            [
                'station_name' => 'Exam Manager crew 1 · Omar Qureshi Timberandco · Timberandco',
                'review_on' => '2026-12-23',
                'overtime_ok' => true,
                'badge_code' => 'Istanbul Badge 1',
                'language_name' => 'Omar Qureshi Timberandco',
                'shift_name' => 'open'
            ]
        );
        ExamManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Exam Manager crew 2 · Layla Haddad Timberandco · Timberandco'],
            [
                'station_name' => 'Exam Manager crew 2 · Layla Haddad Timberandco · Timberandco',
                'review_on' => '2026-12-24',
                'overtime_ok' => false,
                'badge_code' => 'Istanbul Badge 2',
                'language_name' => 'Layla Haddad Timberandco',
                'shift_name' => 'mid'
            ]
        );
        ExamManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Exam Manager crew 3 · Hassan Qureshi Timberandco · Timberandco'],
            [
                'station_name' => 'Exam Manager crew 3 · Hassan Qureshi Timberandco · Timberandco',
                'review_on' => '2026-12-25',
                'overtime_ok' => true,
                'badge_code' => 'Istanbul Badge 3',
                'language_name' => 'Hassan Qureshi Timberandco',
                'shift_name' => 'close'
            ]
        );
        ExamManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Exam Manager crew 4 · Yara Haddad Timberandco · Timberandco'],
            [
                'station_name' => 'Exam Manager crew 4 · Yara Haddad Timberandco · Timberandco',
                'review_on' => '2026-12-26',
                'overtime_ok' => false,
                'badge_code' => 'Istanbul Badge 4',
                'language_name' => 'Yara Haddad Timberandco',
                'shift_name' => 'night'
            ]
        );
        ExamManagerSupply::query()->updateOrCreate(
            ['tax_number' => 'Exam Manager supply 1 · Karim Qureshi Timberandco · Timberandco'],
            [
                'tax_number' => 'Exam Manager supply 1 · Karim Qureshi Timberandco · Timberandco',
                'pack_qty' => 78,
                'last_cost' => 1858.00,
                'lead_days' => 78,
                'min_order' => 78,
                'supply_note' => 'Exam Manager supply 1 · Karim Qureshi Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1858.00 TRY. It belongs on the Suppliers · Exam Manager book and is not reused by another application.'
            ]
        );
        ExamManagerSupply::query()->updateOrCreate(
            ['tax_number' => 'Exam Manager supply 2 · Hiba Haddad Timberandco · Timberandco'],
            [
                'tax_number' => 'Exam Manager supply 2 · Hiba Haddad Timberandco · Timberandco',
                'pack_qty' => 83,
                'last_cost' => 1882.00,
                'lead_days' => 83,
                'min_order' => 83,
                'supply_note' => 'Exam Manager supply 2 · Hiba Haddad Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1882.00 TRY. It belongs on the Suppliers · Exam Manager book and is not reused by another application.'
            ]
        );
        ExamManagerSupply::query()->updateOrCreate(
            ['tax_number' => 'Exam Manager supply 3 · Samir Qureshi Timberandco · Timberandco'],
            [
                'tax_number' => 'Exam Manager supply 3 · Samir Qureshi Timberandco · Timberandco',
                'pack_qty' => 88,
                'last_cost' => 1906.00,
                'lead_days' => 88,
                'min_order' => 88,
                'supply_note' => 'Exam Manager supply 3 · Samir Qureshi Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1906.00 TRY. It belongs on the Suppliers · Exam Manager book and is not reused by another application.'
            ]
        );
        ExamManagerSupply::query()->updateOrCreate(
            ['tax_number' => 'Exam Manager supply 4 · Dina Haddad Timberandco · Timberandco'],
            [
                'tax_number' => 'Exam Manager supply 4 · Dina Haddad Timberandco · Timberandco',
                'pack_qty' => 3,
                'last_cost' => 1930.00,
                'lead_days' => 3,
                'min_order' => 3,
                'supply_note' => 'Exam Manager supply 4 · Dina Haddad Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1930.00 TRY. It belongs on the Suppliers · Exam Manager book and is not reused by another application.'
            ]
        );
        ExamManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Exam Manager diary 1 · Rashid Qureshi Timberandco · Timberandco'],
            [
                'owner_name' => 'Exam Manager diary 1 · Rashid Qureshi Timberandco · Timberandco',
                'location_name' => 'Rashid Qureshi Timberandco',
                'entry_body' => 'Exam Manager diary 1 · Rashid Qureshi Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1869.00 TRY. It belongs on the Diary · Timberandco book and is not reused by another application.',
                'witness_name' => 'Rashid Qureshi Timberandco',
                'attachment_ref' => 'Istanbul File reference 1',
                'next_step' => 'Istanbul Next step 1'
            ]
        );
        ExamManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Exam Manager diary 2 · Salma Haddad Timberandco · Timberandco'],
            [
                'owner_name' => 'Exam Manager diary 2 · Salma Haddad Timberandco · Timberandco',
                'location_name' => 'Salma Haddad Timberandco',
                'entry_body' => 'Exam Manager diary 2 · Salma Haddad Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1893.00 TRY. It belongs on the Diary · Timberandco book and is not reused by another application.',
                'witness_name' => 'Salma Haddad Timberandco',
                'attachment_ref' => 'Istanbul File reference 2',
                'next_step' => 'Istanbul Next step 2'
            ]
        );
        ExamManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Exam Manager diary 3 · Farid Qureshi Timberandco · Timberandco'],
            [
                'owner_name' => 'Exam Manager diary 3 · Farid Qureshi Timberandco · Timberandco',
                'location_name' => 'Farid Qureshi Timberandco',
                'entry_body' => 'Exam Manager diary 3 · Farid Qureshi Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1917.00 TRY. It belongs on the Diary · Timberandco book and is not reused by another application.',
                'witness_name' => 'Farid Qureshi Timberandco',
                'attachment_ref' => 'Istanbul File reference 3',
                'next_step' => 'Istanbul Next step 3'
            ]
        );
        ExamManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Exam Manager diary 4 · Amira Haddad Timberandco · Timberandco'],
            [
                'owner_name' => 'Exam Manager diary 4 · Amira Haddad Timberandco · Timberandco',
                'location_name' => 'Amira Haddad Timberandco',
                'entry_body' => 'Exam Manager diary 4 · Amira Haddad Timberandco · Timberandco is a education row for Timberandco in Istanbul, Turkey. The amount on this row is 1941.00 TRY. It belongs on the Diary · Timberandco book and is not reused by another application.',
                'witness_name' => 'Amira Haddad Timberandco',
                'attachment_ref' => 'Istanbul File reference 4',
                'next_step' => 'Istanbul Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'exam-manager-open'],
            [
                'title' => 'How Timberandco opens Exam Manager',
                'excerpt' => 'In Istanbul, Timberandco runs Exam Manager as the daily book of the campus, from the first quote to the paid invoice.',
                'body' => 'Timberandco in Istanbul runs Exam Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'exam-manager-monday'],
            [
                'title' => 'Exam Manager Monday checklist',
                'category' => 'education',
                'body' => 'Open Exam Manager, then Money · Timberandco, then Diary · Timberandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
