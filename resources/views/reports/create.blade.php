@extends('layouts.app')
@section('content')
<h1 class="title">Tambah Report</h1>

<form method="POST" action="{{ route('reports.store') }}">
  @csrf

  <div class="field">
    <label>Item</label>
    <select name="item_id">
      <option value="">-- pilih item --</option>
      @foreach($items as $it)
        <option value="{{ $it->id }}" @selected(old('item_id')==$it->id)>{{ $it->title }}</option>
      @endforeach
    </select>
    @error('item_id') <div class="muted">{{ $message }}</div> @enderror
  </div>

  <div class="grid" style="margin-top:12px">
    <div class="field">
      <label>Nama Pelapor</label>
      <input name="reporter_name" value="{{ old('reporter_name') }}" />
      @error('reporter_name') <div class="muted">{{ $message }}</div> @enderror
    </div>
    <div class="field">
      <label>Kontak Pelapor</label>
      <input name="reporter_contact" value="{{ old('reporter_contact') }}" placeholder="WA/IG/email" />
    </div>
  </div>

  <div class="grid" style="margin-top:12px">
    <div class="field">
      <label>Status</label>
      <select name="status">
        <option value="pending" @selected(old('status')=='pending')>PENDING</option>
        <option value="verified" @selected(old('status')=='verified')>VERIFIED</option>
        <option value="rejected" @selected(old('status')=='rejected')>REJECTED</option>
      </select>
    </div>
    <div class="field">
      <label>Pesan</label>
      <input name="message" value="{{ old('message') }}" placeholder="contoh: saya nemu di lab..." />
    </div>
  </div>

  <div style="margin-top:12px;display:flex;gap:10px">
    <button class="btn btn-pink">Simpan</button>
    <a class="btn btn-soft" href="{{ route('reports.index') }}">Batal</a>
  </div>
</form>
@endsection
