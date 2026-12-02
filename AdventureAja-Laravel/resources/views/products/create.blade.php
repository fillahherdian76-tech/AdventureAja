@extends('layouts.admin', ['title' => 'AdventureAja | Tambah Produk', 'heading' => 'Form Produk'])

@section('content')
<section class="form-intro"><p class="eyebrow">MANAJEMEN INVENTARIS</p><h2>Tambah Produk</h2><p>Lengkapi informasi perlengkapan camping.</p></section>
<section class="form-card"><div class="form-card-heading"><div class="form-heading-icon">&#9635;</div><div><h2>Informasi Produk</h2><p>Isi detail produk.</p></div></div>
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">@include('products.form')</form>
</section>
@endsection
