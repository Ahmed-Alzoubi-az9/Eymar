<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\UsesDemoData;
use Illuminate\Database\Seeder;

class DemoContractorsSeeder extends Seeder
{
    use UsesDemoData;

    public function run(): void
    {
        $this->ensureDemoSeedingAllowed();

        $this->seedServiceProviders([
            [
                'name' => 'Ahmad Al-Khatib', 'email' => 'contractor.ahmad@example.test', 'username' => 'demo-ahmad-khatib',
                'phone' => '+962790000301', 'location' => 'Amman, Jordan', 'address' => 'Khalda, Amman, Jordan', 'age' => 42,
                'experience_years' => 16, 'pricing_basis' => 'unit', 'service_rate' => 125.00,
                'previous_work' => 'Residential villa construction, structural work, concrete foundations, blockwork, and site supervision across Amman.',
                'profile_image' => 'demo/profiles/contractor-ahmad-khatib.webp',
            ],
            [
                'name' => 'Fadi Nasser', 'email' => 'contractor.fadi@example.test', 'username' => 'demo-fadi-nasser',
                'phone' => '+962790000302', 'location' => 'Zarqa, Jordan', 'address' => 'New Zarqa, Zarqa, Jordan', 'age' => 39,
                'experience_years' => 13, 'pricing_basis' => 'unit', 'service_rate' => 110.00,
                'previous_work' => 'Small commercial buildings, masonry, structural repairs, and residential extensions.',
                'profile_image' => 'demo/profiles/contractor-fadi-nasser.webp',
            ],
            [
                'name' => 'Samer Haddad', 'email' => 'contractor.samer@example.test', 'username' => 'demo-samer-haddad',
                'phone' => '+962790000303', 'location' => 'Irbid, Jordan', 'address' => 'Al-Barha, Irbid, Jordan', 'age' => 45,
                'experience_years' => 19, 'pricing_basis' => 'unit', 'service_rate' => 140.00,
                'previous_work' => 'Turnkey residential projects, structural coordination, finishing supervision, and contractor coordination.',
                'profile_image' => 'demo/profiles/contractor-samer-haddad.webp',
            ],
            [
                'name' => 'Laith Qasem', 'email' => 'contractor.laith@example.test', 'username' => 'demo-laith-qasem',
                'phone' => '+962790000304', 'location' => 'Amman, Jordan', 'address' => 'Sahab, Amman, Jordan', 'age' => 37,
                'experience_years' => 11, 'pricing_basis' => 'unit', 'service_rate' => 105.00,
                'previous_work' => 'Warehouse construction, site preparation, concrete works, and industrial building maintenance.',
                'profile_image' => 'demo/profiles/contractor-laith-qasem.webp',
            ],
            [
                'name' => 'Musa Al-Rawashdeh', 'email' => 'contractor.musa@example.test', 'username' => 'demo-musa-rawashdeh',
                'phone' => '+962790000305', 'location' => 'Aqaba, Jordan', 'address' => 'Al-Shalala, Aqaba, Jordan', 'age' => 48,
                'experience_years' => 22, 'pricing_basis' => 'unit', 'service_rate' => 155.00,
                'previous_work' => 'Outdoor construction works, concrete paving, boundary walls, and commercial property renovations.',
                'profile_image' => 'demo/profiles/contractor-musa-rawashdeh.webp',
            ],
        ], 'contractor');

        $this->command?->info('Demo contractors seeded: 5');
    }
}
