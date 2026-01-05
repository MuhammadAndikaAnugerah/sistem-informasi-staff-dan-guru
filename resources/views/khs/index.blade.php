@extends('layouts.app')

@section('title', 'Dashboard - Sistem Informasi Staff dan Guru')

@section('content')
    <div class="container-fluid" style="padding: 30px 40px;">
        <!-- Page Header -->
        <div class="mb-5">
            <h1 class="h2 mb-2" style="color: #343a40; font-weight: 600;">
                <i class="bi bi-house-door-fill"></i> Dashboard
            </h1>
            <p class="text-muted" style="font-size: 15px;">Ringkasan Data Guru dan Staff Institusi Poliban</p>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <!-- Total Data -->
            <div class="col-lg-6 col-xxl-3">
                <div class="card border-0 shadow-sm" style="border-top: 5px solid #17a2b8; border-radius: 8px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-3" style="font-size: 13px; font-weight: 500; letter-spacing: 0.5px;">TOTAL GURU & STAFF</h6>
                                <h2 class="mb-0" style="color: #17a2b8; font-size: 36px; font-weight: 700;">
                                    {{ \App\Models\Guru::count() }}
                                </h2>
                            </div>
                            <div class="p-3 rounded-circle" style="background-color: #e0f7fa; flex-shrink: 0;">
                                <i class="bi bi-people-fill" style="font-size: 28px; color: #17a2b8;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Jabatan -->
            <div class="col-lg-6 col-xxl-3">
                <div class="card border-0 shadow-sm" style="border-top: 5px solid #28a745; border-radius: 8px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-3" style="font-size: 13px; font-weight: 500; letter-spacing: 0.5px;">TOTAL JABATAN</h6>
                                <h2 class="mb-0" style="color: #28a745; font-size: 36px; font-weight: 700;">
                                    {{ \App\Models\Jabatan::count() }}
                                </h2>
                            </div>
                            <div class="p-3 rounded-circle" style="background-color: #e8f5e9; flex-shrink: 0;">
                                <i class="bi bi-briefcase-fill" style="font-size: 28px; color: #28a745;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Unit Kerja -->
            <div class="col-lg-6 col-xxl-3">
                <div class="card border-0 shadow-sm" style="border-top: 5px solid #ffc107; border-radius: 8px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-3" style="font-size: 13px; font-weight: 500; letter-spacing: 0.5px;">TOTAL UNIT KERJA</h6>
                                <h2 class="mb-0" style="color: #ffc107; font-size: 36px; font-weight: 700;">
                                    {{ \App\Models\UnitKerja::count() }}
                                </h2>
                            </div>
                            <div class="p-3 rounded-circle" style="background-color: #fff8e1; flex-shrink: 0;">
                                <i class="bi bi-building" style="font-size: 28px; color: #ffc107;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-6 col-xxl-3">
                <div class="card border-0 shadow-sm" style="border-top: 5px solid #0d6efd; border-radius: 8px;">
                    <div class="card-body p-4">
                        <h6 class="text-muted mb-4" style="font-size: 13px; font-weight: 500; letter-spacing: 0.5px;">AKSI CEPAT</h6>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('guru.create') }}" class="btn btn-primary w-100" style="border-radius: 6px; font-weight: 500;">
                                <i class="bi bi-plus-circle"></i> Tambah Guru/Staff
                            </a>
                        @endif
                        <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary w-100 mt-2" style="border-radius: 6px; font-weight: 500;">
                            <i class="bi bi-arrow-right"></i> Lihat Semua
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Data Section -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                    <div class="card-header bg-white border-bottom" style="padding: 20px 30px; border-radius: 8px 8px 0 0;">
                        <h5 class="mb-0" style="font-weight: 600;">
                            <i class="bi bi-table"></i> Data Guru & Staff Terbaru
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @php
                            $gurus = \App\Models\Guru::orderByDesc('ID_GURU')->limit(5)->get();
                        @endphp
                        @if ($gurus->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" style="font-size: 14px;">
                                    <thead class="table-light" style="background-color: #f8f9fa;">
                                        <tr>
                                            <th style="width: 50px; padding: 15px 20px;">No</th>
                                            <th style="padding: 15px 20px;">NIP</th>
                                            <th style="padding: 15px 20px;">Nama</th>
                                            <th style="padding: 15px 20px;">Jabatan</th>
                                            <th style="padding: 15px 20px;">Status</th>
                                            <th style="width: 120px; padding: 15px 20px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($gurus as $index => $guru)
                                            <tr style="border-bottom: 1px solid #e9ecef;">
                                                <td style="padding: 15px 20px;"><strong>{{ $index + 1 }}</strong></td>
                                                <td style="padding: 15px 20px;">{{ $guru->NIP }}</td>
                                                <td style="padding: 15px 20px;"><strong>{{ $guru->NAMA }}</strong></td>
                                                <td style="padding: 15px 20px;">
                                                    @if ($guru->jabatan)
                                                        {{ $guru->jabatan->NAMA_JABATAN }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 15px 20px;">
                                                    @if ($guru->STATUS == 'Aktif')
                                                        <span class="badge bg-success">{{ $guru->STATUS }}</span>
                                                    @elseif ($guru->STATUS == 'PNS')
                                                        <span class="badge bg-info">{{ $guru->STATUS }}</span>
                                                    @elseif ($guru->STATUS == 'Honor')
                                                        <span class="badge bg-warning">{{ $guru->STATUS }}</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $guru->STATUS }}</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 15px 20px;">
                                                    @if (auth()->user()->role === 'admin')
                                                        <a href="{{ route('guru.edit', $guru) }}" class="btn btn-sm btn-warning" title="Ubah">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <button class="btn btn-sm btn-danger" onclick="deleteData({{ $guru->ID_GURU }})" title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                                <p class="text-muted mt-3">Belum ada data Guru & Staff. Silakan tambahkan data terlebih dahulu.</p>
                                <a href="{{ route('guru.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Tambah Guru/Staff
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            function deleteData(id) {
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                const deleteForm = document.getElementById('deleteForm');
                deleteForm.action = '/guru/' + id;
                deleteModal.show();
            }
        </script>
    @endpush
@endsection
