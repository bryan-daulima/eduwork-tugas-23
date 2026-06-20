<x-layout title="Eduwork Ecommerce" heading="Eduwork Ecommerce">
    <div class="card">
        <h2>Selamat datang di Website Ecommerce</h2>
        <p>Ini adalah halaman utama proyek Laravel untuk membangun website Ecommerce.</p>
        <div class="actions">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Produk</a>
            <a href="{{ route('cart') }}" class="btn btn-light">Keranjang</a>
        </div>
    </div>

    {{-- Data Kategori Produk --}}
    <div class="toolbar" style="margin-top:32px;">
        <h2 style="margin:0;">Kategori Produk</h2>
        <a href="{{ route('categories.index') }}" class="btn btn-light">Kelola Kategori</a>
    </div>

    @if ($categories->isEmpty())
        <div class="empty">Belum ada kategori.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Produk</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->products_count }} produk</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- Data Produk --}}
    <div class="toolbar" style="margin-top:32px;">
        <h2 style="margin:0;">Produk Terbaru</h2>
        <a href="{{ route('products.index') }}" class="btn btn-light">Lihat Semua</a>
    </div>

    @if ($products->isEmpty())
        <div class="empty">Belum ada produk.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name ?? '-' }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</x-layout>
