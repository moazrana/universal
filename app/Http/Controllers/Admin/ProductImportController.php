<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportProductsRequest;
use App\Models\Product;
use App\Services\Catalog\ProductImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductImportController extends Controller
{
    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('admin.products.import');
    }

    public function store(ImportProductsRequest $request, ProductImportService $importer): RedirectResponse
    {
        set_time_limit(300);

        $results = $importer->import($request->rows());

        return redirect()->route('admin.products.import')->with('importResults', $results);
    }
}
