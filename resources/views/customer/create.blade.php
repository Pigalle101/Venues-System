<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Customer</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('partials.navbar')

    <div class="display-container">

        <div class="header">
            <h1>Customer & Member</h1>
            <p>Kelola data pelanggan dan membership</p>
        </div>

        <div class="form-wrapper">

            <div class="form-page-header">

                <a href="{{ route('customer.index') }}" class="link-back">
                    ← Kembali ke Daftar Customer
                </a>

                <h3>Tambah Customer</h3>
                <p>Lengkapi informasi customer baru</p>

            </div>

            <div class="form-card">

                @if ($errors->any())
                    <div class="alert-error">
                        <strong>Terjadi kesalahan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.store') }}" method="POST">

                    @csrf

                    <label>Customer ID</label>
                    <input type="text" name="customer_id"
                           value="{{ old('customer_id') }}"
                           placeholder="Contoh: CST001" required>

                    <label>Nama Customer</label>
                    <input type="text" name="customer_name"
                           value="{{ old('customer_name') }}"
                           placeholder="Masukkan nama customer" required>

                    <label>Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email" required>

                    <label>No. Telepon</label>
                    <input type="text" name="phone"
                           value="{{ old('phone') }}"
                           placeholder="Masukkan nomor telepon" required>

                    <label>Alamat</label>
                    <textarea name="address"
                              placeholder="Masukkan alamat customer"
                              required>{{ old('address') }}</textarea>

                    <div class="form-row">

                        <div>
                            <label>Membership Level</label>

                            <select name="membership_level" required>
                                <option value="">Pilih Membership</option>
                                <option value="Basic" @selected(old('membership_level') == 'Basic')>Basic</option>
                                <option value="Gold" @selected(old('membership_level') == 'Gold')>Gold</option>
                                <option value="VIP" @selected(old('membership_level') == 'VIP')>VIP</option>
                            </select>
                        </div>

                        <div>
                            <label>Status</label>

                            <select name="status" required>
                                <option value="Active" @selected(old('status', 'Active') == 'Active')>Active</option>
                                <option value="Inactive" @selected(old('status') == 'Inactive')>Inactive</option>
                            </select>
                        </div>

                    </div>

                    <div class="form-actions">

                        <a href="{{ route('customer.index') }}" class="btn-batal">
                            Batal
                        </a>

                        <button type="submit" class="btn-simpan">
                            Simpan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>
</html>