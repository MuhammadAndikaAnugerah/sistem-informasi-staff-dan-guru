@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="mb-4">
            <h1 class="h3 mb-2" style="color: #343a40;">
                <i class="bi bi-people-fill"></i> Data Guru & Staff
            </h1>
            <p class="text-muted">Kelola informasi guru dan staff institusi</p>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm" style="border-top: 4px solid #17a2b8;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Total Guru</h6>
                                <h2 class="mb-0" style="color: #17a2b8;">
                                    <strong>{{ $totalGuru }}</strong>
                                </h2>
                            </div>
                            <div class="p-3 rounded-circle" style="background-color: #e0f7fa;">
                                <i class="bi bi-people" style="font-size: 24px; color: #17a2b8;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm" style="border-top: 4px solid #28a745;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Guru Aktif</h6>
                                <h2 class="mb-0" style="color: #28a745;">
                                    <strong>{{ $guruAktif }}</strong>
                                </h2>
                            </div>
                            <div class="p-3 rounded-circle" style="background-color: #e8f5e9;">
                                <i class="bi bi-check-circle" style="font-size: 24px; color: #28a745;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (auth()->user()->role === 'admin')
            <div class="col-lg-6 col-md-6 mb-3">
                <div class="card border-0 shadow-sm" style="border-top: 4px solid #0d6efd;">
                    <div class="card-body">
                        <a href="{{ route('guru.create') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-plus-circle"></i> Tambah Guru
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Data Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0">
                    <i class="bi bi-table"></i> Daftar Guru & Staff
                </h5>
            </div>
            <div class="card-body">
                @if ($totalGuru > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>NIP</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Unit Kerja</th>
                                    <th>No HP</th>
                                    <th>Status</th>
                                    <th style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($guruList as $index => $guru)
                                    <tr>
                                        <td><strong>{{ $index + 1 }}</strong></td>
                                        <td>{{ $guru->NIP }}</td>
                                        <td>{{ $guru->NAMA }}</td>
                                        <td>
                                            @if ($guru->jabatan)
                                                <span class="badge bg-info">{{ $guru->jabatan->NAMA_JABATAN }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($guru->unitKerja)
                                                {{ $guru->unitKerja->NAMA_UNIT }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $guru->NO_HP }}</td>
                                        <td>
                                            @if ($guru->STATUS === 'Aktif')
                                                <span class="badge bg-success">{{ $guru->STATUS }}</span>
                                            @elseif ($guru->STATUS === 'Cuti')
                                                <span class="badge bg-warning">{{ $guru->STATUS }}</span>
                                            @elseif ($guru->STATUS === 'Pensiun')
                                                <span class="badge bg-danger">{{ $guru->STATUS }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $guru->STATUS }}</span>
                                            @endif
                                        </td>
                                        <td>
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

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $guruList->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada data Guru. Silakan tambahkan data baru.</p>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('guru.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Tambah Guru
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data Guru ini?</p>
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
