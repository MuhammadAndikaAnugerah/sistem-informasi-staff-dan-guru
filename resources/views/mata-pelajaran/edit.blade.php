@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-pencil-square"></i> Edit Mata Pelajaran
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('mata-pelajaran.update', $mataPelajaran) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nama_mapel" class="form-label"><strong>Nama Mata Pelajaran</strong></label>
                                <input type="text" class="form-control @error('nama_mapel') is-invalid @enderror"
                                    id="nama_mapel" name="nama_mapel" value="{{ old('nama_mapel', $mataPelajaran->nama_mapel) }}" required>
                                @error('nama_mapel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jumlah_jam" class="form-label"><strong>Jumlah Jam</strong></label>
                                        <input type="number" class="form-control @error('jumlah_jam') is-invalid @enderror"
                                            id="jumlah_jam" name="jumlah_jam" min="1" max="20" value="{{ old('jumlah_jam', $mataPelajaran->jumlah_jam) }}" required>
                                        @error('jumlah_jam')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label"><strong>Status</strong></label>
                                        <select class="form-select @error('status') is-invalid @enderror"
                                            id="status" name="status" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Aktif" {{ old('status', $mataPelajaran->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="Tidak Aktif" {{ old('status', $mataPelajaran->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('mata-pelajaran.index') }}" class="btn btn-secondary btn-lg">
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
