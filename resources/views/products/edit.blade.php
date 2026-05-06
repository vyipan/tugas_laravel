@extends('layouts.app')

@section('content')

<h2 style="text-align:center; color:#3b82f6;">ProductMaster</h2>

<div class="card" style="max-width:400px; margin:auto;">

    <h3 style="text-align:center;">Edit Produk</h3>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Produk</label><br>
        <input type="text" name="name" value="{{ $product->name }}" style="width:100%; margin-bottom:15px;"><br>

        <label>Harga</label><br>
        <input type="number" name="price" value="{{ $product->price }}" style="width:100%; margin-bottom:15px;"><br>

        <button type="submit"
            style="width:100%; background:#f59e0b; color:white; border:none; padding:10px; border-radius:5px;">
            Update Produk
        </button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        <a href="{{ route('products.index') }}">Kembali ke daftar</a>
    </p>

</div>

@endsection