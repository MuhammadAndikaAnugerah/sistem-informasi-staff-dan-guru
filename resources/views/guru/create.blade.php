@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-person-plus"></i> Tambah Data Guru
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('guru.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nip" class="form-label"><strong>NIP</strong></label>
                                <input type="text" class="form-control @error('NIP') is-invalid @enderror"
                                    id="nip" name="NIP" value="{{ old('NIP') }}" required>
                                @error('NIP')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label"><strong>Nama Guru</strong></label>
                                <input type="text" class="form-control @error('NAMA') is-invalid @enderror"
                                    id="nama" name="NAMA" value="{{ old('NAMA') }}" required>
                                @error('NAMA')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="id_jabatan" class="form-label"><strong>Jabatan</strong></label>
                                        <select class="form-select @error('ID_JABATAN') is-invalid @enderror"
                                            id="id_jabatan" name="ID_JABATAN">
                                            <option value="">-- Pilih Jabatan --</option>
                                            @foreach ($jabatanOptions as $jabatan)
                                                <option value="{{ $jabatan->ID_JABATAN }}"
                                                    {{ old('ID_JABATAN') == $jabatan->ID_JABATAN ? 'selected' : '' }}>
                                                    {{ $jabatan->NAMA_JABATAN }}</option>
                                            @endforeach
                                        </select>
                                        @error('ID_JABATAN')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="id_unit" class="form-label"><strong>Unit Kerja</strong></label>
                                        <select class="form-select @error('ID_UNIT') is-invalid @enderror"
                                            id="id_unit" name="ID_UNIT">
                                            <option value="">-- Pilih Unit --</option>
                                            @foreach ($unitOptions as $unit)
                                                <option value="{{ $unit->ID_UNIT }}"
                                                    {{ old('ID_UNIT') == $unit->ID_UNIT ? 'selected' : '' }}>
                                                    {{ $unit->NAMA_UNIT }}</option>
                                            @endforeach
                                        </select>
                                        @error('ID_UNIT')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="no_hp" class="form-label"><strong>No HP</strong></label>
                                        <input type="text" class="form-control @error('NO_HP') is-invalid @enderror"
                                            id="no_hp" name="NO_HP" value="{{ old('NO_HP') }}" required>
                                        @error('NO_HP')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label"><strong>Status</strong></label>
                                        <select class="form-select @error('STATUS') is-invalid @enderror"
                                            id="status" name="STATUS" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Aktif" {{ old('STATUS') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="PNS" {{ old('STATUS') == 'PNS' ? 'selected' : '' }}>PNS</option>
                                            <option value="Honor" {{ old('STATUS') == 'Honor' ? 'selected' : '' }}>Honor</option>
                                            <option value="Tidak Aktif" {{ old('STATUS') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                            <option value="Cuti" {{ old('STATUS') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                            <option value="Pensiun" {{ old('STATUS') == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
                                        </select>
                                        @error('STATUS')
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
