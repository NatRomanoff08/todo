@extends('layouts.app')
@section('content')
    <h1 class="title">{{ $item->title }}</h1>

    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:10px;align-items:center">
        <span class="pill {{ $item->type == 'lost' ? 'lost' : 'found' }}">{{ strtoupper($item->type) }}</span>
        <span class="pill">{{ $item->category->name }}</span>

        {{-- status pill --}}
        @php
            $statusLabel = strtoupper($item->status ?? 'OPEN');
        @endphp
        <span class="pill">{{ $statusLabel }}</span>
    </div>

    <p><b>Lokasi:</b> {{ $item->location ?? '-' }}</p>
    <p><b>Tanggal:</b> {{ $item->date ?? '-' }}</p>
    <p><b>Kontak Barang:</b> {{ $item->contact ?? '-' }}</p>

    <hr style="border:none;border-top:1px solid rgba(0,0,0,.08);margin:12px 0">

    <p><b>Pelapor:</b> {{ $item->reporter_name ?? '-' }}</p>
    <p><b>Kontak Pelapor:</b> {{ $item->reporter_contact ?? '-' }}</p>

    <hr style="border:none;border-top:1px solid rgba(0,0,0,.08);margin:12px 0">

    <p><b>Deskripsi:</b><br>{{ $item->description ?? '-' }}</p>
    @php
        $found = $item->histories->firstWhere('action', 'found');
    @endphp

    <hr style="border:none;border-top:1px solid rgba(0,0,0,.08);margin:16px 0">

    <h2 style="margin:0 0 10px;font-size:18px">Gambar Barang</h2>

    {{-- form upload gambar --}}
    <form method="POST" action="{{ route('items.images.store', $item) }}" enctype="multipart/form-data">
        @csrf

        <div class="grid">
            <div class="field">
                <input type="file" name="image" accept="image/*" required>
            </div>
            <div class="field">
                <input name="caption" placeholder="Keterangan gambar (opsional)">
            </div>
        </div>

        <div style="margin-top:10px">
            <button class="btn btn-pink">+ Upload Gambar</button>
        </div>
    </form>

    {{-- galeri --}}
    @if ($item->images->count() == 0)
        <p class="muted">Belum ada gambar.</p>
    @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px;margin-top:10px">
            @foreach ($item->images as $img)
                <div style="text-align:center">
                    <img src="{{ asset('storage/' . $img->image_path) }}" style="width:100%;border-radius:12px">
                    <div class="muted">{{ $img->caption }}</div>

                    <form method="POST" action="{{ route('items.images.destroy', [$item, $img]) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-soft" style="margin-top:6px">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

    {{-- form tambah riwayat --}}
    <form method="POST" action="{{ route('items.histories.store', $item) }}">
        @csrf

        <div class="grid">
            <div class="field">
                <label>Aksi</label>
                <select name="action">
                    <option value="reported">REPORTED</option>
                    <option value="found">FOUND</option>
                    <option value="claimed">CLAIMED</option>
                    <option value="returned">RETURNED</option>
                    <option value="note">NOTE</option>
                </select>
            </div>
            <div class="field">
                <label>Catatan</label>
                <input name="note" placeholder="contoh: ditemukan satpam, klaim dengan ciri..." />
            </div>
        </div>

        <div class="grid" style="margin-top:12px">
            <div class="field">
                <label>Nama</label>
                <input name="actor_name" placeholder="opsional" />
            </div>
            <div class="field">
                <label>Kontak</label>
                <input name="actor_contact" placeholder="opsional" />
            </div>
        </div>

    </form>

    {{-- list riwayat --}}
    @if ($item->histories->count() == 0)
        <p class="muted" style="margin-top:10px">Belum ada riwayat.</p>
    @else
        <table style="margin-top:10px">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aksi</th>
                    <th>Nama</th>
                    <th>Catatan</th>
                    <th class="col-actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($item->histories->sortByDesc('created_at') as $h)
                    <tr>
                        <td class="muted">{{ $h->created_at->format('Y-m-d H:i') }}</td>
                        <td style="font-weight:800">{{ strtoupper($h->action) }}</td>
                        <td>{{ $h->actor_name ?? '-' }}</td>
                        <td>{{ $h->note ?? '-' }}</td>
                        <td class="col-actions">
                            <div class="actions-wrap">
                                <form method="POST" action="{{ route('items.histories.destroy', [$item, $h]) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-soft"
                                        onclick="return confirm('Hapus riwayat ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-soft" href="{{ route('items.index') }}">← Balik</a>
        <a class="btn btn-soft" href="{{ route('items.edit', $item) }}">Edit Item</a>
    </div>
@endsection
