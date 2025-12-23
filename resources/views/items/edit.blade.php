@extends('layouts.app')
@section('content')
<h1 class="title">Edit Item</h1>

<form method="POST" action="{{ route('items.update',$item) }}">
  @csrf @method('PUT')

  <div class="grid">
    <div class="field">
      <label>Kategori</label>
      <select name="category_id">
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="field">
      <label>Tipe</label>
      <select name="type">
        <option value="lost" @selected(old('type',$item->type)=='lost')>LOST</option>
        <option value="found" @selected(old('type',$item->type)=='found')>FOUND</option>
      </select>
    </div>
  </div>

  <div class="field" style="margin-top:12px">
    <label>Judul</label>
    <input name="title" value="{{ old('title',$item->title) }}" />
  </div>

  <div class="field" style="margin-top:12px">
    <label>Deskripsi</label>
    <textarea name="description" rows="4">{{ old('description',$item->description) }}</textarea>
  </div>

  <div class="grid" style="margin-top:12px">
    <div class="field">
      <label>Lokasi</label>
      <input name="location" value="{{ old('location',$item->location) }}" />
    </div>
    <div class="field">
      <label>Tanggal</label>
      <input type="date" name="date" value="{{ old('date',$item->date) }}" />
    </div>
  </div>

  <div class="field" style="margin-top:12px">
    <label>Kontak</label>
    <input name="contact" value="{{ old('contact',$item->contact) }}" />
  </div>

  <div style="margin-top:12px;display:flex;gap:10px">
    <button class="btn btn-pink">Update</button>
    <a class="btn btn-soft" href="{{ route('items.index') }}">Batal</a>
  </div>
</form>
@endsection
