@extends('layouts.app')
@section('content')
<h1 class="title">Edit Report</h1>

<form method="POST" action="{{ route('reports.update',$report) }}">
  @csrf @method('PUT')

  <div class="field">
    <label>Item</label>
    <select name="item_id">
      @foreach($items as $it)
        <option value="{{ $it->id }}" @selected(old('item_id',$report->item_id)==$it->id)>{{ $it->title }}</option>
      @endforeach
    </select>
  </div>

  <div class="grid" style="margin-top:12px">
    <div class="field">
      <label>Nama Pelapor</label>
      <input name="reporter_name" value="{{ old('reporter_name',$report->reporter_name) }}" />
    </div>
    <div class="field">
      <label>Kontak Pelapor</label>
      <input name="reporter_contact" value="{{ old('reporter_contact',$report->reporter_contact) }}" />
    </div>
  </div>

  <div class="grid" style="margin-top:12px">
    <div class="field">
      <label>Status</label>
      <select name="status">
        <option value="pending" @selected(old('status',$report->status)=='pending')>PENDING</option>
        <option value="verified" @selected(old('status',$report->status)=='verified')>VERIFIED</option>
        <option value="rejected" @selected(old('status',$report->status)=='rejected')>REJECTED</option>
      </select>
    </div>
    <div class="field">
      <label>Pesan</label>
      <input name="message" value="{{ old('message',$report->message) }}" />
    </div>
  </div>

  <div style="margin-top:12px;display:flex;gap:10px">
    <button class="btn btn-pink">Update</button>
    <a class="btn btn-soft" href="{{ route('reports.index') }}">Batal</a>
  </div>
</form>
@endsection
