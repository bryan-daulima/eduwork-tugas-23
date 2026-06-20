<x-layout title="Tambah Produk - Eduwork Ecommerce" heading="Tambah Produk">
    <div class="card">
        <form action="{{ route('product.store') }}" method="POST">
            @include('products._form')
        </form>
    </div>
</x-layout>
