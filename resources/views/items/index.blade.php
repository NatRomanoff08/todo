@extends('layouts.app')
@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
        <h1 class="title">🎀 Items (Lost & Found)</h1>
        <a class="btn btn-pink" href="{{ route('items.create') }}">+ Tambah Item</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Lokasi</th>
                <th class="col-actions">Aksi</th>
            </tr>
        </thead>


        <tbody>
            @foreach ($items as $it)
                <tr>
                    <td>
                        <a href="{{ route('items.show', $it) }}" style="font-weight:900;color:#ff2f92">
                            {{ $it->title }}
                        </a>

                        <div class="muted">{{ $it->date ?? '-' }}</div>

                        @if ($it->reporter_name || $it->reporter_contact)
                            <div class="muted" style="margin-top:4px">
                                Dilaporkan oleh:
                                <b>{{ $it->reporter_name ?? '-' }}</b>
                                @if ($it->reporter_contact)
                                    • {{ $it->reporter_contact }}
                                @endif
                            </div>
                        @endif
                    </td>

                    <td style="font-weight:900">{{ $it->category->name }}</td>

                    <td>
                        <span class="pill {{ $it->type == 'lost' ? 'lost' : 'found' }}">
                            {{ strtoupper($it->type) }}
                        </span>
                    </td>

                    <td>
                        @php $st = $it->status ?? 'open'; @endphp
                        <span class="pill {{ $st == 'claimed' ? 'claimed' : ($st == 'returned' ? 'returned' : 'open') }}">
                            {{ strtoupper($st) }}
                        </span>
                    </td>

                    <td>{{ $it->location ?? '-' }}</td>


                    <td class="col-actions">
                        <div class="actions-wrap">
                            <a class="btn btn-soft" href="{{ route('items.edit', $it) }}">Edit</a>
                            <form method="POST" action="{{ route('items.destroy', $it) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-pink" onclick="return confirm('Hapus item ini?')">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
