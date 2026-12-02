<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AuditLogRestaurantRecord;
use App\Models\AuditLogRestaurantParty;
use App\Models\AuditLogRestaurantCash;
use App\Models\AuditLogRestaurantCrew;
use App\Models\AuditLogRestaurantSupply;
use App\Models\AuditLogRestaurantDiary;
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
                'name' => 'Orcharddesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000141',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@audit-log-restaurant.test'],
            [
                'name' => 'Amina Rahman Orcharddesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000001411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@audit-log-restaurant.test'],
            [
                'name' => 'Yusuf Khan Orcharddesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000001412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orcharddesk',
            'legal_name' => 'Orcharddesk Audit Log Restaurant',
            'tagline' => 'Audit Log Restaurant in Karachi',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '241 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000141',
            'company_email' => 'hello@audit-log-restaurant.test',
            'whatsapp' => '9200000141',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'ORCH-0141',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AuditLogRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Audit Log Restaurant record 1 · Amina Rahman Orcharddesk · Orcharddesk'],
            [
                'ticket_no' => 'Audit Log Restaurant record 1 · Amina Rahman Orcharddesk · Orcharddesk',
                'table_code' => 'Karachi Table 1',
                'course_name' => 'Amina Rahman Orcharddesk',
                'bill_total' => 2719.00,
                'reference_code' => 'Karachi Reference 1',
                'source_name' => 'Amina Rahman Orcharddesk'
            ]
        );
        AuditLogRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Audit Log Restaurant record 2 · Yusuf Khan Orcharddesk · Orcharddesk'],
            [
                'ticket_no' => 'Audit Log Restaurant record 2 · Yusuf Khan Orcharddesk · Orcharddesk',
                'table_code' => 'Karachi Table 2',
                'course_name' => 'Yusuf Khan Orcharddesk',
                'bill_total' => 2743.00,
                'reference_code' => 'Karachi Reference 2',
                'source_name' => 'Yusuf Khan Orcharddesk'
            ]
        );
        AuditLogRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Audit Log Restaurant record 3 · Noor Rahman Orcharddesk · Orcharddesk'],
            [
                'ticket_no' => 'Audit Log Restaurant record 3 · Noor Rahman Orcharddesk · Orcharddesk',
                'table_code' => 'Karachi Table 3',
                'course_name' => 'Noor Rahman Orcharddesk',
                'bill_total' => 2767.00,
                'reference_code' => 'Karachi Reference 3',
                'source_name' => 'Noor Rahman Orcharddesk'
            ]
        );
        AuditLogRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Audit Log Restaurant record 4 · Farid Khan Orcharddesk · Orcharddesk'],
            [
                'ticket_no' => 'Audit Log Restaurant record 4 · Farid Khan Orcharddesk · Orcharddesk',
                'table_code' => 'Karachi Table 4',
                'course_name' => 'Farid Khan Orcharddesk',
                'bill_total' => 2791.00,
                'reference_code' => 'Karachi Reference 4',
                'source_name' => 'Farid Khan Orcharddesk'
            ]
        );
        AuditLogRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Audit Log Restaurant party 1 · Hana Rahman Orcharddesk · Orcharddesk'],
            [
                'guest_name' => 'Audit Log Restaurant party 1 · Hana Rahman Orcharddesk · Orcharddesk',
                'favourite_dish' => 'Karachi Favourite dish 1',
                'cover_count' => 53,
                'account_name' => 'Hana Rahman Orcharddesk',
                'balance_due' => 2730.00,
                'external_ref' => 'Karachi External reference 1'
            ]
        );
        AuditLogRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Audit Log Restaurant party 2 · Imran Khan Orcharddesk · Orcharddesk'],
            [
                'guest_name' => 'Audit Log Restaurant party 2 · Imran Khan Orcharddesk · Orcharddesk',
                'favourite_dish' => 'Karachi Favourite dish 2',
                'cover_count' => 58,
                'account_name' => 'Imran Khan Orcharddesk',
                'balance_due' => 2754.00,
                'external_ref' => 'Karachi External reference 2'
            ]
        );
        AuditLogRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Audit Log Restaurant party 3 · Sadia Rahman Orcharddesk · Orcharddesk'],
            [
                'guest_name' => 'Audit Log Restaurant party 3 · Sadia Rahman Orcharddesk · Orcharddesk',
                'favourite_dish' => 'Karachi Favourite dish 3',
                'cover_count' => 63,
                'account_name' => 'Sadia Rahman Orcharddesk',
                'balance_due' => 2778.00,
                'external_ref' => 'Karachi External reference 3'
            ]
        );
        AuditLogRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Audit Log Restaurant party 4 · Rahim Khan Orcharddesk · Orcharddesk'],
            [
                'guest_name' => 'Audit Log Restaurant party 4 · Rahim Khan Orcharddesk · Orcharddesk',
                'favourite_dish' => 'Karachi Favourite dish 4',
                'cover_count' => 68,
                'account_name' => 'Rahim Khan Orcharddesk',
                'balance_due' => 2802.00,
                'external_ref' => 'Karachi External reference 4'
            ]
        );
        AuditLogRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Restaurant cash 1 · Lamia Rahman Orcharddesk · Orcharddesk'],
            [
                'money_title' => 'Audit Log Restaurant cash 1 · Lamia Rahman Orcharddesk · Orcharddesk',
                'tax_amount' => 2741.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'currency_code' => 'Karachi Currency 1',
                'money_note' => 'Audit Log Restaurant cash 1 · Lamia Rahman Orcharddesk · Orcharddesk is a restaurant row for Orcharddesk in Karachi, Pakistan. The amount on this row is 2741.00 PKR. It belongs on the Money · Orcharddesk book and is not reused by another application.'
            ]
        );
        AuditLogRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Restaurant cash 2 · Kabir Khan Orcharddesk · Orcharddesk'],
            [
                'money_title' => 'Audit Log Restaurant cash 2 · Kabir Khan Orcharddesk · Orcharddesk',
                'tax_amount' => 2765.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'currency_code' => 'Karachi Currency 2',
                'money_note' => 'Audit Log Restaurant cash 2 · Kabir Khan Orcharddesk · Orcharddesk is a restaurant row for Orcharddesk in Karachi, Pakistan. The amount on this row is 2765.00 PKR. It belongs on the Money · Orcharddesk book and is not reused by another application.'
            ]
        );
        AuditLogRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Restaurant cash 3 · Nusrat Rahman Orcharddesk · Orcharddesk'],
            [
                'money_title' => 'Audit Log Restaurant cash 3 · Nusrat Rahman Orcharddesk · Orcharddesk',
                'tax_amount' => 2789.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'currency_code' => 'Karachi Currency 3',
                'money_note' => 'Audit Log Restaurant cash 3 · Nusrat Rahman Orcharddesk · Orcharddesk is a restaurant row for Orcharddesk in Karachi, Pakistan. The amount on this row is 2789.00 PKR. It belongs on the Money · Orcharddesk book and is not reused by another application.'
            ]
        );
        AuditLogRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Restaurant cash 4 · Tariq Khan Orcharddesk · Orcharddesk'],
            [
                'money_title' => 'Audit Log Restaurant cash 4 · Tariq Khan Orcharddesk · Orcharddesk',
                'tax_amount' => 2813.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'currency_code' => 'Karachi Currency 4',
                'money_note' => 'Audit Log Restaurant cash 4 · Tariq Khan Orcharddesk · Orcharddesk is a restaurant row for Orcharddesk in Karachi, Pakistan. The amount on this row is 2813.00 PKR. It belongs on the Money · Orcharddesk book and is not reused by another application.'
            ]
        );
        AuditLogRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Restaurant crew 1 · Amina Rahman Orcharddesk · Orcharddesk'],
            [
                'crew_name' => 'Audit Log Restaurant crew 1 · Amina Rahman Orcharddesk · Orcharddesk',
                'hours_week' => 53,
                'active_crew' => true,
                'skill_name' => 'Amina Rahman Orcharddesk',
                'review_on' => '2026-12-07',
                'badge_code' => 'Karachi Badge 1'
            ]
        );
        AuditLogRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Restaurant crew 2 · Yusuf Khan Orcharddesk · Orcharddesk'],
            [
                'crew_name' => 'Audit Log Restaurant crew 2 · Yusuf Khan Orcharddesk · Orcharddesk',
                'hours_week' => 58,
                'active_crew' => false,
                'skill_name' => 'Yusuf Khan Orcharddesk',
                'review_on' => '2026-12-08',
                'badge_code' => 'Karachi Badge 2'
            ]
        );
        AuditLogRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Restaurant crew 3 · Noor Rahman Orcharddesk · Orcharddesk'],
            [
                'crew_name' => 'Audit Log Restaurant crew 3 · Noor Rahman Orcharddesk · Orcharddesk',
                'hours_week' => 63,
                'active_crew' => true,
                'skill_name' => 'Noor Rahman Orcharddesk',
                'review_on' => '2026-12-09',
                'badge_code' => 'Karachi Badge 3'
            ]
        );
        AuditLogRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Restaurant crew 4 · Farid Khan Orcharddesk · Orcharddesk'],
            [
                'crew_name' => 'Audit Log Restaurant crew 4 · Farid Khan Orcharddesk · Orcharddesk',
                'hours_week' => 68,
                'active_crew' => false,
                'skill_name' => 'Farid Khan Orcharddesk',
                'review_on' => '2026-12-10',
                'badge_code' => 'Karachi Badge 4'
            ]
        );
        AuditLogRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Restaurant supply 1 · Hana Rahman Orcharddesk · Orcharddesk'],
            [
                'supplier_name' => 'Audit Log Restaurant supply 1 · Hana Rahman Orcharddesk · Orcharddesk',
                'preferred' => true,
                'contact_name' => 'Hana Rahman Orcharddesk',
                'quality_ok' => true,
                'warehouse_name' => 'Hana Rahman Orcharddesk',
                'currency_code' => 'Karachi Currency 1'
            ]
        );
        AuditLogRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Restaurant supply 2 · Imran Khan Orcharddesk · Orcharddesk'],
            [
                'supplier_name' => 'Audit Log Restaurant supply 2 · Imran Khan Orcharddesk · Orcharddesk',
                'preferred' => false,
                'contact_name' => 'Imran Khan Orcharddesk',
                'quality_ok' => false,
                'warehouse_name' => 'Imran Khan Orcharddesk',
                'currency_code' => 'Karachi Currency 2'
            ]
        );
        AuditLogRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Restaurant supply 3 · Sadia Rahman Orcharddesk · Orcharddesk'],
            [
                'supplier_name' => 'Audit Log Restaurant supply 3 · Sadia Rahman Orcharddesk · Orcharddesk',
                'preferred' => true,
                'contact_name' => 'Sadia Rahman Orcharddesk',
                'quality_ok' => true,
                'warehouse_name' => 'Sadia Rahman Orcharddesk',
                'currency_code' => 'Karachi Currency 3'
            ]
        );
        AuditLogRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Restaurant supply 4 · Rahim Khan Orcharddesk · Orcharddesk'],
            [
                'supplier_name' => 'Audit Log Restaurant supply 4 · Rahim Khan Orcharddesk · Orcharddesk',
                'preferred' => false,
                'contact_name' => 'Rahim Khan Orcharddesk',
                'quality_ok' => false,
                'warehouse_name' => 'Rahim Khan Orcharddesk',
                'currency_code' => 'Karachi Currency 4'
            ]
        );
        AuditLogRestaurantDiary::query()->updateOrCreate(
            ['owner_name' => 'Audit Log Restaurant diary 1 · Lamia Rahman Orcharddesk · Orcharddesk'],
            [
                'owner_name' => 'Audit Log Restaurant diary 1 · Lamia Rahman Orcharddesk · Orcharddesk',
                'location_name' => 'Lamia Rahman Orcharddesk',
                'severity' => 'info',
                'next_step' => 'Karachi Next step 1',
                'happened_on' => '2026-12-07',
                'happened_at' => '2026-12-07 08:15:00'
            ]
        );
        AuditLogRestaurantDiary::query()->updateOrCreate(
            ['owner_name' => 'Audit Log Restaurant diary 2 · Kabir Khan Orcharddesk · Orcharddesk'],
            [
                'owner_name' => 'Audit Log Restaurant diary 2 · Kabir Khan Orcharddesk · Orcharddesk',
                'location_name' => 'Kabir Khan Orcharddesk',
                'severity' => 'watch',
                'next_step' => 'Karachi Next step 2',
                'happened_on' => '2026-12-08',
                'happened_at' => '2026-12-08 09:15:00'
            ]
        );
        AuditLogRestaurantDiary::query()->updateOrCreate(
            ['owner_name' => 'Audit Log Restaurant diary 3 · Nusrat Rahman Orcharddesk · Orcharddesk'],
            [
                'owner_name' => 'Audit Log Restaurant diary 3 · Nusrat Rahman Orcharddesk · Orcharddesk',
                'location_name' => 'Nusrat Rahman Orcharddesk',
                'severity' => 'act',
                'next_step' => 'Karachi Next step 3',
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 10:15:00'
            ]
        );
        AuditLogRestaurantDiary::query()->updateOrCreate(
            ['owner_name' => 'Audit Log Restaurant diary 4 · Tariq Khan Orcharddesk · Orcharddesk'],
            [
                'owner_name' => 'Audit Log Restaurant diary 4 · Tariq Khan Orcharddesk · Orcharddesk',
                'location_name' => 'Tariq Khan Orcharddesk',
                'severity' => 'stop',
                'next_step' => 'Karachi Next step 4',
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'audit-log-restaurant-open'],
            [
                'title' => 'How Orcharddesk opens Audit Log Restaurant',
                'excerpt' => 'Open Orcharddesk when the kitchen in Karachi needs Audit Log Restaurant handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Orcharddesk in Karachi runs Audit Log Restaurant from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'audit-log-restaurant-monday'],
            [
                'title' => 'Audit Log Restaurant Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Audit Log Restaurant, then Money · Orcharddesk, then Diary · Orcharddesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
