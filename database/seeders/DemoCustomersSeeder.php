<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Concerns\UsesDemoData;
use Illuminate\Database\Seeder;

class DemoCustomersSeeder extends Seeder
{
    use UsesDemoData;

    public function run(): void
    {
        $this->ensureDemoSeedingAllowed();
        $password = $this->demoPassword();

        $customers = [
            ['name' => 'Sara Khalil', 'email' => 'customer.sara@example.test', 'username' => 'demo-sara-khalil', 'phone' => '+962790000201', 'location' => 'Amman, Jordan', 'address' => 'Jubaiha, Amman, Jordan', 'age' => 29, 'image' => 'demo/profiles/customer-sara-khalil.webp'],
            ['name' => 'Mahmoud Saleh', 'email' => 'customer.mahmoud@example.test', 'username' => 'demo-mahmoud-saleh', 'phone' => '+962790000202', 'location' => 'Irbid, Jordan', 'address' => 'Al-Husn, Irbid, Jordan', 'age' => 36, 'image' => 'demo/profiles/customer-mahmoud-saleh.webp'],
            ['name' => 'Rana Odeh', 'email' => 'customer.rana@example.test', 'username' => 'demo-rana-odeh', 'phone' => '+962790000203', 'location' => 'Zarqa, Jordan', 'address' => 'Prince Mohammad District, Zarqa, Jordan', 'age' => 32, 'image' => 'demo/profiles/customer-rana-odeh.webp'],
            ['name' => 'Tareq Masri', 'email' => 'customer.tareq@example.test', 'username' => 'demo-tareq-masri', 'phone' => '+962790000204', 'location' => 'Amman, Jordan', 'address' => 'Tabarbour, Amman, Jordan', 'age' => 41, 'image' => 'demo/profiles/customer-tareq-masri.webp'],
            ['name' => 'Noor Haddad', 'email' => 'customer.noor@example.test', 'username' => 'demo-noor-haddad', 'phone' => '+962790000205', 'location' => 'Aqaba, Jordan', 'address' => 'Al-Rawnaq, Aqaba, Jordan', 'age' => 27, 'image' => 'demo/profiles/customer-noor-haddad.webp'],
        ];

        foreach ($customers as $customer) {
            $existing = User::query()->where('email', $customer['email'])->first();

            User::query()->updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'email_verified_at' => now(),
                    'password' => $password,
                    'role' => 'customer',
                    'phone' => $customer['phone'],
                    'location' => $customer['location'],
                    'status' => 'active',
                    'username' => $customer['username'],
                    'age' => $customer['age'],
                    'address' => $customer['address'],
                    'profile_image_path' => $this->existingDemoImage(
                        $customer['image'],
                        $existing?->profile_image_path,
                    ),
                ],
            );
        }

        $this->command?->info('Demo customers seeded: 5');
    }
}
