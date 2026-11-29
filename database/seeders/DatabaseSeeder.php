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
                'phone' => '(208) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rillwaterhatchery.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(208) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'hatchery@rillwaterhatchery.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(208) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rillwater Hatchery',
            'company_phone' => '(208) 555-0142',
            'company_email' => 'hello@rillwaterhatchery.example',
            'whatsapp' => '12085550142',
            'service_area' => 'Twin Falls, Magic Valley, Boise area deliveries & southern Idaho waters',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Rainbow Trout Fingerling (100)', 'sku' => 'FH-RT-100', 'category' => 'product', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 80],
            ['name' => 'Cutthroat Fingerling (100)', 'sku' => 'FH-CT-100', 'category' => 'product', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 40],
            ['name' => 'Salmon Fingerling Lot (50)', 'sku' => 'FH-SA-50', 'category' => 'product', 'unit_cost' => 70, 'unit_price' => 180, 'stock_qty' => 25],
            ['name' => 'Stocking Delivery Run', 'sku' => 'FH-DEL', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Water Quality Field Kit Day', 'sku' => 'FH-WQ', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Grow-Out Feed Bag', 'sku' => 'SUP-FEED', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 120],
            ['name' => 'Oxygen Cylinder Rental (day)', 'sku' => 'EQ-O2', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 18],
            ['name' => 'Broodstock Consult Visit', 'sku' => 'FH-BRD', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 320, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hank Ortega', 'email' => 'hank@example.com', 'phone' => '(208) 555-3301', 'company' => null, 'city' => 'Twin Falls', 'state' => 'ID', 'zip' => '83301', 'address' => '210 Shoshone St'],
            ['name' => 'Lila Pratt', 'email' => 'lila@magicvalleyranches.com', 'phone' => '(208) 555-3310', 'company' => 'Magic Valley Ranches', 'city' => 'Jerome', 'state' => 'ID', 'zip' => '83338', 'address' => '400 Main St'],
            ['name' => 'Drew Kessler', 'email' => 'ops@snakeponds.com', 'phone' => '(208) 555-3399', 'company' => 'Snake River Ponds', 'city' => 'Buhl', 'state' => 'ID', 'zip' => '83316', 'address' => '90 Broadway'],
            ['name' => 'Nora Chin', 'email' => 'nora.chin@example.com', 'phone' => '(208) 555-3188', 'company' => null, 'city' => 'Boise', 'state' => 'ID', 'zip' => '83702', 'address' => '350 N 9th St'],
            ['name' => 'Cal Rivers', 'email' => 'cal@highdesertlakes.org', 'phone' => '(208) 555-3177', 'company' => 'High Desert Lakes', 'city' => 'Hailey', 'state' => 'ID', 'zip' => '83333', 'address' => '110 S Main'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Rainbow stocking — Ortega ranch pond', 'service_type' => 'stock', 'status' => 'scheduled', 'sq_ft' => 800, 'quoted_amount' => 1480],
            ['customer' => 1, 'title' => 'Cutthroat fingerling order — Magic Valley', 'service_type' => 'trout', 'status' => 'in_progress', 'sq_ft' => 1200, 'quoted_amount' => 1740],
            ['customer' => 2, 'title' => 'Water check — Snake River Ponds', 'service_type' => 'water', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 110],
            ['customer' => 3, 'title' => 'Salmon lot delivery — partner program', 'service_type' => 'salmon', 'status' => 'completed', 'sq_ft' => 400, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Grow-out contract — Hailey lake', 'service_type' => 'growout', 'status' => 'invoiced', 'sq_ft' => 500, 'quoted_amount' => 3200, 'final_amount' => 3150],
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
                    'notes' => 'Seeded demo job for Rillwater ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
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
            ['title' => 'Stocking — Ortega ranch'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'stock',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Water check — Snake River Ponds'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'water',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When Idaho Ranch Ponds Are Ready to Stock',
                'excerpt' => 'Temperature and dissolved oxygen beat calendar myths.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rillwater schedules deliveries when DO and temp support the load — not just when tanks are full.",
            ],
            [
                'title' => 'Reading Fingerling Lot Codes',
                'excerpt' => 'Know what entered your pond and when.',
                'cover' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every Rillwater lot carries hatch notes so buyers can track performance across seasons.",
            ],
            [
                'title' => 'Hauling Density Without Guesswork',
                'excerpt' => 'Oxygen plans belong on the delivery record.',
                'cover' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log tank density and stop checks so fish arrive calm enough to release well.",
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
            ['category' => 'issues', 'title' => 'Fish stressed after delivery', 'body' => "1. Check pond DO and temp.
2. Review haul notes.
3. Avoid feeding for 24 hours.
4. Call Rillwater if mortality rises."],
            ['category' => 'issues', 'title' => 'Order short on requested size', 'body' => "Confirm grow-out status, offer alternate lots if approved, and update the ERP invoice."],
            ['category' => 'guides', 'title' => 'Pond prep checklist before stocking', 'body' => "1. Confirm water numbers.
2. Clear access for the truck.
3. Have nets ready.
4. Note gate codes for drivers."],
            ['category' => 'guides', 'title' => 'From egg take to pond release', 'body' => "Brood.
Incubate.
Raceway grow.
Lot code.
Deliver.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a stocking/lot job.
3. Schedule deliveries.
4. Track feed and oxygen.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: hatchery and delivery records."],
            ['category' => 'troubleshoot', 'title' => 'Feed bags show zero but warehouse has stock', 'body' => "Return unused bags from open jobs. Adjust stock after physical count. Re-link SKUs to grow-out lots."],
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
