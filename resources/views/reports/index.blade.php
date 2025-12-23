@extends('layouts.app')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
  <h1 class="title">📝 Reports</h1>
  <a class="btn btn-pink" href="{{ route('reports.create') }}">+ Tambah Report</a>
</div>

<table>
  <thead><tr><th>Item</th><th>Pelapor</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
    @foreach($reports as $r)
    <tr>
      <td style="font-weight:900;color:#ff2f92">{{ $r->item->title }}</td>
      <td style="font-weight:900">{{ $r->reporter_name }} <div class="muted">{{ $r->reporter_contact ?? '' }}</div></td>
      <td style="font-weight:900">{{ strtoupper($r->status) }}</td>
      <td class="actions">
        <a class="btn btn-soft" href="{{ route('reports.edit',$r) }}">Edit</a>
        <form method="POST" action="{{ route('reports.destroy',$r) }}">
          @csrf @method('DELETE')
          <button class="btn btn-pink" onclick="return confirm('Hapus report ini?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
