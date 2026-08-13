<x-admin-layout title="Edit Category">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="card p-6">
        @method('PUT')
        @include('admin.categories._form')
    </form>
</x-admin-layout>
