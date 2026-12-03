<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleWhiteLabelRecord;
use App\Models\WholesaleWhiteLabelParty;
use App\Models\WholesaleWhiteLabelCash;
use App\Models\WholesaleWhiteLabelCrew;
use App\Models\WholesaleWhiteLabelSupply;
use App\Models\WholesaleWhiteLabelDiary;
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
                'name' => 'Amberdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000813',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-white-label.test'],
            [
                'name' => 'Amara Diallo Amberdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000008131',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-white-label.test'],
            [
                'name' => 'Chika Bello Amberdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000008132',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberdock',
            'legal_name' => 'Amberdock Wholesale White Label',
            'tagline' => 'Wholesale White Label in Lagos',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '913 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000813',
            'company_email' => 'hello@wholesale-white-label.test',
            'whatsapp' => '23400000813',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'AMBE-0813',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleWhiteLabelRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale White Label record 1 · Amara Diallo Amberdock · Amberdock'],
            [
                'order_no' => 'Wholesale White Label record 1 · Amara Diallo Amberdock · Amberdock',
                'account_name' => 'Amara Diallo Amberdock',
                'channel_name' => 'Amara Diallo Amberdock',
                'handler_name' => 'Amara Diallo Amberdock',
                'tax_amount' => 1087.00,
                'condition_note' => 'Wholesale White Label record 1 · Amara Diallo Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1087.00 NGN. It belongs on the Wholesale White Label book and is not reused by another application.'
            ]
        );
        WholesaleWhiteLabelRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale White Label record 2 · Chika Bello Amberdock · Amberdock'],
            [
                'order_no' => 'Wholesale White Label record 2 · Chika Bello Amberdock · Amberdock',
                'account_name' => 'Chika Bello Amberdock',
                'channel_name' => 'Chika Bello Amberdock',
                'handler_name' => 'Chika Bello Amberdock',
                'tax_amount' => 1111.00,
                'condition_note' => 'Wholesale White Label record 2 · Chika Bello Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1111.00 NGN. It belongs on the Wholesale White Label book and is not reused by another application.'
            ]
        );
        WholesaleWhiteLabelRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale White Label record 3 · Kwame Diallo Amberdock · Amberdock'],
            [
                'order_no' => 'Wholesale White Label record 3 · Kwame Diallo Amberdock · Amberdock',
                'account_name' => 'Kwame Diallo Amberdock',
                'channel_name' => 'Kwame Diallo Amberdock',
                'handler_name' => 'Kwame Diallo Amberdock',
                'tax_amount' => 1135.00,
                'condition_note' => 'Wholesale White Label record 3 · Kwame Diallo Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1135.00 NGN. It belongs on the Wholesale White Label book and is not reused by another application.'
            ]
        );
        WholesaleWhiteLabelRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale White Label record 4 · Amina Bello Amberdock · Amberdock'],
            [
                'order_no' => 'Wholesale White Label record 4 · Amina Bello Amberdock · Amberdock',
                'account_name' => 'Amina Bello Amberdock',
                'channel_name' => 'Amina Bello Amberdock',
                'handler_name' => 'Amina Bello Amberdock',
                'tax_amount' => 1159.00,
                'condition_note' => 'Wholesale White Label record 4 · Amina Bello Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1159.00 NGN. It belongs on the Wholesale White Label book and is not reused by another application.'
            ]
        );
        WholesaleWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale White Label party 1 · Jelani Diallo Amberdock · Amberdock'],
            [
                'account_name' => 'Wholesale White Label party 1 · Jelani Diallo Amberdock · Amberdock',
                'contact_name' => 'Jelani Diallo Amberdock',
                'channel_name' => 'Jelani Diallo Amberdock',
                'approved_flag' => true,
                'condition_note' => 'Wholesale White Label party 1 · Jelani Diallo Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1098.00 NGN. It belongs on the Accounts · Wholesale White Label book and is not reused by another application.',
                'sequence_no' => 5
            ]
        );
        WholesaleWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale White Label party 2 · Zuri Bello Amberdock · Amberdock'],
            [
                'account_name' => 'Wholesale White Label party 2 · Zuri Bello Amberdock · Amberdock',
                'contact_name' => 'Zuri Bello Amberdock',
                'channel_name' => 'Zuri Bello Amberdock',
                'approved_flag' => false,
                'condition_note' => 'Wholesale White Label party 2 · Zuri Bello Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1122.00 NGN. It belongs on the Accounts · Wholesale White Label book and is not reused by another application.',
                'sequence_no' => 10
            ]
        );
        WholesaleWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale White Label party 3 · Kofi Diallo Amberdock · Amberdock'],
            [
                'account_name' => 'Wholesale White Label party 3 · Kofi Diallo Amberdock · Amberdock',
                'contact_name' => 'Kofi Diallo Amberdock',
                'channel_name' => 'Kofi Diallo Amberdock',
                'approved_flag' => true,
                'condition_note' => 'Wholesale White Label party 3 · Kofi Diallo Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1146.00 NGN. It belongs on the Accounts · Wholesale White Label book and is not reused by another application.',
                'sequence_no' => 15
            ]
        );
        WholesaleWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale White Label party 4 · Ayo Bello Amberdock · Amberdock'],
            [
                'account_name' => 'Wholesale White Label party 4 · Ayo Bello Amberdock · Amberdock',
                'contact_name' => 'Ayo Bello Amberdock',
                'channel_name' => 'Ayo Bello Amberdock',
                'approved_flag' => false,
                'condition_note' => 'Wholesale White Label party 4 · Ayo Bello Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1170.00 NGN. It belongs on the Accounts · Wholesale White Label book and is not reused by another application.',
                'sequence_no' => 20
            ]
        );
        WholesaleWhiteLabelCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale White Label cash 1 · Imani Diallo Amberdock · Amberdock'],
            [
                'reference_code' => 'Wholesale White Label cash 1 · Imani Diallo Amberdock · Amberdock',
                'chase_on' => '2026-12-04',
                'money_note' => 'Wholesale White Label cash 1 · Imani Diallo Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1109.00 NGN. It belongs on the Money · Amberdock book and is not reused by another application.',
                'issued_on' => '2026-12-04',
                'paid_amount' => 1109.00,
                'method_name' => 'cash'
            ]
        );
        WholesaleWhiteLabelCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale White Label cash 2 · Thabo Bello Amberdock · Amberdock'],
            [
                'reference_code' => 'Wholesale White Label cash 2 · Thabo Bello Amberdock · Amberdock',
                'chase_on' => '2026-12-05',
                'money_note' => 'Wholesale White Label cash 2 · Thabo Bello Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1133.00 NGN. It belongs on the Money · Amberdock book and is not reused by another application.',
                'issued_on' => '2026-12-05',
                'paid_amount' => 1133.00,
                'method_name' => 'card'
            ]
        );
        WholesaleWhiteLabelCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale White Label cash 3 · Nia Diallo Amberdock · Amberdock'],
            [
                'reference_code' => 'Wholesale White Label cash 3 · Nia Diallo Amberdock · Amberdock',
                'chase_on' => '2026-12-06',
                'money_note' => 'Wholesale White Label cash 3 · Nia Diallo Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1157.00 NGN. It belongs on the Money · Amberdock book and is not reused by another application.',
                'issued_on' => '2026-12-06',
                'paid_amount' => 1157.00,
                'method_name' => 'transfer'
            ]
        );
        WholesaleWhiteLabelCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale White Label cash 4 · Sefu Bello Amberdock · Amberdock'],
            [
                'reference_code' => 'Wholesale White Label cash 4 · Sefu Bello Amberdock · Amberdock',
                'chase_on' => '2026-12-07',
                'money_note' => 'Wholesale White Label cash 4 · Sefu Bello Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1181.00 NGN. It belongs on the Money · Amberdock book and is not reused by another application.',
                'issued_on' => '2026-12-07',
                'paid_amount' => 1181.00,
                'method_name' => 'credit'
            ]
        );
        WholesaleWhiteLabelCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale White Label crew 1 · Amara Diallo Amberdock · Amberdock'],
            [
                'station_name' => 'Wholesale White Label crew 1 · Amara Diallo Amberdock · Amberdock',
                'review_on' => '2026-12-04',
                'crew_note' => 'Wholesale White Label crew 1 · Amara Diallo Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1120.00 NGN. It belongs on the Crew · Lagos book and is not reused by another application.',
                'language_name' => 'Amara Diallo Amberdock',
                'shift_name' => 'open',
                'active_crew' => true
            ]
        );
        WholesaleWhiteLabelCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale White Label crew 2 · Chika Bello Amberdock · Amberdock'],
            [
                'station_name' => 'Wholesale White Label crew 2 · Chika Bello Amberdock · Amberdock',
                'review_on' => '2026-12-05',
                'crew_note' => 'Wholesale White Label crew 2 · Chika Bello Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1144.00 NGN. It belongs on the Crew · Lagos book and is not reused by another application.',
                'language_name' => 'Chika Bello Amberdock',
                'shift_name' => 'mid',
                'active_crew' => false
            ]
        );
        WholesaleWhiteLabelCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale White Label crew 3 · Kwame Diallo Amberdock · Amberdock'],
            [
                'station_name' => 'Wholesale White Label crew 3 · Kwame Diallo Amberdock · Amberdock',
                'review_on' => '2026-12-06',
                'crew_note' => 'Wholesale White Label crew 3 · Kwame Diallo Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1168.00 NGN. It belongs on the Crew · Lagos book and is not reused by another application.',
                'language_name' => 'Kwame Diallo Amberdock',
                'shift_name' => 'close',
                'active_crew' => true
            ]
        );
        WholesaleWhiteLabelCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale White Label crew 4 · Amina Bello Amberdock · Amberdock'],
            [
                'station_name' => 'Wholesale White Label crew 4 · Amina Bello Amberdock · Amberdock',
                'review_on' => '2026-12-07',
                'crew_note' => 'Wholesale White Label crew 4 · Amina Bello Amberdock · Amberdock is a wholesale row for Amberdock in Lagos, Nigeria. The amount on this row is 1192.00 NGN. It belongs on the Crew · Lagos book and is not reused by another application.',
                'language_name' => 'Amina Bello Amberdock',
                'shift_name' => 'night',
                'active_crew' => false
            ]
        );
        WholesaleWhiteLabelSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale White Label supply 1 · Jelani Diallo Amberdock · Amberdock'],
            [
                'tax_number' => 'Wholesale White Label supply 1 · Jelani Diallo Amberdock · Amberdock',
                'pack_qty' => 5,
                'last_cost' => 1131.00,
                'lead_days' => 5,
                'next_delivery' => '2026-12-04',
                'quality_ok' => true
            ]
        );
        WholesaleWhiteLabelSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale White Label supply 2 · Zuri Bello Amberdock · Amberdock'],
            [
                'tax_number' => 'Wholesale White Label supply 2 · Zuri Bello Amberdock · Amberdock',
                'pack_qty' => 10,
                'last_cost' => 1155.00,
                'lead_days' => 10,
                'next_delivery' => '2026-12-05',
                'quality_ok' => false
            ]
        );
        WholesaleWhiteLabelSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale White Label supply 3 · Kofi Diallo Amberdock · Amberdock'],
            [
                'tax_number' => 'Wholesale White Label supply 3 · Kofi Diallo Amberdock · Amberdock',
                'pack_qty' => 15,
                'last_cost' => 1179.00,
                'lead_days' => 15,
                'next_delivery' => '2026-12-06',
                'quality_ok' => true
            ]
        );
        WholesaleWhiteLabelSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale White Label supply 4 · Ayo Bello Amberdock · Amberdock'],
            [
                'tax_number' => 'Wholesale White Label supply 4 · Ayo Bello Amberdock · Amberdock',
                'pack_qty' => 20,
                'last_cost' => 1203.00,
                'lead_days' => 20,
                'next_delivery' => '2026-12-07',
                'quality_ok' => false
            ]
        );
        WholesaleWhiteLabelDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale White Label diary 1 · Imani Diallo Amberdock · Amberdock'],
            [
                'owner_name' => 'Wholesale White Label diary 1 · Imani Diallo Amberdock · Amberdock',
                'location_name' => 'Imani Diallo Amberdock',
                'closed_flag' => true,
                'severity' => 'info',
                'minutes_spent' => 5,
                'cost_impact' => 1142.00
            ]
        );
        WholesaleWhiteLabelDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale White Label diary 2 · Thabo Bello Amberdock · Amberdock'],
            [
                'owner_name' => 'Wholesale White Label diary 2 · Thabo Bello Amberdock · Amberdock',
                'location_name' => 'Thabo Bello Amberdock',
                'closed_flag' => false,
                'severity' => 'watch',
                'minutes_spent' => 10,
                'cost_impact' => 1166.00
            ]
        );
        WholesaleWhiteLabelDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale White Label diary 3 · Nia Diallo Amberdock · Amberdock'],
            [
                'owner_name' => 'Wholesale White Label diary 3 · Nia Diallo Amberdock · Amberdock',
                'location_name' => 'Nia Diallo Amberdock',
                'closed_flag' => true,
                'severity' => 'act',
                'minutes_spent' => 15,
                'cost_impact' => 1190.00
            ]
        );
        WholesaleWhiteLabelDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale White Label diary 4 · Sefu Bello Amberdock · Amberdock'],
            [
                'owner_name' => 'Wholesale White Label diary 4 · Sefu Bello Amberdock · Amberdock',
                'location_name' => 'Sefu Bello Amberdock',
                'closed_flag' => false,
                'severity' => 'stop',
                'minutes_spent' => 20,
                'cost_impact' => 1214.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-white-label-open'],
            [
                'title' => 'How Amberdock opens Wholesale White Label',
                'excerpt' => 'Open Amberdock when the warehouse in Lagos needs Wholesale White Label handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Amberdock in Lagos runs Wholesale White Label from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-white-label-monday'],
            [
                'title' => 'Wholesale White Label Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale White Label, then Money · Amberdock, then Diary · Amberdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
