<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Concerns\UsesDemoData;
use Illuminate\Database\Seeder;

class DemoCompaniesSeeder extends Seeder
{
    use UsesDemoData;

    public function run(): void
    {
        $this->ensureDemoSeedingAllowed();
        $password = $this->demoPassword();

        $companies = [
            [
                'name' => 'Lina Haddad',
                'email' => 'company.albinaa@example.test',
                'username' => 'demo-albinaa-materials',
                'phone' => '+962790000101',
                'location' => 'Amman, Jordan',
                'address' => 'Khalda, Amman, Jordan',
                'business_name' => 'Al-Binaa Building Materials',
                'company_owner' => 'Lina Haddad',
                'established_date' => '2012-04-15',
                'bio' => 'A demo supplier of cement, steel, insulation, and essential building materials for residential and commercial construction projects.',
                'company_logo' => 'demo/companies/al-binaa-building-materials.webp',
            ],
            [
                'name' => 'Omar Nasser',
                'email' => 'company.jordanbuild@example.test',
                'username' => 'demo-jordan-build-supplies',
                'phone' => '+962790000102',
                'location' => 'Zarqa, Jordan',
                'address' => 'New Zarqa, Zarqa, Jordan',
                'business_name' => 'Jordan Build Supplies',
                'company_owner' => 'Omar Nasser',
                'established_date' => '2015-09-01',
                'bio' => 'A demo supplier focused on finishing materials, electrical supplies, plumbing products, and ceramic products.',
                'company_logo' => 'demo/companies/jordan-build-supplies.webp',
            ],
            [
                'name' => 'Khaled Mansour',
                'email' => 'company.modernequipment@example.test',
                'username' => 'demo-modern-equipment',
                'phone' => '+962790000103',
                'location' => 'Amman, Jordan',
                'address' => 'Sahab Industrial Area, Amman, Jordan',
                'business_name' => 'Modern Equipment Rentals',
                'company_owner' => 'Khaled Mansour',
                'established_date' => '2017-02-10',
                'bio' => 'A demo equipment supplier offering selected construction tools and machinery for purchase and daily rental.',
                'company_logo' => 'demo/companies/modern-equipment-rentals.webp',
            ],
            [
                'name' => 'Yazan Shatnawi',
                'email' => 'company.irbidtools@example.test',
                'username' => 'demo-irbid-machinery-tools',
                'phone' => '+962790000104',
                'location' => 'Irbid, Jordan',
                'address' => 'University Street, Irbid, Jordan',
                'business_name' => 'Irbid Machinery & Tools',
                'company_owner' => 'Yazan Shatnawi',
                'established_date' => '2014-06-20',
                'bio' => 'A demo supplier of construction machinery and heavy equipment for building and infrastructure projects.',
                'company_logo' => 'demo/companies/irbid-machinery-tools.webp',
            ],
        ];

        foreach ($companies as $company) {
            $existing = User::query()->where('email', $company['email'])->first();

            User::query()->updateOrCreate(
                ['email' => $company['email']],
                [
                    'name' => $company['name'],
                    'email_verified_at' => now(),
                    'password' => $password,
                    'role' => 'company',
                    'phone' => $company['phone'],
                    'location' => $company['location'],
                    'business_name' => $company['business_name'],
                    'bio' => $company['bio'],
                    'status' => 'active',
                    'username' => $company['username'],
                    'address' => $company['address'],
                    'company_owner' => $company['company_owner'],
                    'company_logo_path' => $this->existingDemoImage(
                        $company['company_logo'],
                        $existing?->company_logo_path,
                    ),
                    'established_date' => $company['established_date'],
                ],
            );
        }

        $this->command?->info('Demo companies seeded: 4');
    }
}
