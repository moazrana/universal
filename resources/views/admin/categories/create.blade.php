<x-admin-layout title="New Category">
    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="card p-6">
        @include('admin.categories._form', ['category' => null])
    </form>
</x-admin-layout>
