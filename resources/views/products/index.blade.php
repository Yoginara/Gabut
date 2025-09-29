@extends('layouts.admin')

@section('title', 'Daftar Produk')
@section('page_header', 'Produk')

@section('content')
<div class="box">
  <div class="box-header with-border">
    <h3 class="box-title">Daftar Produk</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary pull-right">Tambah Produk</a>
  </div>
  <div class="box-body">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Brand</th>
          <th>Harga</th>
          <th>Gambar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $p->name }}</td>
          <td>{{ $p->brand }}</td>
          <td>Rp {{ number_format($p->price,0,',','.') }}</td>
          <td>
            @if($p->image)
              <img src="{{ asset('storage/'.$p->image) }}" width="80">
            @else
              <span class="text-muted">Tidak ada</span>
            @endif
          </td>
          <td>
            <a href="{{ route('products.show', $p->id) }}" class="btn btn-info btn-sm">Detail</a>
            <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
