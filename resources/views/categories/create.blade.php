<x-layout title="Tambah Kategori - Eduwork Ecommerce" heading="Tambah Kategori">
    <div class="card">
        <form action="{{ route('product-category.store') }}" method="POST">
            @include('categories._form')
        </form>
    </div>
</x-layout>
