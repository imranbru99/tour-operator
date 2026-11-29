<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(828) 555-0712',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgewoventours.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0712',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'guides@ridgewoventours.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0712',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgewoven Tours',
            'company_phone' => '(828) 555-0712',
            'company_email' => 'hello@ridgewoventours.example',
            'whatsapp' => '18285550712',
            'service_area' => 'Asheville, Black Mountain, Hendersonville & Blue Ridge Parkway corridor',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Blue Ridge Day Tour Seat', 'sku' => 'TO-DAY', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 129, 'stock_qty' => 999],
            ['name' => 'Multi-Day Package Deposit', 'sku' => 'TO-MULTI', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 699, 'stock_qty' => 999],
            ['name' => 'Private Charter Half-Day', 'sku' => 'TO-PRIV', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 549, 'stock_qty' => 999],
            ['name' => 'Brewery Loop Seat', 'sku' => 'TO-BREW', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 99, 'stock_qty' => 999],
            ['name' => 'Waterfall Hike Seat', 'sku' => 'TO-FALL', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 119, 'stock_qty' => 999],
            ['name' => 'Rain Poncho Kit', 'sku' => 'SUP-PON', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 14, 'stock_qty' => 100],
            ['name' => 'Trail Snack Pack', 'sku' => 'SUP-SNK', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 80],
            ['name' => 'Guest Logistics Hour', 'sku' => 'TO-LOG', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Cole', 'email' => 'hannah@example.com', 'phone' => '(828) 555-8201', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '50 Biltmore Ave'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@blackmtninn.example', 'phone' => '(828) 555-8210', 'company' => 'Black Mountain Inn', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 W State St'],
            ['name' => 'Sofia Lane', 'email' => 'ops@hendersonvillevisitors.org', 'phone' => '(828) 555-8299', 'company' => 'Hendersonville Visitors', 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28792', 'address' => '201 S Main'],
            ['name' => 'Owen Pratt', 'email' => 'owen.pratt@example.com', 'phone' => '(828) 555-8288', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28806', 'address' => '800 Haywood Rd'],
            ['name' => 'Lila Chen', 'email' => 'lila@biltmoregroup.example', 'phone' => '(828) 555-8277', 'company' => 'Biltmore Group Travel', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '1 Lodge St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Day tour — Cole family', 'service_type' => 'day', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 516],
            ['customer' => 1, 'title' => 'Private charter — Black Mountain Inn', 'service_type' => 'private', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 549],
            ['customer' => 2, 'title' => 'Waterfall hike — Hendersonville Visitors', 'service_type' => 'waterfall', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 1428],
            ['customer' => 3, 'title' => 'Brewery loop — Pratt weekend', 'service_type' => 'brewery', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 594, 'final_amount' => 580],
            ['customer' => 4, 'title' => 'Multi-day — Biltmore Group', 'service_type' => 'multiday', 'status' => 'invoiced', 'sq_ft' => 16, 'quoted_amount' => 699, 'final_amount' => 699],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Ridgewoven ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup briefing — Hannah Cole'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'briefing',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Charter route review — Black Mountain Inn'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'charter',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Manifests Before Engines: Why Rosters Matter',
                'excerpt' => 'Seat counts beat guesswork at dawn.',
                'cover' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgewoven locks guest lists before vans leave so Asheville pickups stay orderly.",
            ],
            [
                'title' => 'Weather Holds Are Part of the Tour Product',
                'excerpt' => 'Fog closes overlooks — notes keep trust.',
                'cover' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document alternate routes on the same job as the roster.",
            ],
            [
                'title' => 'Private Charters Need Accessibility Notes Early',
                'excerpt' => 'Custom vans are not improvisation.',
                'cover' => 'https://images.unsplash.com/photo-1452421822248-d4c2b47f0c81?auto=format&fit=crop&w=1200&q=80',
                'body' => "We capture route prefs and mobility notes before departure day.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Guest missing at hotel pickup', 'body' => "1. Call guest and hotel desk.
2. Hold van 10 minutes per policy.
3. Note no-show on manifest.
4. Offer next-day seat if available."],
            ['category' => 'issues', 'title' => 'Overlook closed for fog', 'body' => "Activate weather hold route, notify guests, and log alternate stops on the tour job."],
            ['category' => 'guides', 'title' => 'What to bring on a waterfall hike', 'body' => "1. Closed-toe shoes.
2. Water bottle.
3. Light layer.
4. Confirm difficulty on your confirmation."],
            ['category' => 'guides', 'title' => 'From booking to departure', 'body' => "Book.
Manifest.
Gear kit.
Briefing.
Depart.
Invoice closeout."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests/customers.
2. Create tour jobs.
3. Schedule departures.
4. Track ponchos and snacks.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tours, inventory, invoices, scheduling.
Staff: manifest updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Van capacity lower than manifest', 'body' => "Recount seats vs pax, move overflow to next departure, and lock the roster."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
