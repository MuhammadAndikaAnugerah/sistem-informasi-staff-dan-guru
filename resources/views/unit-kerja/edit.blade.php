@extends('layouts.app')

@section('title', 'Edit Unit Kerja')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-pencil-square"></i> Edit Unit Kerja
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('unit-kerja.update', $unitKerja) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nama_unit" class="form-label"><strong>Nama Unit</strong></label>
                                <input type="text" class="form-control @error('nama_unit') is-invalid @enderror"
                                    id="nama_unit" name="nama_unit" value="{{ old('nama_unit', $unitKerja->nama_unit) }}" required>
                                @error('nama_unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="lokasi" class="form-label"><strong>Lokasi</strong></label>
                                <input type="text" class="form-control @error('lokasi') is-invalid @enderror"
                                    id="lokasi" name="lokasi" value="{{ old('lokasi', $unitKerja->lokasi) }}" required>
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label"><strong>Keterangan</strong></label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                    id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $unitKerja->keterangan) }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('unit-kerja.index') }}" class="btn btn-secondary btn-lg">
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
