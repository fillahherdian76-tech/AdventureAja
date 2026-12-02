@extends('layouts.admin', ['title' => 'AdventureAja | Edit Produk', 'heading' => 'Form Produk'])

@section('content')
<section class="form-intro"><p class="eyebrow">MANAJEMEN INVENTARIS</p><h2>Edit Produk</h2><p>Perbarui informasi perlengkapan camping.</p></section>
<section class="form-card"><div class="form-card-heading"><div class="form-heading-icon">&#9635;</div><div><h2>Informasi Produk</h2><p>Ubah detail produk.</p></div></div>
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">@include('products.form')</form>
</section>
@endsection
