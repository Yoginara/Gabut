@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_header', 'Dashboard')

@section('content')
<div class="row">
  <div class="col-lg-3 col-xs-6">
    <div class="small-box bg-aqua">
      <div class="inner">
        <h3>{{ $totalUsers }}</h3>
        <p>Pelanggan Aktif</p>
      </div>
      <div class="icon">
        <i class="fa fa-users"></i>
      </div>
      <a href="#" class="small-box-footer">Info lebih lanjut <i class="fa fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-xs-6">
    <div class="small-box bg-green">
      <div class="inner">
        <h3>{{ $totalOrders }}</h3>
        <p>Pesanan Baru</p>
      </div>
      <div class="icon">
        <i class="fa fa-shopping-cart"></i>
      </div>
      <a href="#" class="small-box-footer">Info lebih lanjut <i class="fa fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-xs-6">
    <div class="small-box bg-yellow">
      <div class="inner">
        <h3>{{ $totalProducts }}</h3>
        <p>Produk</p>
      </div>
      <div class="icon">
        <i class="fa fa-cubes"></i>
      </div>
      <a href="{{ route('products.index') }}" class="small-box-footer">Lihat Produk <i class="fa fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>
@endsection
