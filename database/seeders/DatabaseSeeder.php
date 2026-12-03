<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageKpiRecord;
use App\Models\GarageKpiParty;
use App\Models\GarageKpiCash;
use App\Models\GarageKpiCrew;
use App\Models\GarageKpiSupply;
use App\Models\GarageKpiDiary;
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
                'name' => 'Yarrowloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000750',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-kpi.test'],
            [
                'name' => 'Elena Horvat Yarrowloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000007501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-kpi.test'],
            [
                'name' => 'Jonas Silva Yarrowloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000007502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowloft',
            'legal_name' => 'Yarrowloft Garage KPI',
            'tagline' => 'Garage KPI in Dublin',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '850 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000750',
            'company_email' => 'hello@garage-kpi.test',
            'whatsapp' => '35300000750',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'YARR-0750',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageKpiRecord::query()->updateOrCreate(
            ['job_card' => 'Garage KPI record 1 · Elena Horvat Yarrowloft · Yarrowloft'],
            [
                'job_card' => 'Garage KPI record 1 · Elena Horvat Yarrowloft · Yarrowloft',
                'plate_no' => 'Dublin Plate 1',
                'due_on' => '2026-12-22',
                'channel_name' => 'Elena Horvat Yarrowloft',
                'window_end' => '2026-12-22 08:15:00',
                'external_ref' => 'Dublin External reference 1'
            ]
        );
        GarageKpiRecord::query()->updateOrCreate(
            ['job_card' => 'Garage KPI record 2 · Jonas Silva Yarrowloft · Yarrowloft'],
            [
                'job_card' => 'Garage KPI record 2 · Jonas Silva Yarrowloft · Yarrowloft',
                'plate_no' => 'Dublin Plate 2',
                'due_on' => '2026-12-23',
                'channel_name' => 'Jonas Silva Yarrowloft',
                'window_end' => '2026-12-23 09:15:00',
                'external_ref' => 'Dublin External reference 2'
            ]
        );
        GarageKpiRecord::query()->updateOrCreate(
            ['job_card' => 'Garage KPI record 3 · Ines Horvat Yarrowloft · Yarrowloft'],
            [
                'job_card' => 'Garage KPI record 3 · Ines Horvat Yarrowloft · Yarrowloft',
                'plate_no' => 'Dublin Plate 3',
                'due_on' => '2026-12-24',
                'channel_name' => 'Ines Horvat Yarrowloft',
                'window_end' => '2026-12-24 10:15:00',
                'external_ref' => 'Dublin External reference 3'
            ]
        );
        GarageKpiRecord::query()->updateOrCreate(
            ['job_card' => 'Garage KPI record 4 · Hugo Silva Yarrowloft · Yarrowloft'],
            [
                'job_card' => 'Garage KPI record 4 · Hugo Silva Yarrowloft · Yarrowloft',
                'plate_no' => 'Dublin Plate 4',
                'due_on' => '2026-12-25',
                'channel_name' => 'Hugo Silva Yarrowloft',
                'window_end' => '2026-12-25 11:15:00',
                'external_ref' => 'Dublin External reference 4'
            ]
        );
        GarageKpiParty::query()->updateOrCreate(
            ['account_name' => 'Garage KPI party 1 · Greta Horvat Yarrowloft · Yarrowloft'],
            [
                'account_name' => 'Garage KPI party 1 · Greta Horvat Yarrowloft · Yarrowloft',
                'contact_name' => 'Greta Horvat Yarrowloft',
                'due_on' => '2026-12-22',
                'quantity_count' => 32,
                'handler_name' => 'Greta Horvat Yarrowloft',
                'sequence_no' => 32
            ]
        );
        GarageKpiParty::query()->updateOrCreate(
            ['account_name' => 'Garage KPI party 2 · Luca Silva Yarrowloft · Yarrowloft'],
            [
                'account_name' => 'Garage KPI party 2 · Luca Silva Yarrowloft · Yarrowloft',
                'contact_name' => 'Luca Silva Yarrowloft',
                'due_on' => '2026-12-23',
                'quantity_count' => 37,
                'handler_name' => 'Luca Silva Yarrowloft',
                'sequence_no' => 37
            ]
        );
        GarageKpiParty::query()->updateOrCreate(
            ['account_name' => 'Garage KPI party 3 · Freya Horvat Yarrowloft · Yarrowloft'],
            [
                'account_name' => 'Garage KPI party 3 · Freya Horvat Yarrowloft · Yarrowloft',
                'contact_name' => 'Freya Horvat Yarrowloft',
                'due_on' => '2026-12-24',
                'quantity_count' => 42,
                'handler_name' => 'Freya Horvat Yarrowloft',
                'sequence_no' => 42
            ]
        );
        GarageKpiParty::query()->updateOrCreate(
            ['account_name' => 'Garage KPI party 4 · Mateo Silva Yarrowloft · Yarrowloft'],
            [
                'account_name' => 'Garage KPI party 4 · Mateo Silva Yarrowloft · Yarrowloft',
                'contact_name' => 'Mateo Silva Yarrowloft',
                'due_on' => '2026-12-25',
                'quantity_count' => 47,
                'handler_name' => 'Mateo Silva Yarrowloft',
                'sequence_no' => 47
            ]
        );
        GarageKpiCash::query()->updateOrCreate(
            ['payer_name' => 'Garage KPI cash 1 · Clara Horvat Yarrowloft · Yarrowloft'],
            [
                'payer_name' => 'Garage KPI cash 1 · Clara Horvat Yarrowloft · Yarrowloft',
                'reference_code' => 'Dublin Reference 1',
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'late_fee' => 4712.00,
                'approved_flag' => true
            ]
        );
        GarageKpiCash::query()->updateOrCreate(
            ['payer_name' => 'Garage KPI cash 2 · Soren Silva Yarrowloft · Yarrowloft'],
            [
                'payer_name' => 'Garage KPI cash 2 · Soren Silva Yarrowloft · Yarrowloft',
                'reference_code' => 'Dublin Reference 2',
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'late_fee' => 4736.00,
                'approved_flag' => false
            ]
        );
        GarageKpiCash::query()->updateOrCreate(
            ['payer_name' => 'Garage KPI cash 3 · Petra Horvat Yarrowloft · Yarrowloft'],
            [
                'payer_name' => 'Garage KPI cash 3 · Petra Horvat Yarrowloft · Yarrowloft',
                'reference_code' => 'Dublin Reference 3',
                'chase_on' => '2026-12-24',
                'receipt_sent' => true,
                'late_fee' => 4760.00,
                'approved_flag' => true
            ]
        );
        GarageKpiCash::query()->updateOrCreate(
            ['payer_name' => 'Garage KPI cash 4 · Nolan Silva Yarrowloft · Yarrowloft'],
            [
                'payer_name' => 'Garage KPI cash 4 · Nolan Silva Yarrowloft · Yarrowloft',
                'reference_code' => 'Dublin Reference 4',
                'chase_on' => '2026-12-25',
                'receipt_sent' => false,
                'late_fee' => 4784.00,
                'approved_flag' => false
            ]
        );
        GarageKpiCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage KPI crew 1 · Elena Horvat Yarrowloft · Yarrowloft'],
            [
                'phone_no' => 'Garage KPI crew 1 · Elena Horvat Yarrowloft · Yarrowloft',
                'station_name' => 'Elena Horvat Yarrowloft',
                'skill_name' => 'Elena Horvat Yarrowloft',
                'emergency_name' => 'Elena Horvat Yarrowloft',
                'shift_name' => 'open',
                'hourly_rate' => 4723.00
            ]
        );
        GarageKpiCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage KPI crew 2 · Jonas Silva Yarrowloft · Yarrowloft'],
            [
                'phone_no' => 'Garage KPI crew 2 · Jonas Silva Yarrowloft · Yarrowloft',
                'station_name' => 'Jonas Silva Yarrowloft',
                'skill_name' => 'Jonas Silva Yarrowloft',
                'emergency_name' => 'Jonas Silva Yarrowloft',
                'shift_name' => 'mid',
                'hourly_rate' => 4747.00
            ]
        );
        GarageKpiCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage KPI crew 3 · Ines Horvat Yarrowloft · Yarrowloft'],
            [
                'phone_no' => 'Garage KPI crew 3 · Ines Horvat Yarrowloft · Yarrowloft',
                'station_name' => 'Ines Horvat Yarrowloft',
                'skill_name' => 'Ines Horvat Yarrowloft',
                'emergency_name' => 'Ines Horvat Yarrowloft',
                'shift_name' => 'close',
                'hourly_rate' => 4771.00
            ]
        );
        GarageKpiCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage KPI crew 4 · Hugo Silva Yarrowloft · Yarrowloft'],
            [
                'phone_no' => 'Garage KPI crew 4 · Hugo Silva Yarrowloft · Yarrowloft',
                'station_name' => 'Hugo Silva Yarrowloft',
                'skill_name' => 'Hugo Silva Yarrowloft',
                'emergency_name' => 'Hugo Silva Yarrowloft',
                'shift_name' => 'night',
                'hourly_rate' => 4795.00
            ]
        );
        GarageKpiSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage KPI supply 1 · Greta Horvat Yarrowloft · Yarrowloft'],
            [
                'sku_code' => 'Garage KPI supply 1 · Greta Horvat Yarrowloft · Yarrowloft',
                'pack_qty' => 32,
                'lead_days' => 32,
                'contact_name' => 'Greta Horvat Yarrowloft',
                'warehouse_name' => 'Greta Horvat Yarrowloft',
                'supply_note' => 'Garage KPI supply 1 · Greta Horvat Yarrowloft · Yarrowloft is a automotive row for Yarrowloft in Dublin, Ireland. The amount on this row is 4734.00 EUR. It belongs on the Suppliers · Garage KPI book and is not reused by another application.'
            ]
        );
        GarageKpiSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage KPI supply 2 · Luca Silva Yarrowloft · Yarrowloft'],
            [
                'sku_code' => 'Garage KPI supply 2 · Luca Silva Yarrowloft · Yarrowloft',
                'pack_qty' => 37,
                'lead_days' => 37,
                'contact_name' => 'Luca Silva Yarrowloft',
                'warehouse_name' => 'Luca Silva Yarrowloft',
                'supply_note' => 'Garage KPI supply 2 · Luca Silva Yarrowloft · Yarrowloft is a automotive row for Yarrowloft in Dublin, Ireland. The amount on this row is 4758.00 EUR. It belongs on the Suppliers · Garage KPI book and is not reused by another application.'
            ]
        );
        GarageKpiSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage KPI supply 3 · Freya Horvat Yarrowloft · Yarrowloft'],
            [
                'sku_code' => 'Garage KPI supply 3 · Freya Horvat Yarrowloft · Yarrowloft',
                'pack_qty' => 42,
                'lead_days' => 42,
                'contact_name' => 'Freya Horvat Yarrowloft',
                'warehouse_name' => 'Freya Horvat Yarrowloft',
                'supply_note' => 'Garage KPI supply 3 · Freya Horvat Yarrowloft · Yarrowloft is a automotive row for Yarrowloft in Dublin, Ireland. The amount on this row is 4782.00 EUR. It belongs on the Suppliers · Garage KPI book and is not reused by another application.'
            ]
        );
        GarageKpiSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage KPI supply 4 · Mateo Silva Yarrowloft · Yarrowloft'],
            [
                'sku_code' => 'Garage KPI supply 4 · Mateo Silva Yarrowloft · Yarrowloft',
                'pack_qty' => 47,
                'lead_days' => 47,
                'contact_name' => 'Mateo Silva Yarrowloft',
                'warehouse_name' => 'Mateo Silva Yarrowloft',
                'supply_note' => 'Garage KPI supply 4 · Mateo Silva Yarrowloft · Yarrowloft is a automotive row for Yarrowloft in Dublin, Ireland. The amount on this row is 4806.00 EUR. It belongs on the Suppliers · Garage KPI book and is not reused by another application.'
            ]
        );
        GarageKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage KPI diary 1 · Clara Horvat Yarrowloft · Yarrowloft'],
            [
                'owner_name' => 'Garage KPI diary 1 · Clara Horvat Yarrowloft · Yarrowloft',
                'entry_body' => 'Garage KPI diary 1 · Clara Horvat Yarrowloft · Yarrowloft is a automotive row for Yarrowloft in Dublin, Ireland. The amount on this row is 4745.00 EUR. It belongs on the Diary · Yarrowloft book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'Dublin File reference 1',
                'minutes_spent' => 32,
                'happened_at' => '2026-12-22 08:15:00'
            ]
        );
        GarageKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage KPI diary 2 · Soren Silva Yarrowloft · Yarrowloft'],
            [
                'owner_name' => 'Garage KPI diary 2 · Soren Silva Yarrowloft · Yarrowloft',
                'entry_body' => 'Garage KPI diary 2 · Soren Silva Yarrowloft · Yarrowloft is a automotive row for Yarrowloft in Dublin, Ireland. The amount on this row is 4769.00 EUR. It belongs on the Diary · Yarrowloft book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'Dublin File reference 2',
                'minutes_spent' => 37,
                'happened_at' => '2026-12-23 09:15:00'
            ]
        );
        GarageKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage KPI diary 3 · Petra Horvat Yarrowloft · Yarrowloft'],
            [
                'owner_name' => 'Garage KPI diary 3 · Petra Horvat Yarrowloft · Yarrowloft',
                'entry_body' => 'Garage KPI diary 3 · Petra Horvat Yarrowloft · Yarrowloft is a automotive row for Yarrowloft in Dublin, Ireland. The amount on this row is 4793.00 EUR. It belongs on the Diary · Yarrowloft book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'Dublin File reference 3',
                'minutes_spent' => 42,
                'happened_at' => '2026-12-24 10:15:00'
            ]
        );
        GarageKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage KPI diary 4 · Nolan Silva Yarrowloft · Yarrowloft'],
            [
                'owner_name' => 'Garage KPI diary 4 · Nolan Silva Yarrowloft · Yarrowloft',
                'entry_body' => 'Garage KPI diary 4 · Nolan Silva Yarrowloft · Yarrowloft is a automotive row for Yarrowloft in Dublin, Ireland. The amount on this row is 4817.00 EUR. It belongs on the Diary · Yarrowloft book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'Dublin File reference 4',
                'minutes_spent' => 47,
                'happened_at' => '2026-12-25 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-kpi-open'],
            [
                'title' => 'How Yarrowloft opens Garage KPI',
                'excerpt' => 'Dublin is where Yarrowloft put Garage KPI. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Yarrowloft in Dublin runs Garage KPI from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-kpi-monday'],
            [
                'title' => 'Garage KPI Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage KPI, then Money · Yarrowloft, then Diary · Yarrowloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
