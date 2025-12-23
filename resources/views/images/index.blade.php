@extends('layouts.app')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
  <h1 class="title"> Detail Item</h1>
</div>

<p class="muted" style="margin-top:-6px">Pilih item untuk melihat detail.</p>

@foreach($items as $it)
  <div class="card" style="margin-top:12px">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <div>
        <div style="font-weight:900;color:#ff2f92;font-size:18px">{{ $it->title }}</div>
        <div class="muted">{{ strtoupper($it->type) }} • {{ $it->location ?? '-' }}</div>
      </div>
      <a class="btn btn-soft" href="{{ route('items.show',$it) }}">Buka Detail</a>
    </div>

    <form method="POST" action="{{ route('items.images.store',$it) }}" enctype="multipart/form-data" style="margin-top:10px">
      @csrf
      <div class="grid">
        <div class="field">
          <label>Upload Gambar</label>
          <input type="file" name="image" accept="image/*" required>
        </div>
        <div class="field">
          <label>Caption (opsional)</label>
          <input name="caption" placeholder="contoh: tampak depan">
        </div>
      </div>

      <div style="margin-top:10px">
        <button class="btn btn-pink">+ Add Gambar</button>
      </div>
    </form>
  </div>
@endforeach
@endsection
