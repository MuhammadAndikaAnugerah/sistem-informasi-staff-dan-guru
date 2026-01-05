@extends('layouts.app')

@section('title', 'Tambah Jabatan')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-briefcase-fill"></i> Tambah Jabatan
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('jabatan.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nama_jabatan" class="form-label"><strong>Nama Jabatan</strong></label>
                                <input type="text" class="form-control @error('nama_jabatan') is-invalid @enderror"
                                    id="nama_jabatan" name="nama_jabatan" value="{{ old('nama_jabatan') }}" required>
                                @error('nama_jabatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label"><strong>Keterangan</strong></label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                    id="keterangan" name="keterangan" rows="3" required>{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="level" class="form-label"><strong>Level</strong></label>
                                        <select class="form-select @error('level') is-invalid @enderror"
                                            id="level" name="level" required>
                                            <option value="">-- Pilih Level --</option>
                                            <option value="Kepala" {{ old('level') == 'Kepala' ? 'selected' : '' }}>Kepala</option>
                                            <option value="Wakil" {{ old('level') == 'Wakil' ? 'selected' : '' }}>Wakil</option>
                                            <option value="Staf" {{ old('level') == 'Staf' ? 'selected' : '' }}>Staf</option>
                                        </select>
                                        @error('level')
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
                                            <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle"></i> Simpan
                                </button>
                                <a href="{{ route('jabatan.index') }}" class="btn btn-secondary btn-lg">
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
