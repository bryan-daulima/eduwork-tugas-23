<x-layout title="Kategori - Eduwork Ecommerce" heading="Daftar Kategori">
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="toolbar">
        <h2 style="margin:0;">Kategori</h2>
        <a href="{{ route('product-category.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
    </div>

    @if ($categories->isEmpty())
        <div class="empty">Belum ada kategori. Klik <strong>Tambah Kategori</strong> untuk menambahkan data.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td>
                            <div class="actions" style="margin-top:0;">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-light">Edit</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper" style="margin-top:1rem;">
            {{ $categories->links() }}
        </div>
    @endif
</x-layout>
