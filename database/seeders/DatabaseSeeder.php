<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalBudgetRecord;
use App\Models\ProfessionalBudgetParty;
use App\Models\ProfessionalBudgetCash;
use App\Models\ProfessionalBudgetCrew;
use App\Models\ProfessionalBudgetSupply;
use App\Models\ProfessionalBudgetDiary;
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
                'name' => 'Quietgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000615',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-budget.test'],
            [
                'name' => 'Elena Silva Quietgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000006151',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-budget.test'],
            [
                'name' => 'Jonas Horvat Quietgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000006152',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietgate',
            'legal_name' => 'Quietgate Professional Budget',
            'tagline' => 'Professional Budget in Madrid',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '715 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000615',
            'company_email' => 'hello@professional-budget.test',
            'whatsapp' => '3400000615',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'QUIE-0615',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Professional Budget record 1 · Elena Silva Quietgate · Quietgate'],
            [
                'budget_name' => 'Professional Budget record 1 · Elena Silva Quietgate · Quietgate',
                'period_label' => 'Madrid Period 1',
                'variance_amt' => 2125.00,
                'priority_band' => 'low',
                'channel_name' => 'Elena Silva Quietgate',
                'approved_flag' => true
            ]
        );
        ProfessionalBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Professional Budget record 2 · Jonas Horvat Quietgate · Quietgate'],
            [
                'budget_name' => 'Professional Budget record 2 · Jonas Horvat Quietgate · Quietgate',
                'period_label' => 'Madrid Period 2',
                'variance_amt' => 2149.00,
                'priority_band' => 'normal',
                'channel_name' => 'Jonas Horvat Quietgate',
                'approved_flag' => false
            ]
        );
        ProfessionalBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Professional Budget record 3 · Ines Silva Quietgate · Quietgate'],
            [
                'budget_name' => 'Professional Budget record 3 · Ines Silva Quietgate · Quietgate',
                'period_label' => 'Madrid Period 3',
                'variance_amt' => 2173.00,
                'priority_band' => 'high',
                'channel_name' => 'Ines Silva Quietgate',
                'approved_flag' => true
            ]
        );
        ProfessionalBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Professional Budget record 4 · Hugo Horvat Quietgate · Quietgate'],
            [
                'budget_name' => 'Professional Budget record 4 · Hugo Horvat Quietgate · Quietgate',
                'period_label' => 'Madrid Period 4',
                'variance_amt' => 2197.00,
                'priority_band' => 'urgent',
                'channel_name' => 'Hugo Horvat Quietgate',
                'approved_flag' => false
            ]
        );
        ProfessionalBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Professional Budget party 1 · Greta Silva Quietgate · Quietgate'],
            [
                'account_name' => 'Professional Budget party 1 · Greta Silva Quietgate · Quietgate',
                'contact_name' => 'Greta Silva Quietgate',
                'reference_code' => 'Madrid Reference 1',
                'priority_band' => 'low',
                'handler_name' => 'Greta Silva Quietgate',
                'external_ref' => 'Madrid External reference 1'
            ]
        );
        ProfessionalBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Professional Budget party 2 · Luca Horvat Quietgate · Quietgate'],
            [
                'account_name' => 'Professional Budget party 2 · Luca Horvat Quietgate · Quietgate',
                'contact_name' => 'Luca Horvat Quietgate',
                'reference_code' => 'Madrid Reference 2',
                'priority_band' => 'normal',
                'handler_name' => 'Luca Horvat Quietgate',
                'external_ref' => 'Madrid External reference 2'
            ]
        );
        ProfessionalBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Professional Budget party 3 · Freya Silva Quietgate · Quietgate'],
            [
                'account_name' => 'Professional Budget party 3 · Freya Silva Quietgate · Quietgate',
                'contact_name' => 'Freya Silva Quietgate',
                'reference_code' => 'Madrid Reference 3',
                'priority_band' => 'high',
                'handler_name' => 'Freya Silva Quietgate',
                'external_ref' => 'Madrid External reference 3'
            ]
        );
        ProfessionalBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Professional Budget party 4 · Mateo Horvat Quietgate · Quietgate'],
            [
                'account_name' => 'Professional Budget party 4 · Mateo Horvat Quietgate · Quietgate',
                'contact_name' => 'Mateo Horvat Quietgate',
                'reference_code' => 'Madrid Reference 4',
                'priority_band' => 'urgent',
                'handler_name' => 'Mateo Horvat Quietgate',
                'external_ref' => 'Madrid External reference 4'
            ]
        );
        ProfessionalBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Professional Budget cash 1 · Clara Silva Quietgate · Quietgate'],
            [
                'money_title' => 'Professional Budget cash 1 · Clara Silva Quietgate · Quietgate',
                'tax_amount' => 2147.00,
                'money_state' => 'draft',
                'reference_code' => 'Madrid Reference 1',
                'currency_code' => 'Madrid Currency 1',
                'money_note' => 'Professional Budget cash 1 · Clara Silva Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2147.00 EUR. It belongs on the Money · Quietgate book and is not reused by another application.'
            ]
        );
        ProfessionalBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Professional Budget cash 2 · Soren Horvat Quietgate · Quietgate'],
            [
                'money_title' => 'Professional Budget cash 2 · Soren Horvat Quietgate · Quietgate',
                'tax_amount' => 2171.00,
                'money_state' => 'sent',
                'reference_code' => 'Madrid Reference 2',
                'currency_code' => 'Madrid Currency 2',
                'money_note' => 'Professional Budget cash 2 · Soren Horvat Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2171.00 EUR. It belongs on the Money · Quietgate book and is not reused by another application.'
            ]
        );
        ProfessionalBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Professional Budget cash 3 · Petra Silva Quietgate · Quietgate'],
            [
                'money_title' => 'Professional Budget cash 3 · Petra Silva Quietgate · Quietgate',
                'tax_amount' => 2195.00,
                'money_state' => 'partial',
                'reference_code' => 'Madrid Reference 3',
                'currency_code' => 'Madrid Currency 3',
                'money_note' => 'Professional Budget cash 3 · Petra Silva Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2195.00 EUR. It belongs on the Money · Quietgate book and is not reused by another application.'
            ]
        );
        ProfessionalBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Professional Budget cash 4 · Nolan Horvat Quietgate · Quietgate'],
            [
                'money_title' => 'Professional Budget cash 4 · Nolan Horvat Quietgate · Quietgate',
                'tax_amount' => 2219.00,
                'money_state' => 'paid',
                'reference_code' => 'Madrid Reference 4',
                'currency_code' => 'Madrid Currency 4',
                'money_note' => 'Professional Budget cash 4 · Nolan Horvat Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2219.00 EUR. It belongs on the Money · Quietgate book and is not reused by another application.'
            ]
        );
        ProfessionalBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Budget crew 1 · Elena Silva Quietgate · Quietgate'],
            [
                'crew_name' => 'Professional Budget crew 1 · Elena Silva Quietgate · Quietgate',
                'hours_week' => 77,
                'station_name' => 'Elena Silva Quietgate',
                'review_on' => '2026-12-22',
                'overtime_ok' => true,
                'crew_note' => 'Professional Budget crew 1 · Elena Silva Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2158.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        ProfessionalBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Budget crew 2 · Jonas Horvat Quietgate · Quietgate'],
            [
                'crew_name' => 'Professional Budget crew 2 · Jonas Horvat Quietgate · Quietgate',
                'hours_week' => 82,
                'station_name' => 'Jonas Horvat Quietgate',
                'review_on' => '2026-12-23',
                'overtime_ok' => false,
                'crew_note' => 'Professional Budget crew 2 · Jonas Horvat Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2182.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        ProfessionalBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Budget crew 3 · Ines Silva Quietgate · Quietgate'],
            [
                'crew_name' => 'Professional Budget crew 3 · Ines Silva Quietgate · Quietgate',
                'hours_week' => 87,
                'station_name' => 'Ines Silva Quietgate',
                'review_on' => '2026-12-24',
                'overtime_ok' => true,
                'crew_note' => 'Professional Budget crew 3 · Ines Silva Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2206.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        ProfessionalBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Budget crew 4 · Hugo Horvat Quietgate · Quietgate'],
            [
                'crew_name' => 'Professional Budget crew 4 · Hugo Horvat Quietgate · Quietgate',
                'hours_week' => 2,
                'station_name' => 'Hugo Horvat Quietgate',
                'review_on' => '2026-12-25',
                'overtime_ok' => false,
                'crew_note' => 'Professional Budget crew 4 · Hugo Horvat Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2230.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        ProfessionalBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Budget supply 1 · Greta Silva Quietgate · Quietgate'],
            [
                'supplier_name' => 'Professional Budget supply 1 · Greta Silva Quietgate · Quietgate',
                'contact_name' => 'Greta Silva Quietgate',
                'min_order' => 77,
                'contract_until' => '2026-12-22',
                'supply_note' => 'Professional Budget supply 1 · Greta Silva Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2169.00 EUR. It belongs on the Suppliers · Professional Budget book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 1'
            ]
        );
        ProfessionalBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Budget supply 2 · Luca Horvat Quietgate · Quietgate'],
            [
                'supplier_name' => 'Professional Budget supply 2 · Luca Horvat Quietgate · Quietgate',
                'contact_name' => 'Luca Horvat Quietgate',
                'min_order' => 82,
                'contract_until' => '2026-12-23',
                'supply_note' => 'Professional Budget supply 2 · Luca Horvat Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2193.00 EUR. It belongs on the Suppliers · Professional Budget book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 2'
            ]
        );
        ProfessionalBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Budget supply 3 · Freya Silva Quietgate · Quietgate'],
            [
                'supplier_name' => 'Professional Budget supply 3 · Freya Silva Quietgate · Quietgate',
                'contact_name' => 'Freya Silva Quietgate',
                'min_order' => 87,
                'contract_until' => '2026-12-24',
                'supply_note' => 'Professional Budget supply 3 · Freya Silva Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2217.00 EUR. It belongs on the Suppliers · Professional Budget book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 3'
            ]
        );
        ProfessionalBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Professional Budget supply 4 · Mateo Horvat Quietgate · Quietgate'],
            [
                'supplier_name' => 'Professional Budget supply 4 · Mateo Horvat Quietgate · Quietgate',
                'contact_name' => 'Mateo Horvat Quietgate',
                'min_order' => 2,
                'contract_until' => '2026-12-25',
                'supply_note' => 'Professional Budget supply 4 · Mateo Horvat Quietgate · Quietgate is a professional services row for Quietgate in Madrid, Spain. The amount on this row is 2241.00 EUR. It belongs on the Suppliers · Professional Budget book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 4'
            ]
        );
        ProfessionalBudgetDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Budget diary 1 · Clara Silva Quietgate · Quietgate'],
            [
                'owner_name' => 'Professional Budget diary 1 · Clara Silva Quietgate · Quietgate',
                'follow_up_on' => '2026-12-22',
                'witness_name' => 'Clara Silva Quietgate',
                'public_flag' => true,
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 08:15:00'
            ]
        );
        ProfessionalBudgetDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Budget diary 2 · Soren Horvat Quietgate · Quietgate'],
            [
                'owner_name' => 'Professional Budget diary 2 · Soren Horvat Quietgate · Quietgate',
                'follow_up_on' => '2026-12-23',
                'witness_name' => 'Soren Horvat Quietgate',
                'public_flag' => false,
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 09:15:00'
            ]
        );
        ProfessionalBudgetDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Budget diary 3 · Petra Silva Quietgate · Quietgate'],
            [
                'owner_name' => 'Professional Budget diary 3 · Petra Silva Quietgate · Quietgate',
                'follow_up_on' => '2026-12-24',
                'witness_name' => 'Petra Silva Quietgate',
                'public_flag' => true,
                'happened_on' => '2026-12-24',
                'happened_at' => '2026-12-24 10:15:00'
            ]
        );
        ProfessionalBudgetDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Budget diary 4 · Nolan Horvat Quietgate · Quietgate'],
            [
                'owner_name' => 'Professional Budget diary 4 · Nolan Horvat Quietgate · Quietgate',
                'follow_up_on' => '2026-12-25',
                'witness_name' => 'Nolan Horvat Quietgate',
                'public_flag' => false,
                'happened_on' => '2026-12-25',
                'happened_at' => '2026-12-25 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-budget-open'],
            [
                'title' => 'How Quietgate opens Professional Budget',
                'excerpt' => 'Quietgate\'s Professional Budget is the professional services record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Quietgate in Madrid runs Professional Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-budget-monday'],
            [
                'title' => 'Professional Budget Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Budget, then Money · Quietgate, then Diary · Quietgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
