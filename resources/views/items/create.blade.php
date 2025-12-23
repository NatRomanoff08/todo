@extends('layouts.app')
@section('content')
    <h1 class="title">Tambah Item</h1>
    @if ($errors->any())
        <div class="flash">
            <b>Error:</b>
            <ul style="margin:8px 0 0 18px">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('items.store') }}">
        @csrf

        {{-- KATEGORI + TIPE --}}
        <div class="grid">
            <div class="field">
                <label>Kategori</label>
                <select name="category_id">
                    <option value="">-- pilih --</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Tipe</label>
                <select name="type">
                    <option value="lost" @selected(old('type') == 'lost')>LOST</option>
                    <option value="found" @selected(old('type') == 'found')>FOUND</option>
                </select>
            </div>
        </div>

        {{-- STATUS --}}
        <div class="field" style="margin-top:12px">
            <label>Status</label>
            <select name="status">
                <option value="open">OPEN</option>
                <option value="claimed">CLAIMED</option>
                <option value="returned">RETURNED</option>
            </select>

        </div>

        {{-- JUDUL --}}
        <div class="field" style="margin-top:12px">
            <label>Judul</label>
            <input name="title" value="{{ old('title') }}" placeholder="Contoh: Dompet coklat..." />
        </div>

        {{-- DESKRIPSI --}}
        <div class="field" style="margin-top:12px">
            <label>Deskripsi</label>
            <textarea name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        {{-- LOKASI + TANGGAL --}}
        <div class="grid" style="margin-top:12px">
            <div class="field">
                <label>Lokasi</label>
                <input name="location" value="{{ old('location') }}" />
            </div>
            <div class="field">
                <label>Tanggal</label>
                <input type="date" name="date" value="{{ old('date') }}" />
            </div>
        </div>

        {{-- KONTAK BARANG --}}
        <div class="field" style="margin-top:12px">
            <label>Kontak Barang</label>
            <input name="contact" value="{{ old('contact') }}" placeholder="WA / IG / Email" />
        </div>

        {{-- PELAPOR (REPORT DIGABUNG) --}}
        <div class="grid" style="margin-top:12px">
            <div class="field">
                <label>Nama Pelapor</label>
                <input name="reporter_name" value="{{ old('reporter_name') }}" placeholder="Opsional" />
            </div>
            <div class="field">
                <label>Kontak Pelapor</label>
                <input name="reporter_contact" value="{{ old('reporter_contact') }}" placeholder="WA / IG / Email" />
            </div>
        </div>

        {{-- BUTTON --}}
        <div style="margin-top:16px;display:flex;gap:10px">
            <button class="btn btn-pink">Simpan</button>
            <a class="btn btn-soft" href="{{ route('items.index') }}">Batal</a>
        </div>
    </form>
@endsection
