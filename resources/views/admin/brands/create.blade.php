<x-admin-layout title="New Brand">
    <form method="POST" action="{{ route('admin.brands.store') }}" enctype="multipart/form-data" class="card p-6">
        @include('admin.brands._form', ['brand' => null])
    </form>
</x-admin-layout>
