<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\UsesDemoData;
use Illuminate\Database\Seeder;

class DemoCraftsmenSeeder extends Seeder
{
    use UsesDemoData;

    public function run(): void
    {
        $this->ensureDemoSeedingAllowed();

        $this->seedServiceProviders([
            [
                'name' => 'Omar Abu Rumman', 'email' => 'craftsman.omar@example.test', 'username' => 'demo-omar-electrician',
                'phone' => '+962790000401', 'location' => 'Amman, Jordan', 'address' => 'Shmeisani, Amman, Jordan', 'age' => 34,
                'experience_years' => 10, 'pricing_basis' => 'hourly', 'service_rate' => 18.00,
                'previous_work' => 'Residential electrical wiring, distribution boards, lighting installation, and electrical troubleshooting.',
                'profile_image' => 'demo/profiles/craftsman-omar-abu-rumman.webp',
            ],
            [
                'name' => 'Yousef Darwish', 'email' => 'craftsman.yousef@example.test', 'username' => 'demo-yousef-plumber',
                'phone' => '+962790000402', 'location' => 'Irbid, Jordan', 'address' => 'University Street, Irbid, Jordan', 'age' => 31,
                'experience_years' => 8, 'pricing_basis' => 'hourly', 'service_rate' => 15.00,
                'previous_work' => 'Water supply and drainage installation, bathroom fittings, leak repair, and PVC piping.',
                'profile_image' => 'demo/profiles/craftsman-yousef-darwish.webp',
            ],
            [
                'name' => 'Khaled Masri', 'email' => 'craftsman.khaled@example.test', 'username' => 'demo-khaled-carpenter',
                'phone' => '+962790000403', 'location' => 'Zarqa, Jordan', 'address' => 'Jabal Tareq, Zarqa, Jordan', 'age' => 38,
                'experience_years' => 14, 'pricing_basis' => 'unit', 'service_rate' => 35.00,
                'previous_work' => 'Custom kitchen cabinets, wardrobes, door installation, and interior woodwork.',
                'profile_image' => 'demo/profiles/craftsman-khaled-masri.webp',
            ],
            [
                'name' => 'Nour Odeh', 'email' => 'craftsman.nour@example.test', 'username' => 'demo-nour-painter',
                'phone' => '+962790000404', 'location' => 'Amman, Jordan', 'address' => 'Abdoun, Amman, Jordan', 'age' => 29,
                'experience_years' => 7, 'pricing_basis' => 'unit', 'service_rate' => 3.50,
                'previous_work' => 'Interior wall painting, surface preparation, decorative finishes, and repainting projects.',
                'profile_image' => 'demo/profiles/craftsman-nour-odeh.webp',
            ],
            [
                'name' => 'Basel Tawalbeh', 'email' => 'craftsman.basel@example.test', 'username' => 'demo-basel-tiler',
                'phone' => '+962790000405', 'location' => 'Irbid, Jordan', 'address' => 'Al-Hashmi, Irbid, Jordan', 'age' => 41,
                'experience_years' => 15, 'pricing_basis' => 'unit', 'service_rate' => 8.00,
                'previous_work' => 'Floor and wall ceramic installation, porcelain tiling, bathroom tiling, and grout finishing.',
                'profile_image' => 'demo/profiles/craftsman-basel-tawalbeh.webp',
            ],
            [
                'name' => 'Alaa Hamdan', 'email' => 'craftsman.alaa@example.test', 'username' => 'demo-alaa-hvac',
                'phone' => '+962790000406', 'location' => 'Amman, Jordan', 'address' => 'Marj Al-Hamam, Amman, Jordan', 'age' => 35,
                'experience_years' => 9, 'pricing_basis' => 'hourly', 'service_rate' => 22.00,
                'previous_work' => 'Split air-conditioning installation, preventive maintenance, refrigerant checks, and ventilation troubleshooting.',
                'profile_image' => 'demo/profiles/craftsman-alaa-hamdan.webp',
            ],
            [
                'name' => 'Hani Zureikat', 'email' => 'craftsman.hani@example.test', 'username' => 'demo-hani-welder',
                'phone' => '+962790000407', 'location' => 'Zarqa, Jordan', 'address' => 'Russeifa, Zarqa, Jordan', 'age' => 43,
                'experience_years' => 18, 'pricing_basis' => 'hourly', 'service_rate' => 20.00,
                'previous_work' => 'Metal gates, steel railings, light structural fabrication, and on-site welding repairs.',
                'profile_image' => 'demo/profiles/craftsman-hani-zureikat.webp',
            ],
            [
                'name' => 'Rami Qudah', 'email' => 'craftsman.rami@example.test', 'username' => 'demo-rami-gypsum',
                'phone' => '+962790000408', 'location' => 'Amman, Jordan', 'address' => 'Tla Al-Ali, Amman, Jordan', 'age' => 33,
                'experience_years' => 9, 'pricing_basis' => 'unit', 'service_rate' => 7.50,
                'previous_work' => 'Gypsum board partitions, suspended ceilings, decorative cornices, and drywall repairs.',
                'profile_image' => 'demo/profiles/craftsman-rami-qudah.webp',
            ],
        ], 'craftsman');

        $this->command?->info('Demo craftsmen seeded: 8');
    }
}
