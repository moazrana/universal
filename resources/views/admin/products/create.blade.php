<x-admin-layout title="New Product">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="bg-white rounded border border-gray-200 p-6">
        @include('admin.products._form', ['product' => null])
    </form>
</x-admin-layout>
