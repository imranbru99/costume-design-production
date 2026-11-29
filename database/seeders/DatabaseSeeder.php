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
                'phone' => '(323) 555-0166',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stitchwrightatelier.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(323) 555-0166',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@stitchwrightatelier.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(323) 555-0166',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stitchwright Atelier',
            'company_phone' => '(323) 555-0166',
            'company_email' => 'hello@stitchwrightatelier.example',
            'whatsapp' => '13235550166',
            'service_area' => 'Los Angeles, Burbank, Culver City & Greater LA',
            'tax_rate' => '9.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Design Board Package', 'sku' => 'ATL-DES', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 2200, 'stock_qty' => 30],
            ['name' => 'Pattern + Muslin', 'sku' => 'ATL-PAT', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 950, 'stock_qty' => 50],
            ['name' => 'Custom Hero Build', 'sku' => 'ATL-BUILD', 'category' => 'service', 'unit_cost' => 1200, 'unit_price' => 3800, 'stock_qty' => 25],
            ['name' => 'Aging & Distress Pass', 'sku' => 'ATL-AGE', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 480, 'stock_qty' => 80],
            ['name' => 'Continuity Fitting Block', 'sku' => 'ATL-FIT', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 320, 'stock_qty' => 100],
            ['name' => 'Set Delivery Run', 'sku' => 'ATL-DEL', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 250, 'stock_qty' => 70],
            ['name' => 'Wool Suiting Yardage', 'sku' => 'ATL-FAB-W', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 200],
            ['name' => 'Notions / Thread Kit', 'sku' => 'ATL-NOTION', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 150],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Kim', 'email' => 'ava@suncrestpictures.example', 'phone' => '(323) 555-4401', 'company' => 'Suncrest Pictures', 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90028', 'address' => '6600 Sunset Blvd'],
            ['name' => 'Jordan Blake', 'email' => 'jordan@burbankstage.example', 'phone' => '(818) 555-4410', 'company' => 'Burbank Stage Works', 'city' => 'Burbank', 'state' => 'CA', 'zip' => '91502', 'address' => '200 N 1st St'],
            ['name' => 'Camila Orth', 'email' => 'camila@culverseries.example', 'phone' => '(310) 555-4499', 'company' => 'Culver Series Unit', 'city' => 'Culver City', 'state' => 'CA', 'zip' => '90232', 'address' => '9336 W Washington Blvd'],
            ['name' => 'Nate Ruiz', 'email' => 'nate.ruiz@example.com', 'phone' => '(323) 555-4488', 'company' => null, 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90027', 'address' => '4100 Los Feliz Blvd'],
            ['name' => 'Harper Lee', 'email' => 'harper@indiewardrobe.example', 'phone' => '(323) 555-4477', 'company' => 'Indie Wardrobe Collective', 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90038', 'address' => '7000 Santa Monica Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Period looks — Suncrest Pictures pilot', 'service_type' => 'design', 'status' => 'scheduled', 'sq_ft' => 18, 'quoted_amount' => 12400],
            ['customer' => 1, 'title' => 'Hero coats — Burbank Stage Works', 'service_type' => 'build', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 9600],
            ['customer' => 2, 'title' => 'Aging pass — Culver Series Unit', 'service_type' => 'aging', 'status' => 'quoted', 'sq_ft' => 24, 'quoted_amount' => 4200],
            ['customer' => 3, 'title' => 'Continuity fittings — Ruiz short', 'service_type' => 'continuity', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 1800, 'final_amount' => 1750],
            ['customer' => 4, 'title' => 'Set delivery — Indie Wardrobe', 'service_type' => 'delivery', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 2100, 'final_amount' => 2100],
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
                    'notes' => 'Seeded demo job for Stitchwright ERP.',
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
            ['title' => 'Design review — Suncrest pilot'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Fitting — Burbank hero coats'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'fitting',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Boards That Survive the First Fitting',
                'excerpt' => 'Fabric notes beat vibes.',
                'cover' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stitchwright attaches SKUs and aging steps to design jobs before cutters pull yardage.",
            ],
            [
                'title' => 'Aging Without Destroying Structure',
                'excerpt' => 'Distress needs a log.',
                'cover' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=1200&q=80',
                'body' => "Chemicals and photo refs stay on the job so continuity can rebuild a look.",
            ],
            [
                'title' => 'Truck Packs That Match the Call Sheet',
                'excerpt' => 'Labels close set chaos.',
                'cover' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Delivery appointments confirm manifests so wardrobe knows what left the atelier.",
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
            ['category' => 'issues', 'title' => 'Hero piece fails fitting day', 'body' => "1. Pull muslin notes.
2. Schedule rush rebuild.
3. Reserve fabric SKU.
4. Update call sheet contact."],
            ['category' => 'issues', 'title' => 'Aging inconsistent across takes', 'body' => "Compare photo log, re-run aging pass, note chemical batch, re-photograph."],
            ['category' => 'guides', 'title' => 'Preparing a Stitchwright production brief', 'body' => "1. Share script sides.
2. List actor measurements.
3. Confirm shoot weeks.
4. Set deposit and PO."],
            ['category' => 'guides', 'title' => 'From board to set delivery', 'body' => "Design.
Pattern.
Muslin.
Build.
Age.
Fit.
Pack.
Deliver."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add production clients.
2. Create a build job.
3. Schedule fittings.
4. Track fabric SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: builds, inventory, invoices, scheduling.
Staff: fitting notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Fabric stock shows zero', 'body' => "Return unused yardage. Adjust after count. Check open builds holding stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
