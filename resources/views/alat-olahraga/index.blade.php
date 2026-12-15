@extends('layouts.app')

@section('title', 'Data Alat Olahraga')

@section('content')

    <div class="display-container">

        <div class="header">
            <h1>Sports Equipment Rental</h1>
            <p>Daftar data alat olahraga yang tersedia.</p>
        </div>

        <div class="info-card">
            <div class="icon">🎾</div>
            <h2>Data Alat Olahraga</h2>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Alat</th>
                        <th>Kategori Olahraga</th>
                        <th>Kondisi Alat</th>
                        <th>Tarif Sewa per Jam</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($alatList as $alat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $alat->nama_alat }}</td>
                            <td>{{ $alat->kategori }}</td>
                            <td>{{ $alat->kondisi }}</td>
                            <td>Rp {{ number_format($alat->tarif, 0, ',', '.') }}</td>
                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('alat-olahraga.edit', $alat) }}" class="btn-edit">
                                            Edit
                                        </a>
                                        <form action="{{ route('alat-olahraga.destroy', $alat) }}"
                                            method="post"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" style="text-align: center;">
                                Belum ada data alat olahraga.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('alat-olahraga.create') }}" class="back-button">
                    + Tambah Alat
                </a>
            @endif
        </div>

    </div>

@endsection