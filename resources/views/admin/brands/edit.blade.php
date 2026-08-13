<x-admin-layout title="Edit Brand">
    <form method="POST" action="{{ route('admin.brands.update', $brand) }}" enctype="multipart/form-data" class="card p-6">
        @method('PUT')
        @include('admin.brands._form')
    </form>
</x-admin-layout>
