<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessProjectRecord;
use App\Models\BusinessProjectParty;
use App\Models\BusinessProjectCash;
use App\Models\BusinessProjectCrew;
use App\Models\BusinessProjectSupply;
use App\Models\BusinessProjectDiary;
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
                'name' => 'Juniperpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000936',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-project.test'],
            [
                'name' => 'Elena Rossi Juniperpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000009361',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-project.test'],
            [
                'name' => 'Jonas Berg Juniperpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000009362',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperpoint',
            'legal_name' => 'Juniperpoint Business Project',
            'tagline' => 'Business Project in Paris',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '1036 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000936',
            'company_email' => 'hello@business-project.test',
            'whatsapp' => '3300000936',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'JUNI-0936',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessProjectRecord::query()->updateOrCreate(
            ['job_code' => 'Business Project record 1 · Elena Rossi Juniperpoint · Juniperpoint'],
            [
                'job_code' => 'Business Project record 1 · Elena Rossi Juniperpoint · Juniperpoint',
                'client_name' => 'Elena Rossi Juniperpoint',
                'job_state' => 'lead',
                'opened_on' => '2026-12-19',
                'money_amount' => 3424.00,
                'external_ref' => 'Paris External reference 1'
            ]
        );
        BusinessProjectRecord::query()->updateOrCreate(
            ['job_code' => 'Business Project record 2 · Jonas Berg Juniperpoint · Juniperpoint'],
            [
                'job_code' => 'Business Project record 2 · Jonas Berg Juniperpoint · Juniperpoint',
                'client_name' => 'Jonas Berg Juniperpoint',
                'job_state' => 'active',
                'opened_on' => '2026-12-20',
                'money_amount' => 3448.00,
                'external_ref' => 'Paris External reference 2'
            ]
        );
        BusinessProjectRecord::query()->updateOrCreate(
            ['job_code' => 'Business Project record 3 · Ines Rossi Juniperpoint · Juniperpoint'],
            [
                'job_code' => 'Business Project record 3 · Ines Rossi Juniperpoint · Juniperpoint',
                'client_name' => 'Ines Rossi Juniperpoint',
                'job_state' => 'hold',
                'opened_on' => '2026-12-21',
                'money_amount' => 3472.00,
                'external_ref' => 'Paris External reference 3'
            ]
        );
        BusinessProjectRecord::query()->updateOrCreate(
            ['job_code' => 'Business Project record 4 · Hugo Berg Juniperpoint · Juniperpoint'],
            [
                'job_code' => 'Business Project record 4 · Hugo Berg Juniperpoint · Juniperpoint',
                'client_name' => 'Hugo Berg Juniperpoint',
                'job_state' => 'closed',
                'opened_on' => '2026-12-22',
                'money_amount' => 3496.00,
                'external_ref' => 'Paris External reference 4'
            ]
        );
        BusinessProjectParty::query()->updateOrCreate(
            ['account_name' => 'Business Project party 1 · Greta Rossi Juniperpoint · Juniperpoint'],
            [
                'account_name' => 'Business Project party 1 · Greta Rossi Juniperpoint · Juniperpoint',
                'phone_no' => 'Paris Phone 1',
                'city_name' => 'Greta Rossi Juniperpoint',
                'owner_name' => 'Greta Rossi Juniperpoint',
                'due_on' => '2026-12-19',
                'money_amount' => 3435.00
            ]
        );
        BusinessProjectParty::query()->updateOrCreate(
            ['account_name' => 'Business Project party 2 · Luca Berg Juniperpoint · Juniperpoint'],
            [
                'account_name' => 'Business Project party 2 · Luca Berg Juniperpoint · Juniperpoint',
                'phone_no' => 'Paris Phone 2',
                'city_name' => 'Luca Berg Juniperpoint',
                'owner_name' => 'Luca Berg Juniperpoint',
                'due_on' => '2026-12-20',
                'money_amount' => 3459.00
            ]
        );
        BusinessProjectParty::query()->updateOrCreate(
            ['account_name' => 'Business Project party 3 · Freya Rossi Juniperpoint · Juniperpoint'],
            [
                'account_name' => 'Business Project party 3 · Freya Rossi Juniperpoint · Juniperpoint',
                'phone_no' => 'Paris Phone 3',
                'city_name' => 'Freya Rossi Juniperpoint',
                'owner_name' => 'Freya Rossi Juniperpoint',
                'due_on' => '2026-12-21',
                'money_amount' => 3483.00
            ]
        );
        BusinessProjectParty::query()->updateOrCreate(
            ['account_name' => 'Business Project party 4 · Mateo Berg Juniperpoint · Juniperpoint'],
            [
                'account_name' => 'Business Project party 4 · Mateo Berg Juniperpoint · Juniperpoint',
                'phone_no' => 'Paris Phone 4',
                'city_name' => 'Mateo Berg Juniperpoint',
                'owner_name' => 'Mateo Berg Juniperpoint',
                'due_on' => '2026-12-22',
                'money_amount' => 3507.00
            ]
        );
        BusinessProjectCash::query()->updateOrCreate(
            ['money_title' => 'Business Project cash 1 · Clara Rossi Juniperpoint · Juniperpoint'],
            [
                'money_title' => 'Business Project cash 1 · Clara Rossi Juniperpoint · Juniperpoint',
                'payer_name' => 'Clara Rossi Juniperpoint',
                'issued_on' => '2026-12-19',
                'tax_amount' => 3446.00,
                'money_state' => 'draft',
                'currency_code' => 'Paris Currency 1'
            ]
        );
        BusinessProjectCash::query()->updateOrCreate(
            ['money_title' => 'Business Project cash 2 · Soren Berg Juniperpoint · Juniperpoint'],
            [
                'money_title' => 'Business Project cash 2 · Soren Berg Juniperpoint · Juniperpoint',
                'payer_name' => 'Soren Berg Juniperpoint',
                'issued_on' => '2026-12-20',
                'tax_amount' => 3470.00,
                'money_state' => 'sent',
                'currency_code' => 'Paris Currency 2'
            ]
        );
        BusinessProjectCash::query()->updateOrCreate(
            ['money_title' => 'Business Project cash 3 · Petra Rossi Juniperpoint · Juniperpoint'],
            [
                'money_title' => 'Business Project cash 3 · Petra Rossi Juniperpoint · Juniperpoint',
                'payer_name' => 'Petra Rossi Juniperpoint',
                'issued_on' => '2026-12-21',
                'tax_amount' => 3494.00,
                'money_state' => 'partial',
                'currency_code' => 'Paris Currency 3'
            ]
        );
        BusinessProjectCash::query()->updateOrCreate(
            ['money_title' => 'Business Project cash 4 · Nolan Berg Juniperpoint · Juniperpoint'],
            [
                'money_title' => 'Business Project cash 4 · Nolan Berg Juniperpoint · Juniperpoint',
                'payer_name' => 'Nolan Berg Juniperpoint',
                'issued_on' => '2026-12-22',
                'tax_amount' => 3518.00,
                'money_state' => 'paid',
                'currency_code' => 'Paris Currency 4'
            ]
        );
        BusinessProjectCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Project crew 1 · Elena Rossi Juniperpoint · Juniperpoint'],
            [
                'crew_name' => 'Business Project crew 1 · Elena Rossi Juniperpoint · Juniperpoint',
                'role_title' => 'Paris Role title 1',
                'shift_name' => 'open',
                'review_on' => '2026-12-19',
                'badge_code' => 'Paris Badge 1',
                'language_name' => 'Elena Rossi Juniperpoint'
            ]
        );
        BusinessProjectCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Project crew 2 · Jonas Berg Juniperpoint · Juniperpoint'],
            [
                'crew_name' => 'Business Project crew 2 · Jonas Berg Juniperpoint · Juniperpoint',
                'role_title' => 'Paris Role title 2',
                'shift_name' => 'mid',
                'review_on' => '2026-12-20',
                'badge_code' => 'Paris Badge 2',
                'language_name' => 'Jonas Berg Juniperpoint'
            ]
        );
        BusinessProjectCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Project crew 3 · Ines Rossi Juniperpoint · Juniperpoint'],
            [
                'crew_name' => 'Business Project crew 3 · Ines Rossi Juniperpoint · Juniperpoint',
                'role_title' => 'Paris Role title 3',
                'shift_name' => 'close',
                'review_on' => '2026-12-21',
                'badge_code' => 'Paris Badge 3',
                'language_name' => 'Ines Rossi Juniperpoint'
            ]
        );
        BusinessProjectCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Project crew 4 · Hugo Berg Juniperpoint · Juniperpoint'],
            [
                'crew_name' => 'Business Project crew 4 · Hugo Berg Juniperpoint · Juniperpoint',
                'role_title' => 'Paris Role title 4',
                'shift_name' => 'night',
                'review_on' => '2026-12-22',
                'badge_code' => 'Paris Badge 4',
                'language_name' => 'Hugo Berg Juniperpoint'
            ]
        );
        BusinessProjectSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Project supply 1 · Greta Rossi Juniperpoint · Juniperpoint'],
            [
                'supplier_name' => 'Business Project supply 1 · Greta Rossi Juniperpoint · Juniperpoint',
                'item_name' => 'Greta Rossi Juniperpoint',
                'pack_qty' => 38,
                'next_delivery' => '2026-12-19',
                'min_order' => 38,
                'warehouse_name' => 'Greta Rossi Juniperpoint'
            ]
        );
        BusinessProjectSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Project supply 2 · Luca Berg Juniperpoint · Juniperpoint'],
            [
                'supplier_name' => 'Business Project supply 2 · Luca Berg Juniperpoint · Juniperpoint',
                'item_name' => 'Luca Berg Juniperpoint',
                'pack_qty' => 43,
                'next_delivery' => '2026-12-20',
                'min_order' => 43,
                'warehouse_name' => 'Luca Berg Juniperpoint'
            ]
        );
        BusinessProjectSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Project supply 3 · Freya Rossi Juniperpoint · Juniperpoint'],
            [
                'supplier_name' => 'Business Project supply 3 · Freya Rossi Juniperpoint · Juniperpoint',
                'item_name' => 'Freya Rossi Juniperpoint',
                'pack_qty' => 48,
                'next_delivery' => '2026-12-21',
                'min_order' => 48,
                'warehouse_name' => 'Freya Rossi Juniperpoint'
            ]
        );
        BusinessProjectSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Project supply 4 · Mateo Berg Juniperpoint · Juniperpoint'],
            [
                'supplier_name' => 'Business Project supply 4 · Mateo Berg Juniperpoint · Juniperpoint',
                'item_name' => 'Mateo Berg Juniperpoint',
                'pack_qty' => 53,
                'next_delivery' => '2026-12-22',
                'min_order' => 53,
                'warehouse_name' => 'Mateo Berg Juniperpoint'
            ]
        );
        BusinessProjectDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Project diary 1 · Clara Rossi Juniperpoint · Juniperpoint'],
            [
                'entry_title' => 'Business Project diary 1 · Clara Rossi Juniperpoint · Juniperpoint',
                'happened_on' => '2026-12-19',
                'location_name' => 'Clara Rossi Juniperpoint',
                'follow_up_on' => '2026-12-19',
                'witness_name' => 'Clara Rossi Juniperpoint',
                'next_step' => 'Paris Next step 1'
            ]
        );
        BusinessProjectDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Project diary 2 · Soren Berg Juniperpoint · Juniperpoint'],
            [
                'entry_title' => 'Business Project diary 2 · Soren Berg Juniperpoint · Juniperpoint',
                'happened_on' => '2026-12-20',
                'location_name' => 'Soren Berg Juniperpoint',
                'follow_up_on' => '2026-12-20',
                'witness_name' => 'Soren Berg Juniperpoint',
                'next_step' => 'Paris Next step 2'
            ]
        );
        BusinessProjectDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Project diary 3 · Petra Rossi Juniperpoint · Juniperpoint'],
            [
                'entry_title' => 'Business Project diary 3 · Petra Rossi Juniperpoint · Juniperpoint',
                'happened_on' => '2026-12-21',
                'location_name' => 'Petra Rossi Juniperpoint',
                'follow_up_on' => '2026-12-21',
                'witness_name' => 'Petra Rossi Juniperpoint',
                'next_step' => 'Paris Next step 3'
            ]
        );
        BusinessProjectDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Project diary 4 · Nolan Berg Juniperpoint · Juniperpoint'],
            [
                'entry_title' => 'Business Project diary 4 · Nolan Berg Juniperpoint · Juniperpoint',
                'happened_on' => '2026-12-22',
                'location_name' => 'Nolan Berg Juniperpoint',
                'follow_up_on' => '2026-12-22',
                'witness_name' => 'Nolan Berg Juniperpoint',
                'next_step' => 'Paris Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-project-open'],
            [
                'title' => 'How Juniperpoint opens Business Project',
                'excerpt' => 'Juniperpoint in Paris: For local business in Paris, Juniperpoint uses Business Project instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Juniperpoint in Paris runs Business Project from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-project-monday'],
            [
                'title' => 'Business Project Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Project, then Money · Juniperpoint, then Diary · Juniperpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
