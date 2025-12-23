@extends('layouts.app')
@section('content')
<h1 class="title">Tambah Category</h1>

<form method="POST" action="{{ route('categories.store') }}">
  @csrf
  <div class="field">
    <label>Nama</label>
    <input name="name" value="{{ old('name') }}" placeholder="Kartu / Elektronik / Buku..." />
    @error('name') <div class="muted">{{ $message }}</div> @enderror
  </div>

  <div style="margin-top:12px;display:flex;gap:10px">
    <button class="btn btn-pink">Simpan</button>
    <a class="btn btn-soft" href="{{ route('categories.index') }}">Batal</a>
  </div>
</form>
@endsection
