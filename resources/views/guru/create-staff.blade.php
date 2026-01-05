@extends('layouts.app')

@section('title', 'Tambah Staff')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-person-plus"></i> Tambah Data Staff
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('staff.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nip" class="form-label"><strong>NIP</strong></label>
                                <input type="text" class="form-control @error('nip') is-invalid @enderror"
                                    id="nip" name="nip" value="{{ old('nip') }}" required>
                                @error('nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label"><strong>Nama Staff</strong></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    id="nama" name="nama" value="{{ old('nama') }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="id_jabatan" class="form-label"><strong>Jabatan</strong></label>
                                        <select class="form-select @error('id_jabatan') is-invalid @enderror"
                                            id="id_jabatan" name="id_jabatan">
                                            <option value="">-- Pilih Jabatan --</option>
                                            @foreach ($jabatanOptions as $jabatan)
                                                <option value="{{ $jabatan->id_jabatan }}"
                                                    {{ old('id_jabatan') == $jabatan->id_jabatan ? 'selected' : '' }}>
                                                    {{ $jabatan->nama_jabatan }}</option>
                                            @endforeach
                                        </select>
                                        @error('id_jabatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="id_unit" class="form-label"><strong>Unit Kerja</strong></label>
                                        <select class="form-select @error('id_unit') is-invalid @enderror"
                                            id="id_unit" name="id_unit">
                                            <option value="">-- Pilih Unit --</option>
                                            @foreach ($unitOptions as $unit)
                                                <option value="{{ $unit->id_unit }}"
                                                    {{ old('id_unit') == $unit->id_unit ? 'selected' : '' }}>
                                                    {{ $unit->nama_unit }}</option>
                                            @endforeach
                                        </select>
                                        @error('id_unit')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="no_hp" class="form-label"><strong>No HP</strong></label>
                                        <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                                            id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
                                        @error('no_hp')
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
                                            <option value="PNS" {{ old('status') == 'PNS' ? 'selected' : '' }}>PNS</option>
                                            <option value="Honor" {{ old('status') == 'Honor' ? 'selected' : '' }}>Honor</option>
                                            <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                            <option value="Cuti" {{ old('status') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                            <option value="Pensiun" {{ old('status') == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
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
                                <a href="{{ route('guru.index') }}" class="btn btn-secondary btn-lg">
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
