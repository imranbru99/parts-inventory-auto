<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PartsInventoryAutoRecord;
use App\Models\PartsInventoryAutoParty;
use App\Models\PartsInventoryAutoCash;
use App\Models\PartsInventoryAutoCrew;
use App\Models\PartsInventoryAutoSupply;
use App\Models\PartsInventoryAutoDiary;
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
                'name' => 'Groveloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000733',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@parts-inventory-auto.test'],
            [
                'name' => 'Hana Park Groveloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000007331',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@parts-inventory-auto.test'],
            [
                'name' => 'Kenji Kim Groveloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000007332',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Groveloft',
            'legal_name' => 'Groveloft Parts Inventory Auto',
            'tagline' => 'Parts Inventory Auto in Hanoi',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '833 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000733',
            'company_email' => 'hello@parts-inventory-auto.test',
            'whatsapp' => '8400000733',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'GROV-0733',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PartsInventoryAutoRecord::query()->updateOrCreate(
            ['sku_code' => 'Parts Inventory Auto record 1 · Hana Park Groveloft · Groveloft'],
            [
                'sku_code' => 'Parts Inventory Auto record 1 · Hana Park Groveloft · Groveloft',
                'bin_code' => 'Hanoi Bin 1',
                'unit_cost' => 4367.00,
                'odometer_km' => 15,
                'owner_name' => 'Hana Park Groveloft',
                'location_name' => 'Hana Park Groveloft'
            ]
        );
        PartsInventoryAutoRecord::query()->updateOrCreate(
            ['sku_code' => 'Parts Inventory Auto record 2 · Kenji Kim Groveloft · Groveloft'],
            [
                'sku_code' => 'Parts Inventory Auto record 2 · Kenji Kim Groveloft · Groveloft',
                'bin_code' => 'Hanoi Bin 2',
                'unit_cost' => 4391.00,
                'odometer_km' => 20,
                'owner_name' => 'Kenji Kim Groveloft',
                'location_name' => 'Kenji Kim Groveloft'
            ]
        );
        PartsInventoryAutoRecord::query()->updateOrCreate(
            ['sku_code' => 'Parts Inventory Auto record 3 · Mei Park Groveloft · Groveloft'],
            [
                'sku_code' => 'Parts Inventory Auto record 3 · Mei Park Groveloft · Groveloft',
                'bin_code' => 'Hanoi Bin 3',
                'unit_cost' => 4415.00,
                'odometer_km' => 25,
                'owner_name' => 'Mei Park Groveloft',
                'location_name' => 'Mei Park Groveloft'
            ]
        );
        PartsInventoryAutoRecord::query()->updateOrCreate(
            ['sku_code' => 'Parts Inventory Auto record 4 · Sora Kim Groveloft · Groveloft'],
            [
                'sku_code' => 'Parts Inventory Auto record 4 · Sora Kim Groveloft · Groveloft',
                'bin_code' => 'Hanoi Bin 4',
                'unit_cost' => 4439.00,
                'odometer_km' => 30,
                'owner_name' => 'Sora Kim Groveloft',
                'location_name' => 'Sora Kim Groveloft'
            ]
        );
        PartsInventoryAutoParty::query()->updateOrCreate(
            ['account_name' => 'Parts Inventory Auto party 1 · Minh Park Groveloft · Groveloft'],
            [
                'account_name' => 'Parts Inventory Auto party 1 · Minh Park Groveloft · Groveloft',
                'contact_name' => 'Minh Park Groveloft',
                'due_on' => '2026-12-05',
                'priority_band' => 'low',
                'channel_name' => 'Minh Park Groveloft',
                'window_end' => '2026-12-05 08:15:00'
            ]
        );
        PartsInventoryAutoParty::query()->updateOrCreate(
            ['account_name' => 'Parts Inventory Auto party 2 · Aya Kim Groveloft · Groveloft'],
            [
                'account_name' => 'Parts Inventory Auto party 2 · Aya Kim Groveloft · Groveloft',
                'contact_name' => 'Aya Kim Groveloft',
                'due_on' => '2026-12-06',
                'priority_band' => 'normal',
                'channel_name' => 'Aya Kim Groveloft',
                'window_end' => '2026-12-06 09:15:00'
            ]
        );
        PartsInventoryAutoParty::query()->updateOrCreate(
            ['account_name' => 'Parts Inventory Auto party 3 · Wei Park Groveloft · Groveloft'],
            [
                'account_name' => 'Parts Inventory Auto party 3 · Wei Park Groveloft · Groveloft',
                'contact_name' => 'Wei Park Groveloft',
                'due_on' => '2026-12-07',
                'priority_band' => 'high',
                'channel_name' => 'Wei Park Groveloft',
                'window_end' => '2026-12-07 10:15:00'
            ]
        );
        PartsInventoryAutoParty::query()->updateOrCreate(
            ['account_name' => 'Parts Inventory Auto party 4 · Haruto Kim Groveloft · Groveloft'],
            [
                'account_name' => 'Parts Inventory Auto party 4 · Haruto Kim Groveloft · Groveloft',
                'contact_name' => 'Haruto Kim Groveloft',
                'due_on' => '2026-12-08',
                'priority_band' => 'urgent',
                'channel_name' => 'Haruto Kim Groveloft',
                'window_end' => '2026-12-08 11:15:00'
            ]
        );
        PartsInventoryAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Parts Inventory Auto cash 1 · Linh Park Groveloft · Groveloft'],
            [
                'payer_name' => 'Parts Inventory Auto cash 1 · Linh Park Groveloft · Groveloft',
                'tax_amount' => 4389.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-05',
                'receipt_sent' => true,
                'currency_code' => 'Hanoi Currency 1'
            ]
        );
        PartsInventoryAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Parts Inventory Auto cash 2 · Jiwoo Kim Groveloft · Groveloft'],
            [
                'payer_name' => 'Parts Inventory Auto cash 2 · Jiwoo Kim Groveloft · Groveloft',
                'tax_amount' => 4413.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-06',
                'receipt_sent' => false,
                'currency_code' => 'Hanoi Currency 2'
            ]
        );
        PartsInventoryAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Parts Inventory Auto cash 3 · An Park Groveloft · Groveloft'],
            [
                'payer_name' => 'Parts Inventory Auto cash 3 · An Park Groveloft · Groveloft',
                'tax_amount' => 4437.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-07',
                'receipt_sent' => true,
                'currency_code' => 'Hanoi Currency 3'
            ]
        );
        PartsInventoryAutoCash::query()->updateOrCreate(
            ['payer_name' => 'Parts Inventory Auto cash 4 · Riku Kim Groveloft · Groveloft'],
            [
                'payer_name' => 'Parts Inventory Auto cash 4 · Riku Kim Groveloft · Groveloft',
                'tax_amount' => 4461.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-08',
                'receipt_sent' => false,
                'currency_code' => 'Hanoi Currency 4'
            ]
        );
        PartsInventoryAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Parts Inventory Auto crew 1 · Hana Park Groveloft · Groveloft'],
            [
                'role_title' => 'Parts Inventory Auto crew 1 · Hana Park Groveloft · Groveloft',
                'hours_week' => 15,
                'station_name' => 'Hana Park Groveloft',
                'review_on' => '2026-12-05',
                'badge_code' => 'Hanoi Badge 1',
                'emergency_name' => 'Hana Park Groveloft'
            ]
        );
        PartsInventoryAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Parts Inventory Auto crew 2 · Kenji Kim Groveloft · Groveloft'],
            [
                'role_title' => 'Parts Inventory Auto crew 2 · Kenji Kim Groveloft · Groveloft',
                'hours_week' => 20,
                'station_name' => 'Kenji Kim Groveloft',
                'review_on' => '2026-12-06',
                'badge_code' => 'Hanoi Badge 2',
                'emergency_name' => 'Kenji Kim Groveloft'
            ]
        );
        PartsInventoryAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Parts Inventory Auto crew 3 · Mei Park Groveloft · Groveloft'],
            [
                'role_title' => 'Parts Inventory Auto crew 3 · Mei Park Groveloft · Groveloft',
                'hours_week' => 25,
                'station_name' => 'Mei Park Groveloft',
                'review_on' => '2026-12-07',
                'badge_code' => 'Hanoi Badge 3',
                'emergency_name' => 'Mei Park Groveloft'
            ]
        );
        PartsInventoryAutoCrew::query()->updateOrCreate(
            ['role_title' => 'Parts Inventory Auto crew 4 · Sora Kim Groveloft · Groveloft'],
            [
                'role_title' => 'Parts Inventory Auto crew 4 · Sora Kim Groveloft · Groveloft',
                'hours_week' => 30,
                'station_name' => 'Sora Kim Groveloft',
                'review_on' => '2026-12-08',
                'badge_code' => 'Hanoi Badge 4',
                'emergency_name' => 'Sora Kim Groveloft'
            ]
        );
        PartsInventoryAutoSupply::query()->updateOrCreate(
            ['item_name' => 'Parts Inventory Auto supply 1 · Minh Park Groveloft · Groveloft'],
            [
                'item_name' => 'Parts Inventory Auto supply 1 · Minh Park Groveloft · Groveloft',
                'contact_name' => 'Minh Park Groveloft',
                'min_order' => 15,
                'quality_ok' => true,
                'warehouse_name' => 'Minh Park Groveloft',
                'tax_number' => 'Hanoi Tax number 1'
            ]
        );
        PartsInventoryAutoSupply::query()->updateOrCreate(
            ['item_name' => 'Parts Inventory Auto supply 2 · Aya Kim Groveloft · Groveloft'],
            [
                'item_name' => 'Parts Inventory Auto supply 2 · Aya Kim Groveloft · Groveloft',
                'contact_name' => 'Aya Kim Groveloft',
                'min_order' => 20,
                'quality_ok' => false,
                'warehouse_name' => 'Aya Kim Groveloft',
                'tax_number' => 'Hanoi Tax number 2'
            ]
        );
        PartsInventoryAutoSupply::query()->updateOrCreate(
            ['item_name' => 'Parts Inventory Auto supply 3 · Wei Park Groveloft · Groveloft'],
            [
                'item_name' => 'Parts Inventory Auto supply 3 · Wei Park Groveloft · Groveloft',
                'contact_name' => 'Wei Park Groveloft',
                'min_order' => 25,
                'quality_ok' => true,
                'warehouse_name' => 'Wei Park Groveloft',
                'tax_number' => 'Hanoi Tax number 3'
            ]
        );
        PartsInventoryAutoSupply::query()->updateOrCreate(
            ['item_name' => 'Parts Inventory Auto supply 4 · Haruto Kim Groveloft · Groveloft'],
            [
                'item_name' => 'Parts Inventory Auto supply 4 · Haruto Kim Groveloft · Groveloft',
                'contact_name' => 'Haruto Kim Groveloft',
                'min_order' => 30,
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Kim Groveloft',
                'tax_number' => 'Hanoi Tax number 4'
            ]
        );
        PartsInventoryAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Parts Inventory Auto diary 1 · Linh Park Groveloft · Groveloft'],
            [
                'owner_name' => 'Parts Inventory Auto diary 1 · Linh Park Groveloft · Groveloft',
                'location_name' => 'Linh Park Groveloft',
                'entry_body' => 'Parts Inventory Auto diary 1 · Linh Park Groveloft · Groveloft is a automotive row for Groveloft in Hanoi, Vietnam. The amount on this row is 4422.00 VND. It belongs on the Diary · Groveloft book and is not reused by another application.',
                'severity' => 'info',
                'next_step' => 'Hanoi Next step 1',
                'happened_at' => '2026-12-05 08:15:00'
            ]
        );
        PartsInventoryAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Parts Inventory Auto diary 2 · Jiwoo Kim Groveloft · Groveloft'],
            [
                'owner_name' => 'Parts Inventory Auto diary 2 · Jiwoo Kim Groveloft · Groveloft',
                'location_name' => 'Jiwoo Kim Groveloft',
                'entry_body' => 'Parts Inventory Auto diary 2 · Jiwoo Kim Groveloft · Groveloft is a automotive row for Groveloft in Hanoi, Vietnam. The amount on this row is 4446.00 VND. It belongs on the Diary · Groveloft book and is not reused by another application.',
                'severity' => 'watch',
                'next_step' => 'Hanoi Next step 2',
                'happened_at' => '2026-12-06 09:15:00'
            ]
        );
        PartsInventoryAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Parts Inventory Auto diary 3 · An Park Groveloft · Groveloft'],
            [
                'owner_name' => 'Parts Inventory Auto diary 3 · An Park Groveloft · Groveloft',
                'location_name' => 'An Park Groveloft',
                'entry_body' => 'Parts Inventory Auto diary 3 · An Park Groveloft · Groveloft is a automotive row for Groveloft in Hanoi, Vietnam. The amount on this row is 4470.00 VND. It belongs on the Diary · Groveloft book and is not reused by another application.',
                'severity' => 'act',
                'next_step' => 'Hanoi Next step 3',
                'happened_at' => '2026-12-07 10:15:00'
            ]
        );
        PartsInventoryAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Parts Inventory Auto diary 4 · Riku Kim Groveloft · Groveloft'],
            [
                'owner_name' => 'Parts Inventory Auto diary 4 · Riku Kim Groveloft · Groveloft',
                'location_name' => 'Riku Kim Groveloft',
                'entry_body' => 'Parts Inventory Auto diary 4 · Riku Kim Groveloft · Groveloft is a automotive row for Groveloft in Hanoi, Vietnam. The amount on this row is 4494.00 VND. It belongs on the Diary · Groveloft book and is not reused by another application.',
                'severity' => 'stop',
                'next_step' => 'Hanoi Next step 4',
                'happened_at' => '2026-12-08 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'parts-inventory-auto-open'],
            [
                'title' => 'How Groveloft opens Parts Inventory Auto',
                'excerpt' => 'Open Groveloft when the garage in Hanoi needs Parts Inventory Auto handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Groveloft in Hanoi runs Parts Inventory Auto from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'parts-inventory-auto-monday'],
            [
                'title' => 'Parts Inventory Auto Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Parts Inventory Auto, then Money · Groveloft, then Diary · Groveloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
