<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Mahasiswa | API Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,.05); margin-bottom: 25px; }
        .card-header { background-color: #fff; border-bottom: 1px solid #f0f0f0; font-weight: bold; padding: 15px 20px; border-radius: 10px 10px 0 0 !important; }
        .table thead { background-color: #f8f9fa; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container"><a class="navbar-brand fw-bold" href="{{ url('student') }}">SIM Mahasiswa</a></div>
    </nav>

    <main class="container">
        <!-- FORM INPUT -->
        <div class="card">
            <div class="card-header">{{ Route::current()->uri == 'student/{id}' ? 'Edit Data' : 'Tambah Mahasiswa' }}</div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">@foreach ($errors->all() as $item) <li>{{ $item }}</li> @endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif

                <form action="{{ Route::current()->uri == 'student/{id}' ? url('student/'.$students['id']) : url('student') }}" method="post">
                    @csrf
                    @if (Route::current()->uri == 'student/{id}') @method('PUT') @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row"><label class="col-sm-4 col-form-label fw-semibold">NIM</label><div class="col-sm-8"><input type="text" class="form-control" name="nim" value="{{ $students['nim'] ?? old('nim') }}"></div></div>
                            <div class="mb-3 row"><label class="col-sm-4 col-form-label fw-semibold">Nama</label><div class="col-sm-8"><input type="text" class="form-control" name="nama" value="{{ $students['nama'] ?? old('nama') }}"></div></div>
                            <div class="mb-3 row">
                                <label class="col-sm-4 col-form-label fw-semibold">Prodi</label>
                                <div class="col-sm-8">
                                    <select class="form-select" name="prodi">
                                        <option value="">-- Pilih --</option>
                                        <option value="TRM" {{ (isset($students['prodi']) && $students['prodi'] == 'TRM') ? 'selected' : '' }}>TRM</option>
                                        <option value="TRPL" {{ (isset($students['prodi']) && $students['prodi'] == 'TRPL') ? 'selected' : '' }}>TRPL</option>
                                        <option value="TL" {{ (isset($students['prodi']) && $students['prodi'] == 'TL') ? 'selected' : '' }}>TL</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row"><label class="col-sm-4 col-form-label fw-semibold">Tgl Lahir</label><div class="col-sm-8"><input type="date" name="tanggal_lahir" class="form-control" value="{{ $students['tanggal_lahir'] ?? old('tanggal_lahir') }}"></div></div>
                            <div class="mb-3 row"><label class="col-sm-4 col-form-label fw-semibold">Email</label><div class="col-sm-8"><input type="email" name="email" class="form-control" value="{{ $students['email'] ?? old('email') }}"></div></div>
                            <div class="mb-3 row"><label class="col-sm-4 col-form-label fw-semibold">Alamat</label><div class="col-sm-8"><textarea name="alamat" class="form-control" rows="2">{{ $students['alamat'] ?? old('alamat') }}</textarea></div></div>
                        </div>
                    </div>
                    <div class="text-end">
                        @if (Route::current()->uri == 'student/{id}') <a href="{{ url('student') }}" class="btn btn-secondary">Batal</a> @endif
                        <button type="submit" class="btn btn-primary px-5">{{ Route::current()->uri == 'student/{id}' ? 'Update' : 'Simpan' }}</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL DATA -->
        @if (Route::current()->uri == 'student')
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftar Mahasiswa</span>
                <span class="badge bg-primary rounded-pill">{{ $students['total'] ?? 0 }} Data</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th class="ps-4">No</th><th>NIM</th><th>Nama</th><th>Prodi</th><th class="text-center">Aksi</th></tr>
                        </thead>
                        <tbody>
                            @if(isset($students['data']))
                                <?php $i = $students['from'] ?? 1; ?>
                                @forelse ($students['data'] as $data)
                                <tr>
                                    <td class="ps-4">{{ $i }}</td>
                                    <td class="fw-semibold">{{ $data['nim'] }}</td>
                                    <td>{{ $data['nama'] }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $data['prodi'] }}</span></td>
                                    <td class="text-center pe-4">
                                        <a href="{{ url('student/'.$data['id']) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ url('student/'.$data['id']) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm">Del</button></form>
                                    </td>
                                </tr>
                                <?php $i++; ?>
                                @empty
                                <tr><td colspan="5" class="text-center py-4">Data Kosong</td></tr>
                                @endforelse
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION NAVIGATION -->
                @if (isset($students['links']) && count($students['links']) > 1)
                <nav class="d-flex justify-content-center mt-3 mb-3">
                    <ul class="pagination mb-0">
                        @foreach ($students['links'] as $item)
                        <li class="page-item {{ ($item['active'] ?? false) ? 'active' : '' }} {{ is_null($item['url2'] ?? null) ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $item['url2'] ?? '#' }}">
                                {!! $item['label'] !!}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </nav>
                @endif
            </div>
        </div>
        @endif
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>