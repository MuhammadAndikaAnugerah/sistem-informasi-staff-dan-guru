@extends('layouts.app')

@section('title', 'Edit Data KHS')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="mb-4">
            <h1 class="h3 mb-2" style="color: #343a40;">
                <i class="bi bi-pencil-square"></i> Edit Data KHS
            </h1>
            <p class="text-muted">Ubah informasi KHS mahasiswa</p>
        </div>

        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-form-check"></i> Form Edit Data
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('khs.update', $kh) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Nama -->
                            <div class="mb-3">
                                <label for="nama" class="form-label">
                                    <strong>Nama Mahasiswa</strong>
                                </label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    id="nama" name="nama" value="{{ old('nama', $kh->nama) }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- NIM -->
                            <div class="mb-3">
                                <label for="nim" class="form-label">
                                    <strong>NIM (Nomor Induk Mahasiswa)</strong>
                                </label>
                                <input type="text" class="form-control @error('nim') is-invalid @enderror"
                                    id="nim" name="nim" value="{{ old('nim', $kh->nim) }}" required>
                                @error('nim')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mata Kuliah -->
                            <div class="mb-3">
                                <label for="mata_kuliah" class="form-label">
                                    <strong>Mata Kuliah</strong>
                                </label>
                                <input type="text" class="form-control @error('mata_kuliah') is-invalid @enderror"
                                    id="mata_kuliah" name="mata_kuliah" value="{{ old('mata_kuliah', $kh->mata_kuliah) }}" required>
                                @error('mata_kuliah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nilai -->
                            <div class="mb-4">
                                <label for="nilai" class="form-label">
                                    <strong>Nilai (0-100)</strong>
                                </label>
                                <input type="number" class="form-control @error('nilai') is-invalid @enderror"
                                    id="nilai" name="nilai" min="0" max="100" step="0.01"
                                    value="{{ old('nilai', $kh->nilai) }}" required>
                                @error('nilai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('khs.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
