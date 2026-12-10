<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\UsesDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    use UsesDemoData;

    public function run(): void
    {
        $this->ensureDemoSeedingAllowed();

        DB::transaction(function (): void {
            $this->call([
                // The project's existing DatabaseSeeder creates the product and service categories.
                DatabaseSeeder::class,
                DemoCompaniesSeeder::class,
                DemoCustomersSeeder::class,
                DemoContractorsSeeder::class,
                DemoCraftsmenSeeder::class,
                DemoProductsSeeder::class,
            ]);
        });

        $this->command?->newLine();
        $this->command?->info('Eymar demo dataset is ready: 4 companies, 20 products, 5 contractors, 8 craftsmen, and 5 customers.');
        $this->command?->info('Demo products are active for local marketplace testing. Demo records are not real businesses or service providers.');
    }
}
