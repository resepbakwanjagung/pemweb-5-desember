@extends('layout')

@section('title', 'Edit Data')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Data Mahasiswa</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('update', $mahasiswa->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $mahasiswa->nama) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan" class="form-select" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="Teknik Mesin" {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Mesin' ? 'selected' : '' }}>Teknik Mesin</option>
                            <option value="Teknik Metalurgi" {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Metalurgi' ? 'selected' : '' }}>Teknik Metalurgi</option>
                            <option value="Teknik Industri" {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Industri' ? 'selected' : '' }}>Teknik Industri</option>
                            <option value="Teknik Elektro" {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
                            <option value="Teknik Kimia" {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Kimia' ? 'selected' : '' }}>Teknik Kimia</option>
                            <option value="Teknik Sipil" {{ old('jurusan', $mahasiswa->jurusan) == 'Teknik Sipil' ? 'selected' : '' }}>Teknik Sipil</option>
                            <option value="Informatika" {{ old('jurusan', $mahasiswa->jurusan) == 'Informatika' ? 'selected' : '' }}>Informatika</option>
                            <option value="Statistika" {{ old('jurusan', $mahasiswa->jurusan) == 'Statistika' ? 'selected' : '' }}>Statistika</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $mahasiswa->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">Update Data</button>
                        <a href="{{ route('table') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection