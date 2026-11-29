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
                'phone' => '(312) 555-0156',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@northlanetalent.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0156',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'recruiters@northlanetalent.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0156',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northlane Talent',
            'company_phone' => '(312) 555-0156',
            'company_email' => 'hello@northlanetalent.example',
            'whatsapp' => '13125550156',
            'service_area' => 'Chicago, Evanston, Naperville & remote-friendly Midwest roles',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Contingent Placement Fee', 'sku' => 'REC-CONT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 18000, 'stock_qty' => 40],
            ['name' => 'Retained Search Milestone', 'sku' => 'REC-RET', 'category' => 'service', 'unit_cost' => 8000, 'unit_price' => 16000, 'stock_qty' => 20],
            ['name' => 'RPO Pod Seat (mo)', 'sku' => 'REC-RPO', 'category' => 'service', 'unit_cost' => 5500, 'unit_price' => 11000, 'stock_qty' => 15],
            ['name' => 'Executive Search Kickoff', 'sku' => 'REC-EXEC', 'category' => 'service', 'unit_cost' => 12000, 'unit_price' => 25000, 'stock_qty' => 10],
            ['name' => 'Assessment Kit Pack', 'sku' => 'REC-ASSESS', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 160, 'stock_qty' => 100],
            ['name' => 'Interview Rubric Bundle', 'sku' => 'REC-RUBRIC', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 120],
            ['name' => 'Interview Coaching Seat', 'sku' => 'REC-COACH', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 850, 'stock_qty' => 50],
            ['name' => 'Offer Close Support', 'sku' => 'REC-OFFER', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 1400, 'stock_qty' => 45],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@lakefrontsoft.example', 'phone' => '(312) 555-3301', 'company' => 'Lakefront Software', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '150 N Michigan Ave'],
            ['name' => 'James Whit', 'email' => 'james@napervilleops.example', 'phone' => '(630) 555-3310', 'company' => 'Naperville Ops Co', 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '200 S Main St'],
            ['name' => 'Nora Kim', 'email' => 'nora@evanstonlab.example', 'phone' => '(847) 555-3399', 'company' => 'Evanston Lab Group', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1700 Sherman Ave'],
            ['name' => 'Omar Dias', 'email' => 'omar.dias@example.com', 'phone' => '(312) 555-3388', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2400 N Lincoln Ave'],
            ['name' => 'Grace Pell', 'email' => 'grace@midwestfin.example', 'phone' => '(312) 555-3377', 'company' => 'Midwest Fin Partners', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60606', 'address' => '233 S Wacker'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Senior eng contingent — Lakefront', 'service_type' => 'contingent', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 18000],
            ['customer' => 1, 'title' => 'Ops director retained — Naperville', 'service_type' => 'retained', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 32000],
            ['customer' => 2, 'title' => 'RPO pod — Evanston Lab', 'service_type' => 'rpo', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 11000],
            ['customer' => 3, 'title' => 'VP search — Dias', 'service_type' => 'executive', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 45000, 'final_amount' => 44000],
            ['customer' => 4, 'title' => 'Offer support — Midwest Fin', 'service_type' => 'offer', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 2800, 'final_amount' => 2800],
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
                    'notes' => 'Seeded demo job for Northlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Intake — Lakefront Software'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Panel coach — Naperville Ops'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'coaching',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Scorecards Before Sourcers Dial',
                'excerpt' => 'Clarify must-haves first.',
                'cover' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Northlane freezes the scorecard before outreach so interviews stay comparable.",
            ],
            [
                'title' => 'Pipeline Updates Hiring Managers Read',
                'excerpt' => 'Stage counts beat vibes.',
                'cover' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every search card shows active candidates by stage with notes managers can skim.",
            ],
            [
                'title' => 'RPO Without Losing Your Employer Brand',
                'excerpt' => 'Embedded does not mean invisible.',
                'cover' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pods keep your voice in outreach while we own sourcing SLAs.",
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
            ['category' => 'issues', 'title' => 'Hiring manager changing must-haves mid-search', 'body' => "1. Pause outreach.
2. Update the scorecard.
3. Re-screen active candidates.
4. Log the change order."],
            ['category' => 'issues', 'title' => 'Offer stalling after verbal yes', 'body' => "Confirm written terms, schedule close call, document counters on the search card."],
            ['category' => 'guides', 'title' => 'Prep for a Northlane intake', 'body' => "1. Share role context.
2. Confirm range.
3. Map interviewers.
4. Pick a weekly sync."],
            ['category' => 'guides', 'title' => 'From intake to accepted offer', 'body' => "Intake.
Scorecard.
Source.
Screen.
Loop.
Offer.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a search.
3. Schedule intakes.
4. Track assessment kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: searches, inventory, invoices, scheduling.
Staff: pipeline notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Assessment kit inventory shows zero', 'body' => "Return kits on completed loops. Adjust after count. Check open searches holding stock."],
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
