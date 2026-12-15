@extends('layouts.app')

@section('title', 'Data Lapangan')

@section('content')

    <div class="display-container">

        <div class="header">
            <h1>Sports Field & Area</h1>
            <p>Daftar data lapangan dan area olahraga yang tersedia.</p>
        </div>

        <div class="table-wrapper">

            <div class="table-header">
                <div>
                    <h3>Daftar Lapangan</h3>
                    <p>Total {{ $lapanganList->count() }} lapangan</p>
                </div>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('lapangan.create') }}" class="btn-tambah">
                        + Tambah Lapangan
                    </a>
                @endif
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lapangan</th>
                            <th>Olahraga</th>
                            <th>Jenis Permukaan</th>
                            <th>Ukuran</th>
                            <th>Status</th>
                            @if(auth()->user()->role === 'admin')
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($lapanganList as $lapangan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $lapangan->nama_lapangan }}</td>
                                <td>{{ $lapangan->jenis_olahraga }}</td>
                                <td>{{ $lapangan->jenis_permukaan }}</td>
                                <td>{{ $lapangan->ukuran() }}</td>
                                <td>
                                    <span class="badge {{ $lapangan->statusBadge() }}">
                                        {{ $lapangan->status }}
                                    </span>
                                </td>
                                @if(auth()->user()->role === 'admin')
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('lapangan.edit', $lapangan) }}" class="btn-edit">
                                                Edit
                                            </a>

                                            <form action="{{ route('lapangan.destroy', $lapangan) }}"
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
                                <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" style="text-align: center;">
                                    Belum ada data lapangan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

@endsection
