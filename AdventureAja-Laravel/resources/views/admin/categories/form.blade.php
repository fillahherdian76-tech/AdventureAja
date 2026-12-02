@extends('layouts.admin', ['title' => 'AdventureAja | Form Kategori', 'heading' => $category->exists ? 'Edit Kategori' : 'Tambah Kategori'])

@section('content')
<section class="form-intro"><p class="eyebrow">MANAJEMEN INVENTARIS</p><h2>{{ $category->exists ? 'Edit' : 'Tambah' }} Kategori</h2><p>Lengkapi informasi kategori.</p></section>
<section class="form-card"><div class="form-card-heading"><div class="form-heading-icon">&#9638;</div><div><h2>Informasi Kategori</h2><p>Nama kategori harus unik.</p></div></div>
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf @if ($category->exists) @method('PUT') @endif
        <div class="form-group"><label for="name">Nama kategori *</label><input id="name" name="name" maxlength="100" value="{{ old('name', $category->name) }}" required>@error('name')<small>{{ $message }}</small>@enderror</div>
        <div class="form-group"><label for="description">Deskripsi</label><textarea id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea>@error('description')<small>{{ $message }}</small>@enderror</div>
        <div class="form-actions"><a href="{{ route('admin.categories.index') }}" class="secondary-button">Batal</a><button type="submit" class="primary-button form-submit">Simpan Kategori</button></div>
    </form>
</section>
@endsection
