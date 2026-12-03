<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DaycareManagerRecord;
use App\Models\DaycareManagerParty;
use App\Models\DaycareManagerCash;
use App\Models\DaycareManagerCrew;
use App\Models\DaycareManagerSupply;
use App\Models\DaycareManagerDiary;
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
                'name' => 'Quiethall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000865',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@daycare-manager.test'],
            [
                'name' => 'Hana Tan Quiethall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000008651',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@daycare-manager.test'],
            [
                'name' => 'Kenji Pham Quiethall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000008652',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quiethall',
            'legal_name' => 'Quiethall Daycare Manager',
            'tagline' => 'Daycare Manager in Shanghai',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '965 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000865',
            'company_email' => 'hello@daycare-manager.test',
            'whatsapp' => '8600000865',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'QUIE-0865',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DaycareManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Daycare Manager record 1 · Hana Tan Quiethall · Quiethall'],
            [
                'job_title' => 'Daycare Manager record 1 · Hana Tan Quiethall · Quiethall',
                'booked_for' => '2026-12-02 08:15:00',
                'charge_amt' => 2075.00,
                'finished' => true,
                'opened_on' => '2026-12-02',
                'quantity_count' => 57
            ]
        );
        DaycareManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Daycare Manager record 2 · Kenji Pham Quiethall · Quiethall'],
            [
                'job_title' => 'Daycare Manager record 2 · Kenji Pham Quiethall · Quiethall',
                'booked_for' => '2026-12-03 09:15:00',
                'charge_amt' => 2099.00,
                'finished' => false,
                'opened_on' => '2026-12-03',
                'quantity_count' => 62
            ]
        );
        DaycareManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Daycare Manager record 3 · Mei Tan Quiethall · Quiethall'],
            [
                'job_title' => 'Daycare Manager record 3 · Mei Tan Quiethall · Quiethall',
                'booked_for' => '2026-12-04 10:15:00',
                'charge_amt' => 2123.00,
                'finished' => true,
                'opened_on' => '2026-12-04',
                'quantity_count' => 67
            ]
        );
        DaycareManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Daycare Manager record 4 · Sora Pham Quiethall · Quiethall'],
            [
                'job_title' => 'Daycare Manager record 4 · Sora Pham Quiethall · Quiethall',
                'booked_for' => '2026-12-05 11:15:00',
                'charge_amt' => 2147.00,
                'finished' => false,
                'opened_on' => '2026-12-05',
                'quantity_count' => 72
            ]
        );
        DaycareManagerParty::query()->updateOrCreate(
            ['account_name' => 'Daycare Manager party 1 · Minh Tan Quiethall · Quiethall'],
            [
                'account_name' => 'Daycare Manager party 1 · Minh Tan Quiethall · Quiethall',
                'contact_name' => 'Minh Tan Quiethall',
                'window_start' => '2026-12-02 08:15:00',
                'external_ref' => 'Shanghai External reference 1',
                'source_name' => 'Minh Tan Quiethall',
                'sequence_no' => 57
            ]
        );
        DaycareManagerParty::query()->updateOrCreate(
            ['account_name' => 'Daycare Manager party 2 · Aya Pham Quiethall · Quiethall'],
            [
                'account_name' => 'Daycare Manager party 2 · Aya Pham Quiethall · Quiethall',
                'contact_name' => 'Aya Pham Quiethall',
                'window_start' => '2026-12-03 09:15:00',
                'external_ref' => 'Shanghai External reference 2',
                'source_name' => 'Aya Pham Quiethall',
                'sequence_no' => 62
            ]
        );
        DaycareManagerParty::query()->updateOrCreate(
            ['account_name' => 'Daycare Manager party 3 · Wei Tan Quiethall · Quiethall'],
            [
                'account_name' => 'Daycare Manager party 3 · Wei Tan Quiethall · Quiethall',
                'contact_name' => 'Wei Tan Quiethall',
                'window_start' => '2026-12-04 10:15:00',
                'external_ref' => 'Shanghai External reference 3',
                'source_name' => 'Wei Tan Quiethall',
                'sequence_no' => 67
            ]
        );
        DaycareManagerParty::query()->updateOrCreate(
            ['account_name' => 'Daycare Manager party 4 · Haruto Pham Quiethall · Quiethall'],
            [
                'account_name' => 'Daycare Manager party 4 · Haruto Pham Quiethall · Quiethall',
                'contact_name' => 'Haruto Pham Quiethall',
                'window_start' => '2026-12-05 11:15:00',
                'external_ref' => 'Shanghai External reference 4',
                'source_name' => 'Haruto Pham Quiethall',
                'sequence_no' => 72
            ]
        );
        DaycareManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Daycare Manager cash 1 · Linh Tan Quiethall · Quiethall'],
            [
                'reference_code' => 'Daycare Manager cash 1 · Linh Tan Quiethall · Quiethall',
                'late_fee' => 2097.00,
                'approved_flag' => true,
                'money_note' => 'Daycare Manager cash 1 · Linh Tan Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2097.00 CNY. It belongs on the Money · Quiethall book and is not reused by another application.',
                'due_on' => '2026-12-02',
                'paid_amount' => 2097.00
            ]
        );
        DaycareManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Daycare Manager cash 2 · Jiwoo Pham Quiethall · Quiethall'],
            [
                'reference_code' => 'Daycare Manager cash 2 · Jiwoo Pham Quiethall · Quiethall',
                'late_fee' => 2121.00,
                'approved_flag' => false,
                'money_note' => 'Daycare Manager cash 2 · Jiwoo Pham Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2121.00 CNY. It belongs on the Money · Quiethall book and is not reused by another application.',
                'due_on' => '2026-12-03',
                'paid_amount' => 2121.00
            ]
        );
        DaycareManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Daycare Manager cash 3 · An Tan Quiethall · Quiethall'],
            [
                'reference_code' => 'Daycare Manager cash 3 · An Tan Quiethall · Quiethall',
                'late_fee' => 2145.00,
                'approved_flag' => true,
                'money_note' => 'Daycare Manager cash 3 · An Tan Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2145.00 CNY. It belongs on the Money · Quiethall book and is not reused by another application.',
                'due_on' => '2026-12-04',
                'paid_amount' => 2145.00
            ]
        );
        DaycareManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Daycare Manager cash 4 · Riku Pham Quiethall · Quiethall'],
            [
                'reference_code' => 'Daycare Manager cash 4 · Riku Pham Quiethall · Quiethall',
                'late_fee' => 2169.00,
                'approved_flag' => false,
                'money_note' => 'Daycare Manager cash 4 · Riku Pham Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2169.00 CNY. It belongs on the Money · Quiethall book and is not reused by another application.',
                'due_on' => '2026-12-05',
                'paid_amount' => 2169.00
            ]
        );
        DaycareManagerCrew::query()->updateOrCreate(
            ['skill_name' => 'Daycare Manager crew 1 · Hana Tan Quiethall · Quiethall'],
            [
                'skill_name' => 'Daycare Manager crew 1 · Hana Tan Quiethall · Quiethall',
                'overtime_ok' => true,
                'badge_code' => 'Shanghai Badge 1',
                'crew_note' => 'Daycare Manager crew 1 · Hana Tan Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2108.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'emergency_name' => 'Hana Tan Quiethall',
                'hourly_rate' => 2108.00
            ]
        );
        DaycareManagerCrew::query()->updateOrCreate(
            ['skill_name' => 'Daycare Manager crew 2 · Kenji Pham Quiethall · Quiethall'],
            [
                'skill_name' => 'Daycare Manager crew 2 · Kenji Pham Quiethall · Quiethall',
                'overtime_ok' => false,
                'badge_code' => 'Shanghai Badge 2',
                'crew_note' => 'Daycare Manager crew 2 · Kenji Pham Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2132.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'emergency_name' => 'Kenji Pham Quiethall',
                'hourly_rate' => 2132.00
            ]
        );
        DaycareManagerCrew::query()->updateOrCreate(
            ['skill_name' => 'Daycare Manager crew 3 · Mei Tan Quiethall · Quiethall'],
            [
                'skill_name' => 'Daycare Manager crew 3 · Mei Tan Quiethall · Quiethall',
                'overtime_ok' => true,
                'badge_code' => 'Shanghai Badge 3',
                'crew_note' => 'Daycare Manager crew 3 · Mei Tan Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2156.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'emergency_name' => 'Mei Tan Quiethall',
                'hourly_rate' => 2156.00
            ]
        );
        DaycareManagerCrew::query()->updateOrCreate(
            ['skill_name' => 'Daycare Manager crew 4 · Sora Pham Quiethall · Quiethall'],
            [
                'skill_name' => 'Daycare Manager crew 4 · Sora Pham Quiethall · Quiethall',
                'overtime_ok' => false,
                'badge_code' => 'Shanghai Badge 4',
                'crew_note' => 'Daycare Manager crew 4 · Sora Pham Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2180.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'emergency_name' => 'Sora Pham Quiethall',
                'hourly_rate' => 2180.00
            ]
        );
        DaycareManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Daycare Manager supply 1 · Minh Tan Quiethall · Quiethall'],
            [
                'warehouse_name' => 'Daycare Manager supply 1 · Minh Tan Quiethall · Quiethall',
                'last_cost' => 2119.00,
                'lead_days' => 57,
                'preferred' => true,
                'contract_until' => '2026-12-02',
                'quality_ok' => true
            ]
        );
        DaycareManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Daycare Manager supply 2 · Aya Pham Quiethall · Quiethall'],
            [
                'warehouse_name' => 'Daycare Manager supply 2 · Aya Pham Quiethall · Quiethall',
                'last_cost' => 2143.00,
                'lead_days' => 62,
                'preferred' => false,
                'contract_until' => '2026-12-03',
                'quality_ok' => false
            ]
        );
        DaycareManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Daycare Manager supply 3 · Wei Tan Quiethall · Quiethall'],
            [
                'warehouse_name' => 'Daycare Manager supply 3 · Wei Tan Quiethall · Quiethall',
                'last_cost' => 2167.00,
                'lead_days' => 67,
                'preferred' => true,
                'contract_until' => '2026-12-04',
                'quality_ok' => true
            ]
        );
        DaycareManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Daycare Manager supply 4 · Haruto Pham Quiethall · Quiethall'],
            [
                'warehouse_name' => 'Daycare Manager supply 4 · Haruto Pham Quiethall · Quiethall',
                'last_cost' => 2191.00,
                'lead_days' => 72,
                'preferred' => false,
                'contract_until' => '2026-12-05',
                'quality_ok' => false
            ]
        );
        DaycareManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Daycare Manager diary 1 · Linh Tan Quiethall · Quiethall'],
            [
                'location_name' => 'Daycare Manager diary 1 · Linh Tan Quiethall · Quiethall',
                'closed_flag' => true,
                'entry_body' => 'Daycare Manager diary 1 · Linh Tan Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2130.00 CNY. It belongs on the Diary · Quiethall book and is not reused by another application.',
                'attachment_ref' => 'Shanghai File reference 1',
                'cost_impact' => 2130.00,
                'next_step' => 'Shanghai Next step 1'
            ]
        );
        DaycareManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Daycare Manager diary 2 · Jiwoo Pham Quiethall · Quiethall'],
            [
                'location_name' => 'Daycare Manager diary 2 · Jiwoo Pham Quiethall · Quiethall',
                'closed_flag' => false,
                'entry_body' => 'Daycare Manager diary 2 · Jiwoo Pham Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2154.00 CNY. It belongs on the Diary · Quiethall book and is not reused by another application.',
                'attachment_ref' => 'Shanghai File reference 2',
                'cost_impact' => 2154.00,
                'next_step' => 'Shanghai Next step 2'
            ]
        );
        DaycareManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Daycare Manager diary 3 · An Tan Quiethall · Quiethall'],
            [
                'location_name' => 'Daycare Manager diary 3 · An Tan Quiethall · Quiethall',
                'closed_flag' => true,
                'entry_body' => 'Daycare Manager diary 3 · An Tan Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2178.00 CNY. It belongs on the Diary · Quiethall book and is not reused by another application.',
                'attachment_ref' => 'Shanghai File reference 3',
                'cost_impact' => 2178.00,
                'next_step' => 'Shanghai Next step 3'
            ]
        );
        DaycareManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Daycare Manager diary 4 · Riku Pham Quiethall · Quiethall'],
            [
                'location_name' => 'Daycare Manager diary 4 · Riku Pham Quiethall · Quiethall',
                'closed_flag' => false,
                'entry_body' => 'Daycare Manager diary 4 · Riku Pham Quiethall · Quiethall is a local business row for Quiethall in Shanghai, China. The amount on this row is 2202.00 CNY. It belongs on the Diary · Quiethall book and is not reused by another application.',
                'attachment_ref' => 'Shanghai File reference 4',
                'cost_impact' => 2202.00,
                'next_step' => 'Shanghai Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'daycare-manager-open'],
            [
                'title' => 'How Quiethall opens Daycare Manager',
                'excerpt' => 'Daycare Manager is the operating desk Quiethall uses in Shanghai for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Quiethall in Shanghai runs Daycare Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'daycare-manager-monday'],
            [
                'title' => 'Daycare Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Daycare Manager, then Money · Quiethall, then Diary · Quiethall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
