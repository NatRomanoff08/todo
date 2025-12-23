@extends('layouts.app')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
  <h1 class="title">📦 Categories</h1>
  <a class="btn btn-pink" href="{{ route('categories.create') }}">+ Tambah</a>
</div>

<table>
  <thead><tr><th>Nama</th><th>Aksi</th></tr></thead>
  <tbody>
    @foreach($categories as $c)
    <tr>
      <td style="font-weight:900;color:#ff2f92">{{ $c->name }}</td>
      <td class="actions">
        <a class="btn btn-soft" href="{{ route('categories.edit',$c) }}">Edit</a>
        <form method="POST" action="{{ route('categories.destroy',$c) }}">
          @csrf @method('DELETE')
          <button class="btn btn-pink" onclick="return confirm('Hapus kategori?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<p class="muted">Tips: isi kategori dulu sebelum nambah item ya.</p>
@endsection
