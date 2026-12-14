<?php

namespace App\Services\Catalog;

use App\Models\Category;
use App\Models\Product;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

/**
 * Bulk-creates products from a JSON array (one object per product), the
 * same fields the admin product form takes. Existing SKUs are skipped, never
 * updated, except that an existing product with no images gets the row's
 * image_url. Optional image_url is downloaded and attached as the primary image.
 */
class ProductImportService
{
    public const PARENT_CATEGORY = 'Laboratory Equipment';

    private const MAX_IMAGE_BYTES = 4 * 1024 * 1024;

    /**
     * @param  array<int, mixed>  $rows
     * @return array<int, array{row: int, name: ?string, sku: ?string, status: string, product_id: ?int, image: string, messages: array<int, string>}>
     */
    public function import(array $rows): array
    {
        $results = [];

        foreach ($rows as $index => $row) {
            $results[] = $this->importRow($index + 1, is_array($row) ? $row : []);
        }

        return $results;
    }

    private function importRow(int $number, array $row): array
    {
        $result = [
            'row' => $number,
            'name' => is_string($row['name'] ?? null) ? $row['name'] : null,
            'sku' => is_string($row['sku'] ?? null) ? $row['sku'] : null,
            'status' => 'failed',
            'product_id' => null,
            'image' => 'none',
            'messages' => [],
        ];

        $validator = Validator::make($row, $this->rules());

        if ($validator->fails()) {
            $result['messages'] = $validator->errors()->all();

            return $result;
        }

        $data = $validator->validated();

        $existing = Product::withTrashed()->where('sku', $data['sku'])->first();

        if ($existing) {
            $result['status'] = 'skipped';
            $result['product_id'] = $existing->id;
            $result['messages'][] = 'A product with this SKU already exists; left unchanged.';

            // The one exception to "never update": an existing product that has
            // no photo yet gets the row's image, so photos can be back-filled by
            // re-importing the same file with image_url added.
            if (filled($data['image_url'] ?? null) && ! $existing->trashed() && ! $existing->images()->exists()) {
                $this->addImageToResult($result, $existing, $data);
            }

            return $result;
        }

        $product = DB::transaction(function () use ($data) {
            $specifications = collect($data['specifications'] ?? [])
                ->filter(fn ($value, $key) => filled($key) && filled($value))
                ->map(fn ($value) => (string) $value)
                ->all();

            return Product::create([
                'category_id' => $this->resolveCategory($data['category'])->id,
                'name' => $data['name'],
                'sku' => $data['sku'],
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'sale_price' => $data['sale_price'] ?? null,
                'stock_quantity' => $data['stock_quantity'] ?? 0,
                'stock_status' => $data['stock_status'] ?? 'in_stock',
                'manage_stock' => $data['manage_stock'] ?? true,
                'unit' => $data['unit'] ?? null,
                'specifications' => $specifications ?: null,
                'weight_grams' => $data['weight_grams'] ?? null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'is_active' => $data['is_active'] ?? true,
                'is_featured' => $data['is_featured'] ?? false,
            ]);
        });

        $result['status'] = 'created';
        $result['product_id'] = $product->id;

        if (filled($data['image_url'] ?? null)) {
            $this->addImageToResult($result, $product, $data);
        }

        return $result;
    }

    private function addImageToResult(array &$result, Product $product, array $data): void
    {
        $error = $this->attachImage($product, $data['image_url'], $data['image_alt'] ?? $data['name']);
        $result['image'] = $error === null ? 'added' : 'failed';

        if ($error !== null) {
            $result['messages'][] = 'Image not added: '.$error;
        }
    }

    private function rules(): array
    {
        return [
            'category' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'stock_status' => ['nullable', 'in:in_stock,out_of_stock,on_backorder,made_to_order'],
            'manage_stock' => ['nullable', 'boolean'],
            'unit' => ['nullable', 'string', 'max:255'],
            'specifications' => ['nullable', 'array'],
            'specifications.*' => ['nullable', 'string', 'max:255'],
            'weight_grams' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:155'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'image_url' => ['nullable', 'url:https', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Matches an existing category by name (case-insensitive); otherwise
     * creates it under "Laboratory Equipment" when that category exists.
     */
    private function resolveCategory(string $name): Category
    {
        $existing = Category::whereRaw('LOWER(name) = ?', [Str::lower($name)])->first();

        if ($existing) {
            return $existing;
        }

        $parent = Category::whereRaw('LOWER(name) = ?', [Str::lower(self::PARENT_CATEGORY)])->first();

        return Category::create([
            'name' => $name,
            'parent_id' => $parent?->id,
            'is_active' => true,
        ]);
    }

    /**
     * Downloads an image from a public https URL and stores it as the
     * product's primary image. Returns an error message, or null on success.
     */
    private function attachImage(Product $product, string $url, string $alt): ?string
    {
        $response = null;

        // Follow up to 3 redirects by hand so every hop gets the same host check.
        for ($hop = 0; $hop <= 3; $hop++) {
            if (! $this->isPublicHost(parse_url($url, PHP_URL_HOST) ?: '')) {
                return 'image host is not a public address.';
            }

            try {
                $response = Http::timeout(20)
                    ->withoutRedirecting()
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; UniversalScientificImporter/1.0)'])
                    ->get($url);
            } catch (Throwable $e) {
                return 'download failed.';
            }

            $location = $response->header('Location');

            if (! $response->redirect() || ! $location) {
                break;
            }

            $url = (string) UriResolver::resolve(new Uri($url), new Uri($location));

            if (! str_starts_with($url, 'https://')) {
                return 'image redirected to a non-https address.';
            }
        }

        if (! $response->successful()) {
            return 'download returned HTTP '.$response->status().'.';
        }

        $body = $response->body();

        if (strlen($body) === 0 || strlen($body) > self::MAX_IMAGE_BYTES) {
            return 'image is empty or larger than 4 MB.';
        }

        $info = @getimagesizefromstring($body);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if ($info === false || ! isset($extensions[$info['mime']])) {
            return 'file is not a JPG, PNG or WebP image.';
        }

        $path = 'products/'.Str::random(40).'.'.$extensions[$info['mime']];
        Storage::disk('public')->put($path, $body);

        $product->images()->update(['is_primary' => false]);
        $product->images()->create([
            'path' => $path,
            'alt_text' => Str::limit($alt, 255, ''),
            'is_primary' => true,
            'sort_order' => $product->images()->count(),
        ]);

        return null;
    }

    /**
     * Guards the server-side download against requests to internal hosts.
     */
    private function isPublicHost(string $host): bool
    {
        if ($host === '') {
            return false;
        }

        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);

        if ($ips === []) {
            return false;
        }

        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }

        return true;
    }
}
