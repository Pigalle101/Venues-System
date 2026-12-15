@extends('layouts.app')

@section('title', 'Edit Lapangan')

@section('content')


    <div class="display-container">

        <div class="header">
            <h1>Sports Field & Area</h1>
            <p>Kelola data lapangan, jenis permukaan, ukuran, dan status.</p>
        </div>

        <div class="form-wrapper">

            <div class="form-page-header">
                <a href="{{ route('lapangan.index') }}" class="link-back">← Kembali ke Daftar</a>
                <h3>Edit Lapangan</h3>
                <p>Ubah data untuk <strong>{{ $lapangan->nama_lapangan }}</strong>.</p>
            </div>

            <div class="form-card">

                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        <strong>Data belum valid:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('lapangan.update', $lapangan) }}" method="post">
                    @csrf
                    @method('PUT')

                    <label for="nama_lapangan">Nama Lapangan</label>
                    <input
                        id="nama_lapangan"
                        name="nama_lapangan"
                        type="text"
                        value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}"
                        required
                    >

                    <div class="form-row">
                        <div>
                            <label for="jenis_olahraga">Jenis Olahraga</label>
                            <select id="jenis_olahraga" name="jenis_olahraga" required>
                                @foreach (\App\Models\Lapangan::JENIS_OLAHRAGA as $item)
                                    <option value="{{ $item }}" @selected(old('jenis_olahraga', $lapangan->jenis_olahraga) === $item)>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="jenis_permukaan">Jenis Permukaan</label>
                            <select id="jenis_permukaan" name="jenis_permukaan" required>
                                @foreach (\App\Models\Lapangan::JENIS_PERMUKAAN as $item)
                                    <option value="{{ $item }}" @selected(old('jenis_permukaan', $lapangan->jenis_permukaan) === $item)>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div>
                            <label for="panjang">Panjang</label>
                            <div class="price-input suffix">
                                <input
                                    id="panjang"
                                    name="panjang"
                                    type="number"
                                    min="1"
                                    step="0.01"
                                    value="{{ old('panjang', (float) $lapangan->panjang) }}"
                                    required
                                >
                                <span>m</span>
                            </div>
                        </div>

                        <div>
                            <label for="lebar">Lebar</label>
                            <div class="price-input suffix">
                                <input
                                    id="lebar"
                                    name="lebar"
                                    type="number"
                                    min="1"
                                    step="0.01"
                                    value="{{ old('lebar', (float) $lapangan->lebar) }}"
                                    required
                                >
                                <span>m</span>
                            </div>
                        </div>
                    </div>

                    <label for="status">Status Fisik</label>
                    <select id="status" name="status" required>
                        @foreach (\App\Models\Lapangan::STATUS as $item)
                            <option value="{{ $item }}" @selected(old('status', $lapangan->status) === $item)>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>

                    <div class="form-actions">
                        <a href="{{ route('lapangan.index') }}" class="btn-batal">Batal</a>
                        <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>

    </div>

@endsection
