<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\Concerns\UsesDemoData;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoProductsSeeder extends Seeder
{
    use UsesDemoData;

    public function run(): void
    {
        $this->ensureDemoSeedingAllowed();

        $sellerEmails = [
            'company.albinaa@example.test',
            'company.jordanbuild@example.test',
            'company.modernequipment@example.test',
            'company.irbidtools@example.test',
        ];

        $sellers = User::query()->whereIn('email', $sellerEmails)->get()->keyBy('email');
        foreach ($sellerEmails as $email) {
            if (! $sellers->has($email)) {
                throw new RuntimeException("Demo company {$email} was not found. Run DemoCompaniesSeeder first.");
            }
        }

        $categories = Category::query()->where('type', 'product')->get()->keyBy('slug');

        $products = [
            [
                'seller' => 'company.albinaa@example.test', 'category' => 'product-building-materials',
                'name' => 'Portland Cement 50 kg', 'slug' => 'demo-portland-cement-50kg', 'type' => 'material',
                'description' => 'General-purpose Portland cement for concrete, blockwork, foundations, and masonry. Supplied in a sealed 50 kg bag. Store in a dry, covered place and keep bags raised above the floor.',
                'price' => 4.25, 'stock' => 320, 'manufacturer' => 'Jordan Cement Industries', 'country' => 'Jordan',
                'production' => '2026-10-01', 'expiry' => '2027-04-01', 'storage' => 'Keep sealed bags in a dry, ventilated warehouse, away from moisture and direct contact with the ground.',
                'risk' => 'Cement dust may irritate eyes and skin. Use gloves, eye protection, and a suitable dust mask when handling.',
                'usage' => 'For general concrete, mortar, plastering, and masonry applications. Follow the project mix design and manufacturer instructions.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/portland-cement-50kg.webp',
            ],
            [
                'seller' => 'company.albinaa@example.test', 'category' => 'product-building-materials',
                'name' => 'Reinforcement Steel Bars 12 mm', 'slug' => 'demo-reinforcement-steel-bars-12mm', 'type' => 'material',
                'description' => 'Deformed reinforcing steel bars with a nominal 12 mm diameter for reinforced concrete slabs, beams, columns, and foundations. Price is listed per standard bundle for demo purposes.',
                'price' => 485.00, 'stock' => 18, 'manufacturer' => 'Amman Steel Works', 'country' => 'Jordan',
                'production' => '2026-08-01', 'expiry' => '2031-08-01', 'storage' => 'Store on raised racks in a well-drained area. Separate different diameters and protect from prolonged exposure to standing water.',
                'risk' => 'Steel bars are heavy and have sharp ends. Use lifting equipment where appropriate, gloves, and protective footwear.',
                'usage' => 'For reinforcement in concrete structures. Cutting, bending, spacing, and installation must follow approved structural drawings.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/reinforcement-steel-bars-12mm.webp',
            ],
            [
                'seller' => 'company.albinaa@example.test', 'category' => 'product-building-materials',
                'name' => 'Hollow Concrete Block 20 cm', 'slug' => 'demo-hollow-concrete-block-20cm', 'type' => 'material',
                'description' => 'Standard 20 cm hollow concrete masonry block for partition and external wall construction. Sold per block; quantity can be adjusted to suit the project.',
                'price' => 0.68, 'stock' => 2400, 'manufacturer' => 'Balqa Concrete Products', 'country' => 'Jordan',
                'production' => '2026-09-15', 'expiry' => '2036-09-15', 'storage' => 'Stack on a firm, level surface and protect from impact during transport and unloading.',
                'risk' => 'Concrete blocks are heavy and may chip during handling. Use safe lifting techniques and protective gloves.',
                'usage' => 'For masonry wall construction. Use suitable mortar and follow the wall layout and structural specifications.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/hollow-concrete-block-20cm.webp',
            ],
            [
                'seller' => 'company.albinaa@example.test', 'category' => 'product-paint-and-finishing',
                'name' => 'Bituminous Waterproofing Membrane 4 mm', 'slug' => 'demo-waterproofing-membrane-4mm', 'type' => 'material',
                'description' => 'APP-modified bituminous waterproofing membrane, 4 mm thick, supplied in a roll for roof and foundation waterproofing systems.',
                'price' => 29.50, 'stock' => 95, 'manufacturer' => 'Petra Waterproofing Industries', 'country' => 'Jordan',
                'production' => '2026-09-01', 'expiry' => '2028-09-01', 'storage' => 'Store rolls upright in a shaded, dry area and protect them from heat, punctures, and deformation.',
                'risk' => 'Torch-applied installation involves heat and fire hazards. Installation should be performed by trained personnel with appropriate fire precautions.',
                'usage' => 'For roof, basement, and foundation waterproofing as part of a specified membrane system. Prepare and prime the substrate before application.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/bituminous-waterproofing-membrane.webp',
            ],
            [
                'seller' => 'company.albinaa@example.test', 'category' => 'product-building-materials',
                'name' => 'Moisture-Resistant Gypsum Board 12.5 mm', 'slug' => 'demo-moisture-resistant-gypsum-board', 'type' => 'material',
                'description' => '12.5 mm moisture-resistant gypsum board for interior partitions and ceilings in areas exposed to occasional humidity. Supplied as a standard-size sheet.',
                'price' => 7.25, 'stock' => 180, 'manufacturer' => 'Levant Gypsum Board', 'country' => 'Jordan',
                'production' => '2026-07-01', 'expiry' => '2031-07-01', 'storage' => 'Store flat on a level surface in a dry indoor area. Keep edges protected and avoid direct moisture exposure.',
                'risk' => 'Cutting creates dust and sharp edges. Use eye protection, gloves, and a suitable dust mask.',
                'usage' => 'For non-structural interior partitions and ceiling systems using compatible framing, screws, and jointing materials.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/moisture-resistant-gypsum-board.webp',
            ],
            [
                'seller' => 'company.albinaa@example.test', 'category' => 'product-building-materials',
                'name' => 'Rockwool Insulation Panel 50 mm', 'slug' => 'demo-rockwool-insulation-panel-50mm', 'type' => 'material',
                'description' => '50 mm mineral wool insulation panel designed for thermal and acoustic insulation in suitable wall, roof, and partition assemblies.',
                'price' => 18.75, 'stock' => 110, 'manufacturer' => 'Jordan Insulation Products', 'country' => 'Jordan',
                'production' => '2026-06-01', 'expiry' => '2031-06-01', 'storage' => 'Keep wrapped panels dry and protected from compression, dust, and damage before installation.',
                'risk' => 'Fibres and dust may irritate skin, eyes, and respiratory tract. Use gloves, long sleeves, eye protection, and a dust mask.',
                'usage' => 'Install within a compatible insulation system and follow the specified thickness, density, and fire-performance requirements.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/rockwool-insulation-panel-50mm.webp',
            ],
            [
                'seller' => 'company.jordanbuild@example.test', 'category' => 'product-building-materials',
                'name' => 'Porcelain Floor Tiles 60 × 60 cm', 'slug' => 'demo-porcelain-floor-tiles-60x60', 'type' => 'material',
                'description' => 'Matte-finish porcelain floor tiles, 60 × 60 cm, suitable for residential and selected commercial interior floors. Sold per square metre for demo purposes.',
                'price' => 12.90, 'stock' => 260, 'manufacturer' => 'Levant Ceramics', 'country' => 'Jordan',
                'production' => '2026-03-01', 'expiry' => '2036-03-01', 'storage' => 'Keep cartons flat on a stable surface and protect tile edges from impact during storage and transport.',
                'risk' => 'Tile edges can be sharp and cutting produces silica-containing dust. Use eye protection and suitable dust controls.',
                'usage' => 'For floor installation using a compatible tile adhesive and grout. Check substrate preparation and layout before installation.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/porcelain-floor-tiles-60x60.webp',
            ],
            [
                'seller' => 'company.jordanbuild@example.test', 'category' => 'product-paint-and-finishing',
                'name' => 'Interior Emulsion Paint 18 L', 'slug' => 'demo-interior-emulsion-paint-18l', 'type' => 'material',
                'description' => 'Water-based interior emulsion paint for plastered walls and ceilings. An 18-litre pail suitable for common residential finishing work.',
                'price' => 27.00, 'stock' => 75, 'manufacturer' => 'Petra Coatings', 'country' => 'Jordan',
                'production' => '2026-10-01', 'expiry' => '2028-10-01', 'storage' => 'Keep the container tightly closed in a cool, shaded place and protect from freezing and direct sunlight.',
                'risk' => 'Avoid eye contact and prolonged skin contact. Provide ventilation during application and follow the product safety label.',
                'usage' => 'For interior wall and ceiling finishing on suitably prepared surfaces. Apply according to the manufacturer coverage and drying guidance.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/interior-emulsion-paint-18l.webp',
            ],
            [
                'seller' => 'company.jordanbuild@example.test', 'category' => 'product-plumbing-supplies',
                'name' => 'PVC Water Pipe 1 inch, 4 m', 'slug' => 'demo-pvc-water-pipe-1inch-4m', 'type' => 'material',
                'description' => 'Rigid PVC pipe, 1 inch nominal size and 4 metres long, for compatible cold-water plumbing applications.',
                'price' => 4.80, 'stock' => 190, 'manufacturer' => 'Jordan Pipe Industries', 'country' => 'Jordan',
                'production' => '2026-06-15', 'expiry' => '2036-06-15', 'storage' => 'Store pipes horizontally on a level support and protect from direct sunlight, excessive heat, and bending.',
                'risk' => 'Cutting may produce sharp edges and plastic debris. Use eye protection and deburr cut ends before joining.',
                'usage' => 'For compatible plumbing installations using the correct fittings, solvent cement, and pressure rating.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/pvc-water-pipe-1inch.webp',
            ],
            [
                'seller' => 'company.jordanbuild@example.test', 'category' => 'product-electrical-supplies',
                'name' => 'Copper Electrical Cable 2.5 mm², 100 m', 'slug' => 'demo-copper-electrical-cable-25mm-100m', 'type' => 'material',
                'description' => 'Insulated copper electrical cable with a 2.5 mm² conductor cross-section, supplied as a 100-metre coil for suitable building electrical circuits.',
                'price' => 48.00, 'stock' => 48, 'manufacturer' => 'Jordan Cable Manufacturing', 'country' => 'Jordan',
                'production' => '2026-06-01', 'expiry' => '2036-06-01', 'storage' => 'Keep cable coils dry, protected from crushing, sharp edges, and direct sunlight. Retain the original packaging until installation.',
                'risk' => 'Electrical installation must be performed by qualified personnel with circuits isolated and tested before work.',
                'usage' => 'For electrical wiring where the conductor size, insulation type, and current rating match the approved electrical design.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/copper-electrical-cable-25mm.webp',
            ],
            [
                'seller' => 'company.jordanbuild@example.test', 'category' => 'product-paint-and-finishing',
                'name' => 'Flexible Tile Adhesive 20 kg', 'slug' => 'demo-flexible-tile-adhesive-20kg', 'type' => 'material',
                'description' => 'Cement-based flexible tile adhesive in a 20 kg bag for compatible ceramic and porcelain tile installations on prepared substrates.',
                'price' => 6.50, 'stock' => 210, 'manufacturer' => 'Petra Building Chemicals', 'country' => 'Jordan',
                'production' => '2026-10-01', 'expiry' => '2027-10-01', 'storage' => 'Store sealed bags in a cool, dry warehouse and use before the stated expiry date.',
                'risk' => 'Cement-based adhesive can irritate skin and eyes. Wear gloves and eye protection and avoid breathing dust.',
                'usage' => 'Mix with the specified amount of clean water and apply using a suitable notched trowel according to the product instructions.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/flexible-tile-adhesive-20kg.webp',
            ],
            [
                'seller' => 'company.jordanbuild@example.test', 'category' => 'product-plumbing-supplies',
                'name' => 'Ceramic Wash Basin', 'slug' => 'demo-ceramic-wash-basin', 'type' => 'material',
                'description' => 'White glazed ceramic wash basin for standard bathroom installations. Tap, trap, and mounting accessories are listed separately.',
                'price' => 39.00, 'stock' => 34, 'manufacturer' => 'Levant Sanitary Ware', 'country' => 'Jordan',
                'production' => '2026-08-01', 'expiry' => '2036-08-01', 'storage' => 'Keep in its protective carton on a flat surface and avoid impacts to corners and glazed edges.',
                'risk' => 'Ceramic products are fragile and may break into sharp pieces. Handle with care and use suitable lifting support.',
                'usage' => 'For bathroom installation with compatible brackets or a vanity unit and suitable plumbing connections.',
                'rentable' => false, 'rental_rate' => null, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/ceramic-wash-basin.webp',
            ],
            [
                'seller' => 'company.modernequipment@example.test', 'category' => 'product-equipment',
                'name' => 'Concrete Mixer 160 L', 'slug' => 'demo-concrete-mixer-160l', 'type' => 'equipment',
                'description' => 'Portable 160-litre drum concrete mixer for small construction sites, repair work, and material preparation.',
                'price' => 420.00, 'stock' => 5, 'manufacturer' => 'Modern Site Equipment', 'country' => 'China',
                'production' => null, 'expiry' => null, 'storage' => 'Clean the drum after use, store under cover, and inspect the cable, frame, and rotating parts before operation.',
                'risk' => 'Keep hands and tools clear of the rotating drum and isolate the power supply before cleaning or maintenance.',
                'usage' => 'For mixing concrete and mortar batches within the rated capacity. Operate on stable, level ground.',
                'rentable' => true, 'rental_rate' => 14.00, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/concrete-mixer-160l.webp',
            ],
            [
                'seller' => 'company.modernequipment@example.test', 'category' => 'product-equipment',
                'name' => 'Portable Diesel Generator 5 kVA', 'slug' => 'demo-diesel-generator-5kva', 'type' => 'equipment',
                'description' => 'Portable 5 kVA diesel generator for temporary site power and compatible construction equipment.',
                'price' => 685.00, 'stock' => 3, 'manufacturer' => 'Atlas Power Equipment', 'country' => 'China',
                'production' => null, 'expiry' => null, 'storage' => 'Store in a dry, ventilated location. Keep fuel in approved containers and follow the maintenance schedule.',
                'risk' => 'Never operate indoors or in enclosed spaces due to carbon monoxide. Keep away from fuel ignition sources and use proper grounding.',
                'usage' => 'For temporary power supply within the generator rated output. Load planning and electrical connection must be handled safely.',
                'rentable' => true, 'rental_rate' => 20.00, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/diesel-generator-5kva.webp',
            ],
            [
                'seller' => 'company.modernequipment@example.test', 'category' => 'product-tools',
                'name' => 'Rotary Hammer Drill 1500 W', 'slug' => 'demo-rotary-hammer-drill-1500w', 'type' => 'equipment',
                'description' => 'Heavy-duty 1500 W rotary hammer drill for drilling and light chiselling in concrete and masonry using compatible bits.',
                'price' => 175.00, 'stock' => 9, 'manufacturer' => 'ProSite Tools', 'country' => 'Germany',
                'production' => null, 'expiry' => null, 'storage' => 'Keep in its carrying case in a dry place. Inspect the power cable, chuck, and accessories before use.',
                'risk' => 'Use eye, hearing, and respiratory protection. Check for concealed electrical cables and pipes before drilling.',
                'usage' => 'For drilling into suitable concrete and masonry surfaces with the correct bit and operating mode.',
                'rentable' => true, 'rental_rate' => 8.00, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/rotary-hammer-drill.webp',
            ],
            [
                'seller' => 'company.modernequipment@example.test', 'category' => 'product-equipment',
                'name' => 'Mobile Scaffolding Tower 5 m', 'slug' => 'demo-mobile-scaffolding-tower-5m', 'type' => 'equipment',
                'description' => 'Modular mobile aluminium scaffolding tower with a working platform for suitable indoor and outdoor maintenance tasks.',
                'price' => 940.00, 'stock' => 4, 'manufacturer' => 'SafeReach Access Systems', 'country' => 'Turkey',
                'production' => null, 'expiry' => null, 'storage' => 'Store components dry and stacked by type. Inspect frames, braces, wheels, and locking pins before assembly.',
                'risk' => 'Fall and overturning hazards apply. Assemble on firm level ground and use the required guardrails and stabilisers.',
                'usage' => 'For temporary elevated access within the manufacturer load rating and assembly instructions. Do not move while occupied.',
                'rentable' => true, 'rental_rate' => 24.00, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/mobile-scaffolding-tower.webp',
            ],
            [
                'seller' => 'company.modernequipment@example.test', 'category' => 'product-tools',
                'name' => 'Self-Leveling Laser Level', 'slug' => 'demo-self-leveling-laser-level', 'type' => 'equipment',
                'description' => 'Self-leveling laser level for interior alignment, tile layout, partition installation, and general setting-out tasks.',
                'price' => 115.00, 'stock' => 7, 'manufacturer' => 'Precision Site Instruments', 'country' => 'Germany',
                'production' => null, 'expiry' => null, 'storage' => 'Store in the protective case, remove batteries for long storage, and protect the instrument from drops and moisture.',
                'risk' => 'Avoid direct eye exposure to the laser beam and follow the instrument safety classification.',
                'usage' => 'For indoor alignment and levelling tasks on stable tripods or mounting brackets.',
                'rentable' => true, 'rental_rate' => 6.00, 'driver_name' => null, 'driver_phone' => null,
                'image' => 'demo/products/self-leveling-laser-level.webp',
            ],
            [
                'seller' => 'company.irbidtools@example.test', 'category' => 'product-machinery',
                'name' => 'Mini Excavator 3.5 Ton', 'slug' => 'demo-mini-excavator-35-ton', 'type' => 'machinery',
                'description' => 'Compact 3.5-ton mini excavator for trenching, landscaping, site preparation, and light excavation in restricted-access locations.',
                'price' => 28500.00, 'stock' => 2, 'manufacturer' => 'East Ridge Machinery', 'country' => 'Japan',
                'production' => '2022-05-01', 'expiry' => '2032-05-01', 'storage' => 'Park on level ground, lower attachments, secure the machine, and follow the scheduled inspection and maintenance plan.',
                'risk' => 'Only trained operators should use the machine. Maintain an exclusion zone around the swing radius and moving tracks.',
                'usage' => 'For excavation and earthmoving tasks within the machine capacity and site safety plan.',
                'rentable' => true, 'rental_rate' => 165.00, 'driver_name' => 'Samir Khalaf', 'driver_phone' => '+962790000411',
                'image' => 'demo/products/mini-excavator-35-ton.webp',
            ],
            [
                'seller' => 'company.irbidtools@example.test', 'category' => 'product-machinery',
                'name' => 'Wheel Loader 2 m³ Bucket', 'slug' => 'demo-wheel-loader-2m3', 'type' => 'machinery',
                'description' => 'Medium wheel loader with a nominal 2 m³ bucket for loading aggregates, moving soil, and general material handling on construction sites.',
                'price' => 52000.00, 'stock' => 1, 'manufacturer' => 'East Ridge Machinery', 'country' => 'Japan',
                'production' => '2021-04-01', 'expiry' => '2031-04-01', 'storage' => 'Park on firm level ground, lower the bucket, secure the machine, and follow the service schedule.',
                'risk' => 'Use a trained operator. Keep personnel clear of the bucket and reversing path and follow site traffic management.',
                'usage' => 'For loading and moving aggregates and bulk materials within the rated operating capacity.',
                'rentable' => true, 'rental_rate' => 210.00, 'driver_name' => 'Faris Odeh', 'driver_phone' => '+962790000412',
                'image' => 'demo/products/wheel-loader-2m3.webp',
            ],
            [
                'seller' => 'company.irbidtools@example.test', 'category' => 'product-machinery',
                'name' => 'Backhoe Loader 4×4', 'slug' => 'demo-backhoe-loader-4x4', 'type' => 'machinery',
                'description' => 'Four-wheel-drive backhoe loader for excavation, trenching, loading, and general construction-site utility work.',
                'price' => 47500.00, 'stock' => 1, 'manufacturer' => 'Levant Heavy Equipment', 'country' => 'Turkey',
                'production' => '2020-09-01', 'expiry' => '2030-09-01', 'storage' => 'Park securely, lower front and rear attachments, and complete routine inspection before each shift.',
                'risk' => 'Use a qualified operator and ensure bystanders remain outside the working and reversing zones.',
                'usage' => 'For light-to-medium excavation and loading tasks using approved attachments and within the rated capacity.',
                'rentable' => true, 'rental_rate' => 195.00, 'driver_name' => 'Nidal Hammad', 'driver_phone' => '+962790000413',
                'image' => 'demo/products/backhoe-loader-4x4.webp',
            ],
        ];

        $createdOrUpdated = 0;

        foreach ($products as $row) {
            $category = $categories->get($row['category']);
            if (! $category) {
                throw new RuntimeException(
                    "Required product category '{$row['category']}' was not found. Run the default DatabaseSeeder first."
                );
            }

            $seller = $sellers->get($row['seller']);
            $existing = Product::query()->where('slug', $row['slug'])->first();
            $imagePath = $this->existingDemoImage($row['image'], $existing?->image_path);

            Product::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'seller_id' => $seller->id,
                    'category_id' => $category->id,
                    'name' => $row['name'],
                    'description' => $row['description'],
                    'price' => $row['price'],
                    'stock' => $row['stock'],
                    'image_path' => $imagePath,
                    'is_active' => true,
                    'product_type' => $row['type'],
                    'manufacturing_company' => $row['manufacturer'],
                    'manufacturing_country' => $row['country'],
                    'production_date' => $row['production'],
                    'expiry_date' => $row['expiry'],
                    'storage_info' => $row['storage'],
                    'risk_info' => $row['risk'],
                    'usage_info' => $row['usage'],
                    'driver_name' => $row['driver_name'],
                    'driver_phone' => $row['driver_phone'],
                    'is_rentable' => $row['rentable'],
                    'rental_rate_per_day' => $row['rental_rate'],
                ],
            );

            $createdOrUpdated++;
        }

        $this->command?->info("Demo products created or updated: {$createdOrUpdated}");
    }
}
