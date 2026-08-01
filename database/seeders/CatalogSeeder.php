<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $labEquipment = Category::create([
            'name' => 'Laboratory Equipment',
            'description' => 'Analytical instruments, balances, ovens, and sterilizers for institutional and research laboratories across Pakistan.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $balances = Category::create([
            'name' => 'Analytical Balances',
            'parent_id' => $labEquipment->id,
            'description' => 'Precision analytical and top-loading balances for quality control, pharmaceutical, and academic laboratories.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $instruments = Category::create([
            'name' => 'Measurement Instruments',
            'parent_id' => $labEquipment->id,
            'description' => 'pH meters, conductivity meters, and other benchtop measurement instruments.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $ovens = Category::create([
            'name' => 'Ovens & Sterilizers',
            'parent_id' => $labEquipment->id,
            'description' => 'Universal ovens, incubators, and autoclave sterilizers for sample prep and sterilization.',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $labChemicals = Category::create([
            'name' => 'Laboratory Chemicals',
            'description' => 'AR and HPLC-grade solvents, acids, bases, and reagents, with MSDS provided on request.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $solvents = Category::create([
            'name' => 'Solvents',
            'parent_id' => $labChemicals->id,
            'description' => 'HPLC and AR-grade solvents for analytical and preparative laboratory work.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $acidsBases = Category::create([
            'name' => 'Acids & Bases',
            'parent_id' => $labChemicals->id,
            'description' => 'Analytical-reagent-grade acids and bases for titration, digestion, and general laboratory use.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $glassware = Category::create([
            'name' => 'Glassware',
            'description' => 'Borosilicate laboratory glassware — beakers, flasks, cylinders, and more.',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $consumables = Category::create([
            'name' => 'Consumables',
            'description' => 'Gloves, pipette tips, filter papers, and other laboratory consumables.',
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $mettlerToledo = Brand::create(['name' => 'Mettler Toledo', 'description' => 'Precision instruments for laboratory and industrial weighing.']);
        $memmert = Brand::create(['name' => 'Memmert', 'description' => 'German-engineered ovens, incubators, and sterilizers.']);
        $hanna = Brand::create(['name' => 'Hanna Instruments', 'description' => 'Portable and benchtop measurement instruments.']);
        $merck = Brand::create(['name' => 'Merck', 'description' => 'AR and HPLC-grade laboratory chemicals.']);
        $sigma = Brand::create(['name' => 'Sigma-Aldrich', 'description' => 'Research and analytical-grade chemicals and reagents.']);

        $products = [
            [
                'category_id' => $instruments->id,
                'brand_id' => $hanna->id,
                'name' => 'Hanna HI2211 Digital pH Meter',
                'sku' => 'HI2211',
                'short_description' => 'Benchtop pH/mV meter with automatic temperature compensation.',
                'description' => "The Hanna HI2211 is a reliable benchtop pH meter built for routine laboratory use. It features automatic calibration recognition, automatic temperature compensation, and a large LCD display for clear readings.\n\nSupplied with electrode holder, pH electrode, and calibration buffer sachets. Backed by Marshal Trading Corporation's nationwide service and genuine-parts guarantee.",
                'price' => 45000,
                'unit' => 'each',
                'stock_quantity' => 12,
                'is_featured' => true,
                'weight_grams' => 1800,
                'specifications' => ['Range' => '0.00 to 14.00 pH', 'Resolution' => '0.01 pH', 'Accuracy' => '±0.01 pH', 'Power' => '12VDC adapter'],
            ],
            [
                'category_id' => $balances->id,
                'brand_id' => $mettlerToledo->id,
                'name' => 'Mettler Toledo ME204 Analytical Balance',
                'sku' => 'ME204',
                'short_description' => '0.1 mg readability analytical balance for QC and research labs.',
                'description' => "The ME204 delivers reliable, precise results for routine laboratory weighing. Its glass draft shield and internal calibration make it well suited to pharmaceutical QC, academic, and research laboratories across Pakistan.\n\nGenuine Mettler Toledo unit, sourced and serviced by Marshal Trading Corporation — serving Pakistan's laboratories for over 40 years.",
                'price' => 285000,
                'unit' => 'each',
                'stock_quantity' => 4,
                'is_featured' => true,
                'weight_grams' => 6500,
                'specifications' => ['Capacity' => '220 g', 'Readability' => '0.1 mg', 'Calibration' => 'Internal', 'Pan size' => '90 mm'],
            ],
            [
                'category_id' => $ovens->id,
                'brand_id' => $memmert->id,
                'name' => 'Memmert UF55 Universal Oven',
                'sku' => 'MEM-UF55',
                'short_description' => '53-litre forced-convection universal oven, up to 300°C.',
                'description' => 'A forced-convection universal oven for drying, heating, and sample preparation, with a digital controller and adjustable air flap for precise temperature uniformity.',
                'price' => 195000,
                'unit' => 'each',
                'stock_quantity' => 3,
                'weight_grams' => 32000,
                'specifications' => ['Volume' => '53 L', 'Max. temperature' => '300 °C', 'Control' => 'Digital, single-section'],
            ],
            [
                'category_id' => $ovens->id,
                'brand_id' => $memmert->id,
                'name' => 'Memmert Autoclave Sterilizer 40L',
                'sku' => 'MEM-AC40',
                'short_description' => 'Tabletop steam sterilizer for glassware and media, 40-litre chamber.',
                'description' => 'A tabletop autoclave sterilizer suited to microbiology and general laboratory sterilization needs, with a 40-litre chamber and programmable sterilization cycles.',
                'price' => 320000,
                'unit' => 'each',
                'stock_quantity' => 2,
                'weight_grams' => 45000,
                'specifications' => ['Chamber volume' => '40 L', 'Max. pressure' => '2.2 bar', 'Cycle time' => '30–60 min'],
            ],
            [
                'category_id' => $solvents->id,
                'brand_id' => $merck->id,
                'name' => 'Methanol HPLC Grade 2.5L',
                'sku' => 'MRK-MEOH-25',
                'short_description' => 'HPLC-grade methanol, ≥99.9% purity, for chromatography and analytical use.',
                'description' => "HPLC-grade methanol suitable for chromatography, mass spectrometry, and general analytical laboratory work. Low UV absorbance and minimal particulate content for reliable baseline performance.\n\nMSDS available on request. Genuine Merck product, sourced and stored to specification by Marshal Trading Corporation.",
                'price' => 8500,
                'unit' => '2.5 L',
                'stock_quantity' => 40,
                'is_featured' => true,
                'cas_number' => '67-56-1',
                'chemical_formula' => 'CH3OH',
                'purity_grade' => 'HPLC Grade, ≥99.9%',
                'hazard_class' => 'Flammable liquid, Category 2; Acute toxicity, Category 3',
                'is_restricted' => false,
                'weight_grams' => 2100,
            ],
            [
                'category_id' => $solvents->id,
                'brand_id' => $merck->id,
                'name' => 'Ethanol Absolute AR Grade 2.5L',
                'sku' => 'MRK-ETOH-25',
                'short_description' => 'Absolute ethanol, AR grade, 99.9% purity.',
                'description' => 'Analytical-reagent-grade absolute ethanol for laboratory and preparative use. As a controlled/restricted item, purchase requires an end-use declaration and is subject to compliance review before dispatch.',
                'price' => 7200,
                'unit' => '2.5 L',
                'stock_quantity' => 25,
                'cas_number' => '64-17-5',
                'chemical_formula' => 'C2H5OH',
                'purity_grade' => 'AR, 99.9%',
                'hazard_class' => 'Flammable liquid, Category 2',
                'is_restricted' => true,
                'requires_end_use_declaration' => true,
                'weight_grams' => 2100,
            ],
            [
                'category_id' => $acidsBases->id,
                'brand_id' => $merck->id,
                'name' => 'Sulfuric Acid 98% AR Grade 2.5L',
                'sku' => 'MRK-H2SO4-25',
                'short_description' => 'Concentrated sulfuric acid, 98%, AR grade, for digestion and titration.',
                'description' => 'Analytical-reagent-grade concentrated sulfuric acid for laboratory digestion, titration, and synthesis work. Corrosive — as a restricted item, purchase requires an institutional end-use declaration and is subject to compliance review.',
                'price' => 6800,
                'unit' => '2.5 L',
                'stock_quantity' => 18,
                'cas_number' => '7664-93-9',
                'chemical_formula' => 'H2SO4',
                'purity_grade' => 'AR, 98%',
                'hazard_class' => 'Corrosive, Category 1A; Skin corrosion',
                'is_restricted' => true,
                'requires_end_use_declaration' => true,
                'weight_grams' => 4600,
            ],
            [
                'category_id' => $acidsBases->id,
                'brand_id' => $sigma->id,
                'name' => 'Sodium Hydroxide Pellets AR Grade 500g',
                'sku' => 'SIG-NAOH-500',
                'short_description' => 'AR-grade sodium hydroxide pellets, 99% purity.',
                'description' => 'Analytical-reagent-grade sodium hydroxide pellets for titration, buffer preparation, and general laboratory use.',
                'price' => 2200,
                'unit' => '500 g',
                'stock_quantity' => 60,
                'cas_number' => '1310-73-2',
                'chemical_formula' => 'NaOH',
                'purity_grade' => 'AR, 99%',
                'hazard_class' => 'Corrosive, Category 1B',
                'is_restricted' => false,
                'weight_grams' => 550,
            ],
            [
                'category_id' => $glassware->id,
                'brand_id' => null,
                'name' => 'Borosilicate Beaker Set (50/100/250/500 mL)',
                'sku' => 'GLS-BKR-SET4',
                'short_description' => 'Set of four borosilicate glass beakers in common laboratory sizes.',
                'description' => 'A set of four borosilicate 3.3 glass beakers in the most commonly used laboratory sizes — 50 mL, 100 mL, 250 mL, and 500 mL — with printed graduations.',
                'price' => 3200,
                'unit' => 'set of 4',
                'stock_quantity' => 80,
                'weight_grams' => 900,
            ],
            [
                'category_id' => $consumables->id,
                'brand_id' => null,
                'name' => 'Nitrile Examination Gloves (Box of 100)',
                'sku' => 'CON-GLV-NIT100',
                'short_description' => 'Powder-free nitrile examination gloves, box of 100.',
                'description' => 'Powder-free, textured-fingertip nitrile examination gloves suited to general laboratory and chemical-handling use. Sold by the box of 100.',
                'price' => 1800,
                'unit' => 'box of 100',
                'stock_quantity' => 150,
                'weight_grams' => 450,
            ],
        ];

        foreach ($products as $data) {
            $product = Product::create([
                ...$data,
                'currency' => 'PKR',
                'stock_status' => 'in_stock',
                'manage_stock' => true,
                'is_active' => true,
                'meta_title' => Str::limit($data['name'].' | Marshal Trading Corporation', 60, ''),
                'meta_description' => Str::limit($data['short_description'], 155, ''),
            ]);

            $path = $this->placeholderImage($product->name, $product->sku);

            $product->images()->create([
                'path' => $path,
                'alt_text' => $product->name.' — product photo',
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }
    }

    private function placeholderImage(string $name, string $sku): string
    {
        $width = 800;
        $height = 600;
        $image = imagecreatetruecolor($width, $height);

        $bg = imagecolorallocate($image, 243, 244, 246); // gray-100
        $border = imagecolorallocate($image, 209, 213, 219); // gray-300
        $text = imagecolorallocate($image, 55, 65, 81); // gray-700

        imagefilledrectangle($image, 0, 0, $width, $height, $bg);
        imagerectangle($image, 4, 4, $width - 5, $height - 5, $border);

        $wrapped = wordwrap($name, 28, "\n", true);
        $lines = explode("\n", $wrapped);
        $lineHeight = 28;
        $startY = ($height / 2) - ((count($lines) * $lineHeight) / 2);

        foreach ($lines as $i => $line) {
            imagestring($image, 5, 60, (int) ($startY + $i * $lineHeight), $line, $text);
        }

        imagestring($image, 3, 60, $height - 40, "SKU: {$sku}", $border);

        ob_start();
        imagejpeg($image, null, 85);
        $contents = ob_get_clean();
        imagedestroy($image);

        $path = 'products/'.Str::slug($sku).'.jpg';
        Storage::disk('public')->put($path, $contents);

        return $path;
    }
}
