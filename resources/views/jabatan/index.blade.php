@extends('layouts.app')

@section('title', 'Data Jabatan')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h1 class="h3 mb-2" style="color: #343a40;">
                <i class="bi bi-briefcase"></i> Data Jabatan
            </h1>
            <p class="text-muted">Kelola data jabatan untuk guru dan staff</p>
        </div>

        <div class="row mb-4">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm" style="border-top: 4px solid #17a2b8;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Total Jabatan</h6>
                                <h2 class="mb-0" style="color: #17a2b8;">
                                    <strong>{{ $totalJabatan }}</strong>
                                </h2>
                            </div>
                            <div class="p-3 rounded-circle" style="background-color: #e0f7fa;">
                                <i class="bi bi-briefcase" style="font-size: 24px; color: #17a2b8;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (auth()->user()->role === 'admin')
            <div class="col-lg-3">
                <a href="{{ route('jabatan.create') }}" class="btn btn-primary btn-lg w-100 h-100" style="padding: 20px;">
                    <i class="bi bi-plus-circle"></i> Tambah Jabatan
                </a>
            </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Jabatan</h5>
            </div>
            <div class="card-body">
                @if ($totalJabatan > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Nama Jabatan</th>
                                    <th>Level</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jabatanList as $index => $jabatan)
                                    <tr>
                                        <td><strong>{{ $index + 1 }}</strong></td>
                                        <td>{{ $jabatan->NAMA_JABATAN }}</td>
                                        <td><span class="badge bg-secondary">{{ $jabatan->LEVEL }}</span></td>
                                        <td>{{ $jabatan->KETERANGAN }}</td>
                                        <td>
                                            @if ($jabatan->STATUS === 'Aktif')
                                                <span class="badge bg-success">{{ $jabatan->STATUS }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ $jabatan->STATUS }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (auth()->user()->role === 'admin')
                                                <a href="{{ route('jabatan.edit', $jabatan) }}" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger" onclick="deleteData({{ $jabatan->ID_JABATAN }})">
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

                    <div class="mt-3">
                        {{ $jabatanList->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada data Jabatan.</p>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('jabatan.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Tambah Jabatan
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data Jabatan ini?</p>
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
                deleteForm.action = '/jabatan/' + id;
                deleteModal.show();
            }
        </script>
    @endpush
@endsection
