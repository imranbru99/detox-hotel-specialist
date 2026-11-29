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
                'phone' => '(928) 555-4922',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@leafwake.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(928) 555-4922',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@leafwake.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(928) 555-4922',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Leafwake Detox Hotels',
            'company_phone' => '(928) 555-4922',
            'company_email' => 'hello@leafwake.example',
            'whatsapp' => '19285554922',
            'service_area' => 'Sedona, Northern Arizona & U.S. detox hotel specialist corridors',
            'tax_rate' => '9.35',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'LW-BRIEF', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Cleanse Match Desk', 'sku' => 'LW-CLN', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'Detox Itinerary', 'sku' => 'LW-DET', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Quiet Lodging Desk', 'sku' => 'LW-QUI', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 230, 'stock_qty' => 999],
            ['name' => 'Reset Packet Routing', 'sku' => 'LW-RST', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Traveler Care Pack', 'sku' => 'LW-CARE', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 32],
            ['name' => 'Private Concierge Add-On', 'sku' => 'LW-PRIV', 'category' => 'service', 'unit_cost' => 9, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Stay-Week Support Day', 'sku' => 'LW-SUP', 'category' => 'service', 'unit_cost' => 11, 'unit_price' => 155, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(928) 555-5121', 'company' => null, 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86336', 'address' => '90 Apple Ave'],
            ['name' => 'Evan Brooks', 'email' => 'evan@uptowncollective.example', 'phone' => '(928) 555-5122', 'company' => 'Uptown Collective', 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86336', 'address' => '100 Jordan Rd'],
            ['name' => 'Maya Quinn', 'email' => 'ops@villageofoakcreekserve.example', 'phone' => '(928) 555-5123', 'company' => 'Village of Oak Creek Serve', 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86351', 'address' => '200 Bell Rock Blvd'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(928) 555-5124', 'company' => null, 'city' => 'Cottonwood', 'state' => 'AZ', 'zip' => '86326', 'address' => '222 Main St'],
            ['name' => 'Avery Ng', 'email' => 'avery@leafwakenet.example', 'phone' => '(928) 555-5125', 'company' => 'Leafwake Network', 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86336', 'address' => '300 State Route 89A'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 360],
            ['customer' => 1, 'title' => 'Cleanse - Uptown Collective', 'service_type' => 'cleanse', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Detox - Oak Creek Serve', 'service_type' => 'detox', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 280],
            ['customer' => 3, 'title' => 'Quiet - Park', 'service_type' => 'quiet', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 230, 'final_amount' => 230],
            ['customer' => 4, 'title' => 'Reset - Leafwake Net', 'service_type' => 'reset', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 145, 'final_amount' => 145],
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
                    'notes' => 'Seeded demo job for Leafwake ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.35/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.35/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.35/100), 2) : 0,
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
            ['title' => 'Cleanse - Uptown Collective'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'cleanse',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Cleanse Windows on Day One',
                'excerpt' => 'A vague cleanse list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Leafwake keeps quiet-room holds and kit counts on one Sedona board.",
            ],
            [
                'title' => 'Detox Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a detox hotel plan.',
                'cover' => 'https://images.unsplash.com/photo-1448375240586-654809631973?auto=format&fit=crop&w=1200&q=80',
                'body' => "Detox jobs attach kitchen notes before deposits lock.",
            ],
            [
                'title' => 'Reset Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1200&q=80',
                'body' => "Reset jobs publish credits per stay.",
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
            ['category' => 'issues', 'title' => 'Cleanse cancelled after stay nights locked', 'body' => "Open the cleanse desk, hold stay nights, then update the match with alternate rooms."],
            ['category' => 'issues', 'title' => 'Reset packet short mid-stay', 'body' => "Pull the reset board, reissue packet notes, then confirm with the quiet desk."],
            ['category' => 'guides', 'title' => 'First detox hotel intake checklist', 'body' => "1. List hotels and cleanse needs.
2. Note quiet preferences.
3. Share room windows.
4. Flag reset budget band."],
            ['category' => 'guides', 'title' => 'From intake to last checkout close', 'body' => "Intake.
Cleanse match.
Detox itinerary.
Quiet lodging.
Reset packet.
Stay-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create detox hotel matches.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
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
