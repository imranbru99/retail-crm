<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailCrmRecord;
use App\Models\RetailCrmParty;
use App\Models\RetailCrmCash;
use App\Models\RetailCrmCrew;
use App\Models\RetailCrmSupply;
use App\Models\RetailCrmDiary;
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
                'name' => 'Goldenlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000023',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-crm.test'],
            [
                'name' => 'Elena Keller Goldenlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000000231',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-crm.test'],
            [
                'name' => 'Jonas Lind Goldenlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000000232',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenlane',
            'legal_name' => 'Goldenlane Retail CRM',
            'tagline' => 'Retail CRM in Warsaw',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '123 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000023',
            'company_email' => 'hello@retail-crm.test',
            'whatsapp' => '4800000023',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'GOLD-0023',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailCrmRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail CRM record 1 · Elena Keller Goldenlane · Goldenlane'],
            [
                'counter_name' => 'Retail CRM record 1 · Elena Keller Goldenlane · Goldenlane',
                'sku_code' => 'Warsaw SKU 1',
                'aisle_code' => 'Warsaw Aisle 1',
                'shelf_price' => 477.00,
                'owner_name' => 'Elena Keller Goldenlane',
                'source_name' => 'Elena Keller Goldenlane'
            ]
        );
        RetailCrmRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail CRM record 2 · Jonas Lind Goldenlane · Goldenlane'],
            [
                'counter_name' => 'Retail CRM record 2 · Jonas Lind Goldenlane · Goldenlane',
                'sku_code' => 'Warsaw SKU 2',
                'aisle_code' => 'Warsaw Aisle 2',
                'shelf_price' => 501.00,
                'owner_name' => 'Jonas Lind Goldenlane',
                'source_name' => 'Jonas Lind Goldenlane'
            ]
        );
        RetailCrmRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail CRM record 3 · Ines Keller Goldenlane · Goldenlane'],
            [
                'counter_name' => 'Retail CRM record 3 · Ines Keller Goldenlane · Goldenlane',
                'sku_code' => 'Warsaw SKU 3',
                'aisle_code' => 'Warsaw Aisle 3',
                'shelf_price' => 525.00,
                'owner_name' => 'Ines Keller Goldenlane',
                'source_name' => 'Ines Keller Goldenlane'
            ]
        );
        RetailCrmRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail CRM record 4 · Hugo Lind Goldenlane · Goldenlane'],
            [
                'counter_name' => 'Retail CRM record 4 · Hugo Lind Goldenlane · Goldenlane',
                'sku_code' => 'Warsaw SKU 4',
                'aisle_code' => 'Warsaw Aisle 4',
                'shelf_price' => 549.00,
                'owner_name' => 'Hugo Lind Goldenlane',
                'source_name' => 'Hugo Lind Goldenlane'
            ]
        );
        RetailCrmParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail CRM party 1 · Greta Keller Goldenlane · Goldenlane'],
            [
                'shopper_name' => 'Retail CRM party 1 · Greta Keller Goldenlane · Goldenlane',
                'loyalty_code' => 'Warsaw Loyalty code 1',
                'visit_count' => 25,
                'preferred_aisle' => 'Warsaw Preferred aisle 1',
                'last_visit_on' => '2026-12-24',
                'account_note' => 'Retail CRM party 1 · Greta Keller Goldenlane · Goldenlane is a retail row for Goldenlane in Warsaw, Poland. The amount on this row is 488.00 PLN. It belongs on the Accounts · Retail CRM book and is not reused by another application.'
            ]
        );
        RetailCrmParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail CRM party 2 · Luca Lind Goldenlane · Goldenlane'],
            [
                'shopper_name' => 'Retail CRM party 2 · Luca Lind Goldenlane · Goldenlane',
                'loyalty_code' => 'Warsaw Loyalty code 2',
                'visit_count' => 30,
                'preferred_aisle' => 'Warsaw Preferred aisle 2',
                'last_visit_on' => '2026-12-25',
                'account_note' => 'Retail CRM party 2 · Luca Lind Goldenlane · Goldenlane is a retail row for Goldenlane in Warsaw, Poland. The amount on this row is 512.00 PLN. It belongs on the Accounts · Retail CRM book and is not reused by another application.'
            ]
        );
        RetailCrmParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail CRM party 3 · Freya Keller Goldenlane · Goldenlane'],
            [
                'shopper_name' => 'Retail CRM party 3 · Freya Keller Goldenlane · Goldenlane',
                'loyalty_code' => 'Warsaw Loyalty code 3',
                'visit_count' => 35,
                'preferred_aisle' => 'Warsaw Preferred aisle 3',
                'last_visit_on' => '2026-12-26',
                'account_note' => 'Retail CRM party 3 · Freya Keller Goldenlane · Goldenlane is a retail row for Goldenlane in Warsaw, Poland. The amount on this row is 536.00 PLN. It belongs on the Accounts · Retail CRM book and is not reused by another application.'
            ]
        );
        RetailCrmParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail CRM party 4 · Mateo Lind Goldenlane · Goldenlane'],
            [
                'shopper_name' => 'Retail CRM party 4 · Mateo Lind Goldenlane · Goldenlane',
                'loyalty_code' => 'Warsaw Loyalty code 4',
                'visit_count' => 40,
                'preferred_aisle' => 'Warsaw Preferred aisle 4',
                'last_visit_on' => '2026-12-27',
                'account_note' => 'Retail CRM party 4 · Mateo Lind Goldenlane · Goldenlane is a retail row for Goldenlane in Warsaw, Poland. The amount on this row is 560.00 PLN. It belongs on the Accounts · Retail CRM book and is not reused by another application.'
            ]
        );
        RetailCrmCash::query()->updateOrCreate(
            ['money_title' => 'Retail CRM cash 1 · Clara Keller Goldenlane · Goldenlane'],
            [
                'money_title' => 'Retail CRM cash 1 · Clara Keller Goldenlane · Goldenlane',
                'payer_name' => 'Clara Keller Goldenlane',
                'net_amount' => 499.00,
                'reference_code' => 'Warsaw Reference 1',
                'chase_on' => '2026-12-24',
                'receipt_sent' => true
            ]
        );
        RetailCrmCash::query()->updateOrCreate(
            ['money_title' => 'Retail CRM cash 2 · Soren Lind Goldenlane · Goldenlane'],
            [
                'money_title' => 'Retail CRM cash 2 · Soren Lind Goldenlane · Goldenlane',
                'payer_name' => 'Soren Lind Goldenlane',
                'net_amount' => 523.00,
                'reference_code' => 'Warsaw Reference 2',
                'chase_on' => '2026-12-25',
                'receipt_sent' => false
            ]
        );
        RetailCrmCash::query()->updateOrCreate(
            ['money_title' => 'Retail CRM cash 3 · Petra Keller Goldenlane · Goldenlane'],
            [
                'money_title' => 'Retail CRM cash 3 · Petra Keller Goldenlane · Goldenlane',
                'payer_name' => 'Petra Keller Goldenlane',
                'net_amount' => 547.00,
                'reference_code' => 'Warsaw Reference 3',
                'chase_on' => '2026-12-26',
                'receipt_sent' => true
            ]
        );
        RetailCrmCash::query()->updateOrCreate(
            ['money_title' => 'Retail CRM cash 4 · Nolan Lind Goldenlane · Goldenlane'],
            [
                'money_title' => 'Retail CRM cash 4 · Nolan Lind Goldenlane · Goldenlane',
                'payer_name' => 'Nolan Lind Goldenlane',
                'net_amount' => 571.00,
                'reference_code' => 'Warsaw Reference 4',
                'chase_on' => '2026-12-27',
                'receipt_sent' => false
            ]
        );
        RetailCrmCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail CRM crew 1 · Elena Keller Goldenlane · Goldenlane'],
            [
                'crew_name' => 'Retail CRM crew 1 · Elena Keller Goldenlane · Goldenlane',
                'role_title' => 'Warsaw Role title 1',
                'hired_on' => '2026-12-24',
                'skill_name' => 'Elena Keller Goldenlane',
                'badge_code' => 'Warsaw Badge 1',
                'language_name' => 'Elena Keller Goldenlane'
            ]
        );
        RetailCrmCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail CRM crew 2 · Jonas Lind Goldenlane · Goldenlane'],
            [
                'crew_name' => 'Retail CRM crew 2 · Jonas Lind Goldenlane · Goldenlane',
                'role_title' => 'Warsaw Role title 2',
                'hired_on' => '2026-12-25',
                'skill_name' => 'Jonas Lind Goldenlane',
                'badge_code' => 'Warsaw Badge 2',
                'language_name' => 'Jonas Lind Goldenlane'
            ]
        );
        RetailCrmCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail CRM crew 3 · Ines Keller Goldenlane · Goldenlane'],
            [
                'crew_name' => 'Retail CRM crew 3 · Ines Keller Goldenlane · Goldenlane',
                'role_title' => 'Warsaw Role title 3',
                'hired_on' => '2026-12-26',
                'skill_name' => 'Ines Keller Goldenlane',
                'badge_code' => 'Warsaw Badge 3',
                'language_name' => 'Ines Keller Goldenlane'
            ]
        );
        RetailCrmCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail CRM crew 4 · Hugo Lind Goldenlane · Goldenlane'],
            [
                'crew_name' => 'Retail CRM crew 4 · Hugo Lind Goldenlane · Goldenlane',
                'role_title' => 'Warsaw Role title 4',
                'hired_on' => '2026-12-27',
                'skill_name' => 'Hugo Lind Goldenlane',
                'badge_code' => 'Warsaw Badge 4',
                'language_name' => 'Hugo Lind Goldenlane'
            ]
        );
        RetailCrmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail CRM supply 1 · Greta Keller Goldenlane · Goldenlane'],
            [
                'supplier_name' => 'Retail CRM supply 1 · Greta Keller Goldenlane · Goldenlane',
                'item_name' => 'Greta Keller Goldenlane',
                'preferred' => true,
                'min_order' => 25,
                'contract_until' => '2026-12-24',
                'supply_note' => 'Retail CRM supply 1 · Greta Keller Goldenlane · Goldenlane is a retail row for Goldenlane in Warsaw, Poland. The amount on this row is 521.00 PLN. It belongs on the Suppliers · Retail CRM book and is not reused by another application.'
            ]
        );
        RetailCrmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail CRM supply 2 · Luca Lind Goldenlane · Goldenlane'],
            [
                'supplier_name' => 'Retail CRM supply 2 · Luca Lind Goldenlane · Goldenlane',
                'item_name' => 'Luca Lind Goldenlane',
                'preferred' => false,
                'min_order' => 30,
                'contract_until' => '2026-12-25',
                'supply_note' => 'Retail CRM supply 2 · Luca Lind Goldenlane · Goldenlane is a retail row for Goldenlane in Warsaw, Poland. The amount on this row is 545.00 PLN. It belongs on the Suppliers · Retail CRM book and is not reused by another application.'
            ]
        );
        RetailCrmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail CRM supply 3 · Freya Keller Goldenlane · Goldenlane'],
            [
                'supplier_name' => 'Retail CRM supply 3 · Freya Keller Goldenlane · Goldenlane',
                'item_name' => 'Freya Keller Goldenlane',
                'preferred' => true,
                'min_order' => 35,
                'contract_until' => '2026-12-26',
                'supply_note' => 'Retail CRM supply 3 · Freya Keller Goldenlane · Goldenlane is a retail row for Goldenlane in Warsaw, Poland. The amount on this row is 569.00 PLN. It belongs on the Suppliers · Retail CRM book and is not reused by another application.'
            ]
        );
        RetailCrmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail CRM supply 4 · Mateo Lind Goldenlane · Goldenlane'],
            [
                'supplier_name' => 'Retail CRM supply 4 · Mateo Lind Goldenlane · Goldenlane',
                'item_name' => 'Mateo Lind Goldenlane',
                'preferred' => false,
                'min_order' => 40,
                'contract_until' => '2026-12-27',
                'supply_note' => 'Retail CRM supply 4 · Mateo Lind Goldenlane · Goldenlane is a retail row for Goldenlane in Warsaw, Poland. The amount on this row is 593.00 PLN. It belongs on the Suppliers · Retail CRM book and is not reused by another application.'
            ]
        );
        RetailCrmDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail CRM diary 1 · Clara Keller Goldenlane · Goldenlane'],
            [
                'entry_title' => 'Retail CRM diary 1 · Clara Keller Goldenlane · Goldenlane',
                'happened_at' => '2026-12-24 08:15:00',
                'owner_name' => 'Clara Keller Goldenlane',
                'location_name' => 'Clara Keller Goldenlane',
                'severity' => 'info',
                'attachment_ref' => 'Warsaw File reference 1'
            ]
        );
        RetailCrmDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail CRM diary 2 · Soren Lind Goldenlane · Goldenlane'],
            [
                'entry_title' => 'Retail CRM diary 2 · Soren Lind Goldenlane · Goldenlane',
                'happened_at' => '2026-12-25 09:15:00',
                'owner_name' => 'Soren Lind Goldenlane',
                'location_name' => 'Soren Lind Goldenlane',
                'severity' => 'watch',
                'attachment_ref' => 'Warsaw File reference 2'
            ]
        );
        RetailCrmDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail CRM diary 3 · Petra Keller Goldenlane · Goldenlane'],
            [
                'entry_title' => 'Retail CRM diary 3 · Petra Keller Goldenlane · Goldenlane',
                'happened_at' => '2026-12-26 10:15:00',
                'owner_name' => 'Petra Keller Goldenlane',
                'location_name' => 'Petra Keller Goldenlane',
                'severity' => 'act',
                'attachment_ref' => 'Warsaw File reference 3'
            ]
        );
        RetailCrmDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail CRM diary 4 · Nolan Lind Goldenlane · Goldenlane'],
            [
                'entry_title' => 'Retail CRM diary 4 · Nolan Lind Goldenlane · Goldenlane',
                'happened_at' => '2026-12-27 11:15:00',
                'owner_name' => 'Nolan Lind Goldenlane',
                'location_name' => 'Nolan Lind Goldenlane',
                'severity' => 'stop',
                'attachment_ref' => 'Warsaw File reference 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-crm-open'],
            [
                'title' => 'How Goldenlane opens Retail CRM',
                'excerpt' => 'Goldenlane\'s Retail CRM is the retail record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Goldenlane in Warsaw runs Retail CRM from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-crm-monday'],
            [
                'title' => 'Retail CRM Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail CRM, then Money · Goldenlane, then Diary · Goldenlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
