@extends('layouts.app')

@section('title', 'Edit Alat Olahraga')

@section('content')

    <div class="container">
        <div class="header">
            <h1>Sports Equipment Rental</h1>
            <p>Kelola data alat olahraga, kondisi, dan tarif sewa.</p>
        </div>

        <div class="info-card">
            <div class="icon">🎾</div>
            <h2>Edit Alat Olahraga</h2>
        </div>

        <div class="form-card">
            @if ($errors->any())
                <ul role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form action="{{ route('alat-olahraga.update', $alat) }}" method="post">
                @csrf
                @method('PUT')

                <label for="nama_alat">Nama Alat</label>
                <input
                    id="nama_alat"
                    name="nama_alat"
                    type="text"
                    value="{{ old('nama_alat', $alat->nama_alat) }}"
                    required
                >

                <label for="kategori">Kategori Olahraga</label>
                <select id="kategori" name="kategori" required>
                    @foreach (['Tenis', 'Futsal', 'Badminton', 'Renang', 'Basket', 'Lainnya'] as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori', $alat->kategori) === $kategori)>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>

                <label for="kondisi">Kondisi Alat</label>
                <select id="kondisi" name="kondisi" required>
                    @foreach (['Baru', 'Baik', 'Perlu Perbaikan', 'Rusak'] as $kondisi)
                        <option value="{{ $kondisi }}" @selected(old('kondisi', $alat->kondisi) === $kondisi)>
                            {{ $kondisi }}
                        </option>
                    @endforeach
                </select>

                <label for="tarif">Tarif Sewa per Jam</label>
                <div class="price-input">
                    <span>Rp</span>
                    <input
                        id="tarif"
                        name="tarif"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ old('tarif', $alat->tarif) }}"
                        required
                    >
                </div>

                <button type="submit">Simpan Perubahan</button>
            </form>

            <a href="{{ route('alat-olahraga.index') }}" class="back-button">
                Kembali ke Daftar
            </a>
        </div>
    </div>

@endsection