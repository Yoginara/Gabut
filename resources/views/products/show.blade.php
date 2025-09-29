@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('page_header', 'Detail Produk')

@section('content')
<div class="box box-info">
  <div class="box-body">
    <div class="row">
      <div class="col-md-4">
        @if($product->image)
          <img src="{{ asset('storage/'.$product->image) }}" class="img-responsive img-thumbnail" alt="{{ $product->name }}">
        @else
          <img src="{{ asset('adminlte/dist/img/no-image.png') }}" class="img-responsive img-thumbnail" alt="No Image">
        @endif
      </div>
      <div class="col-md-8">
        <h2>{{ $product->name }}</h2>
        <p><strong>Brand:</strong> {{ $product->brand }}</p>
        <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        <p><strong>Deskripsi:</strong></p>
        <p>{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>
      </div>
    </div>
  </div>
  <div class="box-footer">
    <a href="{{ route('products.index') }}" class="btn btn-default">Kembali</a>
    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
  </div>
</div>
@endsection
