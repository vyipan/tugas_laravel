@extends('layouts.app')

@section('content')

<h2 class="title">ProductMaster</h2>

@if(session('success'))
    <div class="alert" id="success-alert">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <h3>Tambah Produk</h3>

    <form action="{{ route('products.store') }}" method="POST" style="display:flex; gap:10px; flex-wrap:wrap;">
        @csrf
        <input type="text" name="name" placeholder="Nama produk..." style="flex:1;">
        <input type="number" name="price" placeholder="Harga" style="width:150px;">
        <button class="btn btn-primary">Tambah</button>
    </form>
</div>

<div class="card">
    <h3>Daftar Produk</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->name }}</td>
                <td>Rp {{ number_format($product->price) }}</td>

                <td>
                    <div class="action-group">

                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:10px;">
        {{ $products->links() }}
    </div>

</div>

@endsection