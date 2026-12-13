<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer & Member</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.navbar')

    <div class="display-container customer-container">

        <div class="header">
            <h1>Customer & Member</h1>
            <p>Kelola data pelanggan dan membership</p>
        </div>

        <div class="table-card">

            <div class="table-header">
                <div>
                    <h3>Daftar Customer</h3>
                    <p>Daftar seluruh customer yang terdaftar</p>
                </div>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('customer.create') }}" class="btn-tambah">
                        + Tambah Customer
                    </a>
                @endif
            </div>

            @if(session('success'))
                <p style="color: #166534;">
                    {{ session('success') }}
                </p>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Customer ID</th>
                        <th>Nama Customer</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th>Membership</th>
                        <th>Status</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customer->customer_id }}</td>
                            <td>{{ $customer->customer_name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->address }}</td>

                            <td>
                                <span class="badge
                                    {{ $customer->membership_level == 'VIP'
                                        ? 'badge-purple'
                                        : ($customer->membership_level == 'Gold'
                                            ? 'badge-yellow'
                                            : 'badge-gray') }}">
                                    {{ $customer->membership_level }}
                                </span>
                            </td>

                            <td>
                                <span class="badge {{ $customer->status == 'Active' ? 'badge-green' : 'badge-red' }}">
                                    {{ $customer->status }}
                                </span>
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('customer.edit', $customer->id) }}"
                                        class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('customer.destroy', $customer->id) }}"
                                            method="POST"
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 9 : 8 }}"
                            style="text-align: center;">
                                Belum ada data customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

</body>
</html>