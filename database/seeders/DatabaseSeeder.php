<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TransportIntegrationRecord;
use App\Models\TransportIntegrationParty;
use App\Models\TransportIntegrationCash;
use App\Models\TransportIntegrationCrew;
use App\Models\TransportIntegrationSupply;
use App\Models\TransportIntegrationDiary;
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
                'name' => 'Lanternline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2000000488',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@transport-integration.test'],
            [
                'name' => 'Omar Khan Lanternline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+20000004881',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@transport-integration.test'],
            [
                'name' => 'Layla Nasser Lanternline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+20000004882',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanternline',
            'legal_name' => 'Lanternline Transport Integration',
            'tagline' => 'Transport Integration in Cairo',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Egypt',
            'city' => 'Cairo',
            'currency' => 'EGP',
            'address' => '588 Talaat Harb, Cairo, Egypt',
            'timezone' => 'Africa/Cairo',
            'locale' => 'ar_EG',
            'company_phone' => '+2000000488',
            'company_email' => 'hello@transport-integration.test',
            'whatsapp' => '2000000488',
            'service_area' => 'Cairo, Egypt',
            'tax_name' => 'VAT',
            'tax_rate' => '14',
            'invoice_prefix' => 'LANT-0488',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TransportIntegrationRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Integration record 1 · Omar Khan Lanternline · Lanternline'],
            [
                'unit_code' => 'Transport Integration record 1 · Omar Khan Lanternline · Lanternline',
                'plate_no' => 'Cairo Plate 1',
                'delivered' => true,
                'opened_on' => '2026-12-03',
                'condition_note' => 'Transport Integration record 1 · Omar Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4512.00 EGP. It belongs on the Transport Integration book and is not reused by another application.',
                'renewal_on' => '2026-12-03'
            ]
        );
        TransportIntegrationRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Integration record 2 · Layla Nasser Lanternline · Lanternline'],
            [
                'unit_code' => 'Transport Integration record 2 · Layla Nasser Lanternline · Lanternline',
                'plate_no' => 'Cairo Plate 2',
                'delivered' => false,
                'opened_on' => '2026-12-04',
                'condition_note' => 'Transport Integration record 2 · Layla Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4536.00 EGP. It belongs on the Transport Integration book and is not reused by another application.',
                'renewal_on' => '2026-12-04'
            ]
        );
        TransportIntegrationRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Integration record 3 · Hassan Khan Lanternline · Lanternline'],
            [
                'unit_code' => 'Transport Integration record 3 · Hassan Khan Lanternline · Lanternline',
                'plate_no' => 'Cairo Plate 3',
                'delivered' => true,
                'opened_on' => '2026-12-05',
                'condition_note' => 'Transport Integration record 3 · Hassan Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4560.00 EGP. It belongs on the Transport Integration book and is not reused by another application.',
                'renewal_on' => '2026-12-05'
            ]
        );
        TransportIntegrationRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Integration record 4 · Yara Nasser Lanternline · Lanternline'],
            [
                'unit_code' => 'Transport Integration record 4 · Yara Nasser Lanternline · Lanternline',
                'plate_no' => 'Cairo Plate 4',
                'delivered' => false,
                'opened_on' => '2026-12-06',
                'condition_note' => 'Transport Integration record 4 · Yara Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4584.00 EGP. It belongs on the Transport Integration book and is not reused by another application.',
                'renewal_on' => '2026-12-06'
            ]
        );
        TransportIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Transport Integration party 1 · Karim Khan Lanternline · Lanternline'],
            [
                'account_name' => 'Transport Integration party 1 · Karim Khan Lanternline · Lanternline',
                'contact_name' => 'Karim Khan Lanternline',
                'credit_ok' => true,
                'priority_band' => 'low',
                'channel_name' => 'Karim Khan Lanternline',
                'window_end' => '2026-12-03 08:15:00'
            ]
        );
        TransportIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Transport Integration party 2 · Hiba Nasser Lanternline · Lanternline'],
            [
                'account_name' => 'Transport Integration party 2 · Hiba Nasser Lanternline · Lanternline',
                'contact_name' => 'Hiba Nasser Lanternline',
                'credit_ok' => false,
                'priority_band' => 'normal',
                'channel_name' => 'Hiba Nasser Lanternline',
                'window_end' => '2026-12-04 09:15:00'
            ]
        );
        TransportIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Transport Integration party 3 · Samir Khan Lanternline · Lanternline'],
            [
                'account_name' => 'Transport Integration party 3 · Samir Khan Lanternline · Lanternline',
                'contact_name' => 'Samir Khan Lanternline',
                'credit_ok' => true,
                'priority_band' => 'high',
                'channel_name' => 'Samir Khan Lanternline',
                'window_end' => '2026-12-05 10:15:00'
            ]
        );
        TransportIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Transport Integration party 4 · Dina Nasser Lanternline · Lanternline'],
            [
                'account_name' => 'Transport Integration party 4 · Dina Nasser Lanternline · Lanternline',
                'contact_name' => 'Dina Nasser Lanternline',
                'credit_ok' => false,
                'priority_band' => 'urgent',
                'channel_name' => 'Dina Nasser Lanternline',
                'window_end' => '2026-12-06 11:15:00'
            ]
        );
        TransportIntegrationCash::query()->updateOrCreate(
            ['money_title' => 'Transport Integration cash 1 · Rashid Khan Lanternline · Lanternline'],
            [
                'money_title' => 'Transport Integration cash 1 · Rashid Khan Lanternline · Lanternline',
                'payer_name' => 'Rashid Khan Lanternline',
                'net_amount' => 4534.00,
                'tax_amount' => 4534.00,
                'reference_code' => 'Cairo Reference 1',
                'late_fee' => 4534.00
            ]
        );
        TransportIntegrationCash::query()->updateOrCreate(
            ['money_title' => 'Transport Integration cash 2 · Salma Nasser Lanternline · Lanternline'],
            [
                'money_title' => 'Transport Integration cash 2 · Salma Nasser Lanternline · Lanternline',
                'payer_name' => 'Salma Nasser Lanternline',
                'net_amount' => 4558.00,
                'tax_amount' => 4558.00,
                'reference_code' => 'Cairo Reference 2',
                'late_fee' => 4558.00
            ]
        );
        TransportIntegrationCash::query()->updateOrCreate(
            ['money_title' => 'Transport Integration cash 3 · Farid Khan Lanternline · Lanternline'],
            [
                'money_title' => 'Transport Integration cash 3 · Farid Khan Lanternline · Lanternline',
                'payer_name' => 'Farid Khan Lanternline',
                'net_amount' => 4582.00,
                'tax_amount' => 4582.00,
                'reference_code' => 'Cairo Reference 3',
                'late_fee' => 4582.00
            ]
        );
        TransportIntegrationCash::query()->updateOrCreate(
            ['money_title' => 'Transport Integration cash 4 · Amira Nasser Lanternline · Lanternline'],
            [
                'money_title' => 'Transport Integration cash 4 · Amira Nasser Lanternline · Lanternline',
                'payer_name' => 'Amira Nasser Lanternline',
                'net_amount' => 4606.00,
                'tax_amount' => 4606.00,
                'reference_code' => 'Cairo Reference 4',
                'late_fee' => 4606.00
            ]
        );
        TransportIntegrationCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Integration crew 1 · Omar Khan Lanternline · Lanternline'],
            [
                'crew_name' => 'Transport Integration crew 1 · Omar Khan Lanternline · Lanternline',
                'role_title' => 'Cairo Role title 1',
                'phone_no' => 'Cairo Phone 1',
                'overtime_ok' => true,
                'crew_note' => 'Transport Integration crew 1 · Omar Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4545.00 EGP. It belongs on the Crew · Cairo book and is not reused by another application.',
                'emergency_name' => 'Omar Khan Lanternline'
            ]
        );
        TransportIntegrationCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Integration crew 2 · Layla Nasser Lanternline · Lanternline'],
            [
                'crew_name' => 'Transport Integration crew 2 · Layla Nasser Lanternline · Lanternline',
                'role_title' => 'Cairo Role title 2',
                'phone_no' => 'Cairo Phone 2',
                'overtime_ok' => false,
                'crew_note' => 'Transport Integration crew 2 · Layla Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4569.00 EGP. It belongs on the Crew · Cairo book and is not reused by another application.',
                'emergency_name' => 'Layla Nasser Lanternline'
            ]
        );
        TransportIntegrationCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Integration crew 3 · Hassan Khan Lanternline · Lanternline'],
            [
                'crew_name' => 'Transport Integration crew 3 · Hassan Khan Lanternline · Lanternline',
                'role_title' => 'Cairo Role title 3',
                'phone_no' => 'Cairo Phone 3',
                'overtime_ok' => true,
                'crew_note' => 'Transport Integration crew 3 · Hassan Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4593.00 EGP. It belongs on the Crew · Cairo book and is not reused by another application.',
                'emergency_name' => 'Hassan Khan Lanternline'
            ]
        );
        TransportIntegrationCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Integration crew 4 · Yara Nasser Lanternline · Lanternline'],
            [
                'crew_name' => 'Transport Integration crew 4 · Yara Nasser Lanternline · Lanternline',
                'role_title' => 'Cairo Role title 4',
                'phone_no' => 'Cairo Phone 4',
                'overtime_ok' => false,
                'crew_note' => 'Transport Integration crew 4 · Yara Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4617.00 EGP. It belongs on the Crew · Cairo book and is not reused by another application.',
                'emergency_name' => 'Yara Nasser Lanternline'
            ]
        );
        TransportIntegrationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Integration supply 1 · Karim Khan Lanternline · Lanternline'],
            [
                'supplier_name' => 'Transport Integration supply 1 · Karim Khan Lanternline · Lanternline',
                'item_name' => 'Karim Khan Lanternline',
                'next_delivery' => '2026-12-03',
                'preferred' => true,
                'contact_name' => 'Karim Khan Lanternline',
                'supply_note' => 'Transport Integration supply 1 · Karim Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4556.00 EGP. It belongs on the Suppliers · Transport Integration book and is not reused by another application.'
            ]
        );
        TransportIntegrationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Integration supply 2 · Hiba Nasser Lanternline · Lanternline'],
            [
                'supplier_name' => 'Transport Integration supply 2 · Hiba Nasser Lanternline · Lanternline',
                'item_name' => 'Hiba Nasser Lanternline',
                'next_delivery' => '2026-12-04',
                'preferred' => false,
                'contact_name' => 'Hiba Nasser Lanternline',
                'supply_note' => 'Transport Integration supply 2 · Hiba Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4580.00 EGP. It belongs on the Suppliers · Transport Integration book and is not reused by another application.'
            ]
        );
        TransportIntegrationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Integration supply 3 · Samir Khan Lanternline · Lanternline'],
            [
                'supplier_name' => 'Transport Integration supply 3 · Samir Khan Lanternline · Lanternline',
                'item_name' => 'Samir Khan Lanternline',
                'next_delivery' => '2026-12-05',
                'preferred' => true,
                'contact_name' => 'Samir Khan Lanternline',
                'supply_note' => 'Transport Integration supply 3 · Samir Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4604.00 EGP. It belongs on the Suppliers · Transport Integration book and is not reused by another application.'
            ]
        );
        TransportIntegrationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Integration supply 4 · Dina Nasser Lanternline · Lanternline'],
            [
                'supplier_name' => 'Transport Integration supply 4 · Dina Nasser Lanternline · Lanternline',
                'item_name' => 'Dina Nasser Lanternline',
                'next_delivery' => '2026-12-06',
                'preferred' => false,
                'contact_name' => 'Dina Nasser Lanternline',
                'supply_note' => 'Transport Integration supply 4 · Dina Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4628.00 EGP. It belongs on the Suppliers · Transport Integration book and is not reused by another application.'
            ]
        );
        TransportIntegrationDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Integration diary 1 · Rashid Khan Lanternline · Lanternline'],
            [
                'entry_title' => 'Transport Integration diary 1 · Rashid Khan Lanternline · Lanternline',
                'happened_on' => '2026-12-03',
                'entry_body' => 'Transport Integration diary 1 · Rashid Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4567.00 EGP. It belongs on the Diary · Lanternline book and is not reused by another application.',
                'minutes_spent' => 40,
                'next_step' => 'Cairo Next step 1',
                'diary_note' => 'Transport Integration diary 1 · Rashid Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4567.00 EGP. It belongs on the Diary · Lanternline book and is not reused by another application.'
            ]
        );
        TransportIntegrationDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Integration diary 2 · Salma Nasser Lanternline · Lanternline'],
            [
                'entry_title' => 'Transport Integration diary 2 · Salma Nasser Lanternline · Lanternline',
                'happened_on' => '2026-12-04',
                'entry_body' => 'Transport Integration diary 2 · Salma Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4591.00 EGP. It belongs on the Diary · Lanternline book and is not reused by another application.',
                'minutes_spent' => 45,
                'next_step' => 'Cairo Next step 2',
                'diary_note' => 'Transport Integration diary 2 · Salma Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4591.00 EGP. It belongs on the Diary · Lanternline book and is not reused by another application.'
            ]
        );
        TransportIntegrationDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Integration diary 3 · Farid Khan Lanternline · Lanternline'],
            [
                'entry_title' => 'Transport Integration diary 3 · Farid Khan Lanternline · Lanternline',
                'happened_on' => '2026-12-05',
                'entry_body' => 'Transport Integration diary 3 · Farid Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4615.00 EGP. It belongs on the Diary · Lanternline book and is not reused by another application.',
                'minutes_spent' => 50,
                'next_step' => 'Cairo Next step 3',
                'diary_note' => 'Transport Integration diary 3 · Farid Khan Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4615.00 EGP. It belongs on the Diary · Lanternline book and is not reused by another application.'
            ]
        );
        TransportIntegrationDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Integration diary 4 · Amira Nasser Lanternline · Lanternline'],
            [
                'entry_title' => 'Transport Integration diary 4 · Amira Nasser Lanternline · Lanternline',
                'happened_on' => '2026-12-06',
                'entry_body' => 'Transport Integration diary 4 · Amira Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4639.00 EGP. It belongs on the Diary · Lanternline book and is not reused by another application.',
                'minutes_spent' => 55,
                'next_step' => 'Cairo Next step 4',
                'diary_note' => 'Transport Integration diary 4 · Amira Nasser Lanternline · Lanternline is a transport row for Lanternline in Cairo, Egypt. The amount on this row is 4639.00 EGP. It belongs on the Diary · Lanternline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'transport-integration-open'],
            [
                'title' => 'How Lanternline opens Transport Integration',
                'excerpt' => 'For transport in Cairo, Lanternline uses Transport Integration instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Lanternline in Cairo runs Transport Integration from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'transport-integration-monday'],
            [
                'title' => 'Transport Integration Monday checklist',
                'category' => 'transport',
                'body' => 'Open Transport Integration, then Money · Lanternline, then Diary · Lanternline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
