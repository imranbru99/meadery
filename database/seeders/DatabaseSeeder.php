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
                'phone' => '(360) 555-0148',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ambercombmeadery.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(360) 555-0148',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tasting@ambercombmeadery.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(360) 555-0148',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ambercomb Meadery',
            'company_phone' => '(360) 555-0148',
            'company_email' => 'hello@ambercombmeadery.example',
            'whatsapp' => '13605550148',
            'service_area' => 'Olympia, Tacoma, Seattle metro & South Sound wholesale',
            'tax_rate' => '9.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Mead Flight', 'sku' => 'MD-FLIGHT', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Hive Education Talk Seat', 'sku' => 'MD-HIVE', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Private Tasting (8)', 'sku' => 'MD-PRIV8', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Wholesale Case — Traditional', 'sku' => 'WH-TRAD', 'category' => 'wholesale', 'unit_cost' => 48, 'unit_price' => 110, 'stock_qty' => 40],
            ['name' => 'Wholesale Case — Melomel', 'sku' => 'WH-MELO', 'category' => 'wholesale', 'unit_cost' => 52, 'unit_price' => 120, 'stock_qty' => 35],
            ['name' => 'Mead Workshop Seat', 'sku' => 'MD-WORK', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Bottle Club Quarterly', 'sku' => 'MD-CLUB', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 90, 'stock_qty' => 999],
            ['name' => 'Tasting Glass Set', 'sku' => 'EQ-GLASS', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 16, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Iris Coleman', 'email' => 'iris@example.com', 'phone' => '(360) 555-3801', 'company' => null, 'city' => 'Olympia', 'state' => 'WA', 'zip' => '98501', 'address' => '120 4th Ave E'],
            ['name' => 'Paul Nguyen', 'email' => 'paul@tacomashops.com', 'phone' => '(253) 555-3810', 'company' => 'Tacoma Specialty Shops', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '900 Pacific Ave'],
            ['name' => 'Grace Kim', 'email' => 'events@seattlemeadclub.org', 'phone' => '(206) 555-3899', 'company' => 'Seattle Mead Club', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98104', 'address' => '600 1st Ave'],
            ['name' => 'Theo Marsh', 'email' => 'theo.marsh@example.com', 'phone' => '(360) 555-3188', 'company' => null, 'city' => 'Lacey', 'state' => 'WA', 'zip' => '98503', 'address' => '4500 3rd Ave SE'],
            ['name' => 'Lara Ortiz', 'email' => 'lara@southsoundmarkets.co', 'phone' => '(360) 555-3177', 'company' => 'South Sound Markets', 'city' => 'Olympia', 'state' => 'WA', 'zip' => '98502', 'address' => '200 Cooper Point Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Mead flight — Iris Coleman', 'service_type' => 'flight', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 36],
            ['customer' => 1, 'title' => 'Wholesale — Tacoma Shops', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 1100],
            ['customer' => 2, 'title' => 'Private tasting — Seattle Mead Club', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 360],
            ['customer' => 3, 'title' => 'Hive talk — Theo Marsh', 'service_type' => 'hive', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 25, 'final_amount' => 25],
            ['customer' => 4, 'title' => 'Workshop — South Sound Markets', 'service_type' => 'workshop', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 760, 'final_amount' => 760],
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
                    'notes' => 'Seeded demo job for Ambercomb ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2) : 0,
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
            ['title' => 'Mead flight — Iris'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tasting',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Private — Seattle Mead Club'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'event',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Reading a Mead Flight Without Guesswork',
                'excerpt' => 'Traditional vs melomel should be labeled.',
                'cover' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ambercomb keeps pour sheets honest with open-bottle tracking.",
            ],
            [
                'title' => 'Hive Talks That Respect the Bees',
                'excerpt' => 'Honey lots are stories with dates.',
                'cover' => 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?auto=format&fit=crop&w=1200&q=80',
                'body' => "Education talks map hive sources to batches guests can taste.",
            ],
            [
                'title' => 'Wholesale Cases With Ship Windows',
                'excerpt' => 'Retailers hate vague ETAs.',
                'cover' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1200&q=80',
                'body' => "Case jobs show SKUs, destinations, and payment status together.",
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
            ['category' => 'issues', 'title' => 'Flight bottle runs dry mid-service', 'body' => "1. Swap to the listed backup.
2. Update pour sheet.
3. Log inventory on the tasting job.
4. Reorder if needed."],
            ['category' => 'issues', 'title' => 'Club pickup missed', 'body' => "Extend the window if stock allows, offer ship-out with fee, and update the membership job."],
            ['category' => 'guides', 'title' => 'Prep for your first Ambercomb tasting', 'body' => "1. Reserve a seat on busy weekends.
2. Bring photo ID.
3. Designate a driver.
4. Arrive on time."],
            ['category' => 'guides', 'title' => 'From tasting to wholesale account', 'body' => "Flight.
Interest form.
Account setup.
Case quote.
Ship window.
Invoice paid."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests/retailers.
2. Create tasting/order jobs.
3. Schedule visits.
4. Track bottles and glassware.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tastings, inventory, invoices, scheduling.
Staff: check-in and pour prep."],
            ['category' => 'troubleshoot', 'title' => 'Workshop kit short on yeast packets', 'body' => "Pull spare supplies, update seat kit counts, and reorder from the product list."],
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
