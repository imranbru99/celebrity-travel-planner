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
                'phone' => '(310) 555-4203',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenreed.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(310) 555-4203',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@lumenreed.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(310) 555-4203',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenreed Celebrity Desk',
            'company_phone' => '(310) 555-4203',
            'company_email' => 'hello@lumenreed.example',
            'whatsapp' => '13105554203',
            'service_area' => 'Los Angeles, Southern California & U.S. celebrity travel corridors',
            'tax_rate' => '9.5',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'LR-BRIEF', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'Security Match Desk', 'sku' => 'LR-SEC', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 1350, 'stock_qty' => 999],
            ['name' => 'Appearance Itinerary', 'sku' => 'LR-APP', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Wardrobe Packet Routing', 'sku' => 'LR-WARD', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Secure Lodging Desk', 'sku' => 'LR-LODGE', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Talent Care Pack', 'sku' => 'LR-PACK', 'category' => 'supplies', 'unit_cost' => 42, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Private Planner Add-On', 'sku' => 'LR-PRIV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 590, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'LR-SUP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 250, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(310) 555-4303', 'company' => null, 'city' => 'West Hollywood', 'state' => 'CA', 'zip' => '90069', 'address' => '9200 Sunset Blvd'],
            ['name' => 'Evan Brooks', 'email' => 'evan@beverlytalent.example', 'phone' => '(310) 555-4312', 'company' => 'Beverly Talent Collective', 'city' => 'Beverly Hills', 'state' => 'CA', 'zip' => '90210', 'address' => '100 Rodeo Dr'],
            ['name' => 'Maya Quinn', 'email' => 'ops@santamonicaser.example', 'phone' => '(310) 555-4397', 'company' => 'Santa Monica Serve Collective', 'city' => 'Santa Monica', 'state' => 'CA', 'zip' => '90401', 'address' => '200 Santa Monica Blvd'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(310) 555-4286', 'company' => null, 'city' => 'Malibu', 'state' => 'CA', 'zip' => '90265', 'address' => '222 Pacific Coast Hwy'],
            ['name' => 'Avery Ng', 'email' => 'avery@lumenreednet.example', 'phone' => '(310) 555-4275', 'company' => 'Lumenreed Network', 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90028', 'address' => '300 Hollywood Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 720],
            ['customer' => 1, 'title' => 'Security - Beverly Talent', 'service_type' => 'security', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 1350],
            ['customer' => 2, 'title' => 'Appearance - Santa Monica Serve', 'service_type' => 'appearance', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Wardrobe - Park', 'service_type' => 'wardrobe', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 210, 'final_amount' => 210],
            ['customer' => 4, 'title' => 'Lodging - Lumenreed Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 360, 'final_amount' => 360],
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
                    'notes' => 'Seeded demo job for Lumenreed ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.5/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.5/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.5/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Security - Beverly Talent'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'security',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Security Windows on Day One',
                'excerpt' => 'A vague security list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenreed keeps carpet holds and kit counts on one Los Angeles board.",
            ],
            [
                'title' => 'Appearance Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a celebrity travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
                'body' => "Appearance jobs attach carpet notes before tickets lock.",
            ],
            [
                'title' => 'Wardrobe Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose look counts.',
                'cover' => 'https://images.unsplash.com/photo-1544027993-37dbfe43562a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Wardrobe jobs publish credits per trip.",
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
            ['category' => 'issues', 'title' => 'Security cancelled after appearance days locked', 'body' => "Open the security desk, hold appearance days, then update the trip with alternate protocols."],
            ['category' => 'issues', 'title' => 'Wardrobe packet short mid-desk', 'body' => "Pull the wardrobe board, reissue packet notes, then confirm with the lodge desk."],
            ['category' => 'guides', 'title' => 'First celebrity travel intake checklist', 'body' => "1. List appearances and entourage.
2. Note security preferences.
3. Share carpet windows.
4. Flag wardrobe budget band."],
            ['category' => 'guides', 'title' => 'From intake to last red-carpet close', 'body' => "Intake.
Security match.
Appearance itinerary.
Wardrobe packet.
Secure lodging.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add talent.
2. Create desk trips.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
    }
}
