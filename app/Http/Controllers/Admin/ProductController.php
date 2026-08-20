<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductVariationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private ProductVariationService $variations)
    {
        //
    }

    public function index(): View
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::with(['category', 'brand'])
            ->orderBy('name')
            ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('msds_file')) {
            $data['msds_file'] = $request->file('msds_file')->store('msds', 'local');
        }

        $product = Product::create($data);

        $this->variations->sync($product, $request->input('attributes', []), $request->input('variations', []));

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product created. Add images below.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $product->load(['images', 'productAttributes.values', 'variations.attributeValues.attribute']);

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->prepareData($request);

        if ($request->hasFile('msds_file')) {
            if ($product->msds_file) {
                Storage::disk('local')->delete($product->msds_file);
            }
            $data['msds_file'] = $request->file('msds_file')->store('msds', 'local');
        }

        $product->update($data);

        $this->variations->sync($product, $request->input('attributes', []), $request->input('variations', []));

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        if ($product->msds_file) {
            Storage::disk('local')->delete($product->msds_file);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    private function prepareData(StoreProductRequest|UpdateProductRequest $request): array
    {
        $data = $request->safe()->except(['spec_keys', 'spec_values', 'msds_file', 'attributes', 'variations']);

        $keys = $request->input('spec_keys', []);
        $values = $request->input('spec_values', []);
        $specifications = [];

        foreach ($keys as $i => $key) {
            if (filled($key) && filled($values[$i] ?? null)) {
                $specifications[$key] = $values[$i];
            }
        }

        $data['specifications'] = $specifications ?: null;

        foreach (['manage_stock', 'is_restricted', 'requires_end_use_declaration', 'is_active', 'is_featured'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        return $data;
    }
}
