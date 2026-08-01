<x-admin-layout title="Edit Product">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="bg-white rounded border border-gray-200 p-6 mb-6">
        @method('PUT')
        @include('admin.products._form')
    </form>

    <div class="bg-white rounded border border-gray-200 p-6">
        @include('admin.products._images')
    </div>
</x-admin-layout>
