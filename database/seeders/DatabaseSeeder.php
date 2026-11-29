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
                'phone' => '(323) 555-0275',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vinylridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(323) 555-0275',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@vinylridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(323) 555-0275',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vinylridge Vehicle Wraps',
            'company_phone' => '(323) 555-0275',
            'company_email' => 'hello@vinylridge.example',
            'whatsapp' => '13235550275',
            'service_area' => 'Los Angeles, Culver City, Santa Monica & South Bay',
            'tax_rate' => '9.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cast Vinyl Roll (54in)', 'sku' => 'VIN-CST-54', 'category' => 'supplies', 'unit_cost' => 280, 'unit_price' => 0, 'stock_qty' => 42],
            ['name' => 'Laminate Roll', 'sku' => 'VIN-LAM-1', 'category' => 'supplies', 'unit_cost' => 160, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Fleet Wrap Design Package', 'sku' => 'DSG-FLT-1', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Full Wrap Install (mid-size)', 'sku' => 'INST-FW-1', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'Partial Wrap Install', 'sku' => 'INST-PW-1', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 1100, 'stock_qty' => 999],
            ['name' => 'Lettering Kit Install', 'sku' => 'INST-LT-1', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Heat Gun Kit', 'sku' => 'EQ-HG-1', 'category' => 'equipment', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Wrap Removal Day', 'sku' => 'REM-DAY-1', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 950, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Lee', 'email' => 'jordan@pacificfleet.example', 'phone' => '(323) 555-3301', 'company' => 'Pacific Fleet Services', 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90016', 'address' => '5400 W Jefferson'],
            ['name' => 'Maya Ortiz', 'email' => 'maya@culvercraft.example', 'phone' => '(310) 555-3310', 'company' => 'Culver Craft Co', 'city' => 'Culver City', 'state' => 'CA', 'zip' => '90232', 'address' => '8800 Washington'],
            ['name' => 'Alex Kim', 'email' => 'ops@santamonicagoods.example', 'phone' => '(310) 555-3399', 'company' => 'Santa Monica Goods', 'city' => 'Santa Monica', 'state' => 'CA', 'zip' => '90401', 'address' => '1400 3rd St'],
            ['name' => 'Priya Shah', 'email' => 'priya@southbayrides.example', 'phone' => '(310) 555-3188', 'company' => 'South Bay Rides', 'city' => 'Torrance', 'state' => 'CA', 'zip' => '90503', 'address' => '2100 Crenshaw'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@lafoodtruck.example', 'phone' => '(213) 555-3177', 'company' => 'LA Food Truck Collective', 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90012', 'address' => '100 N Central'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Fleet wrap — Pacific Fleet x3', 'service_type' => 'fleet', 'status' => 'scheduled', 'sq_ft' => 420, 'quoted_amount' => 8400],
            ['customer' => 1, 'title' => 'Color-change — Culver Craft van', 'service_type' => 'color', 'status' => 'in_progress', 'sq_ft' => 280, 'quoted_amount' => 3200],
            ['customer' => 2, 'title' => 'Lettering quote — Santa Monica Goods', 'service_type' => 'lettering', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Partial wrap — South Bay Rides', 'service_type' => 'partial', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 1100, 'final_amount' => 1100],
            ['customer' => 4, 'title' => 'Removal — LA Food Truck', 'service_type' => 'removal', 'status' => 'invoiced', 'sq_ft' => 200, 'quoted_amount' => 950, 'final_amount' => 950],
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
                    'notes' => 'Seeded demo job for Vinylridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.50/100), 2) : 0,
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
            ['title' => 'Design review — Pacific Fleet'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'design',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install bay — Culver Craft'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Panel Proofs Save Reprint Money',
                'excerpt' => 'Screen mockups hide door seams.',
                'cover' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Vinylridge proofs real panels before we print cast vinyl.",
            ],
            [
                'title' => 'Coastal Sun and Edge Seals',
                'excerpt' => 'LA UV punishes cheap edges.',
                'cover' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Prep and seals keep wraps from lifting at mirrors and handles.",
            ],
            [
                'title' => 'Fleet Templates That Stay Consistent',
                'excerpt' => 'Van #1 should match van #12.',
                'cover' => 'https://images.unsplash.com/photo-1506521781263-d8422e82f08e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shared templates keep phone numbers and logos aligned across the fleet.",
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
            ['category' => 'issues', 'title' => 'Bubble after install week one', 'body' => "Photograph, assess edge seal, schedule post-heat service before peel spreads."],
            ['category' => 'issues', 'title' => 'Logo unreadable from curb', 'body' => "Resize lettering on template; reprint affected panels only."],
            ['category' => 'guides', 'title' => 'Fleet prep before wrap day', 'body' => "Wash thoroughly. Remove old vinyl. Share brand files. Confirm install bay slot."],
            ['category' => 'guides', 'title' => 'From design to install', 'body' => "Consult.
Panel proof.
Print.
Prep.
Install.
Photo archive."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add fleet clients.
2. Create a wrap job.
3. Schedule design/install.
4. Track vinyl rolls.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: wraps, inventory, invoices, scheduling.
Staff: bay notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Vinyl roll stock zero mid-print', 'body' => "Check open jobs holding allocations. Adjust stock_qty after physical count."],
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
