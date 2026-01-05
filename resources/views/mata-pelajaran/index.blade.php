@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h1 class="h3 mb-2" style="color: #343a40;">
                <i class="bi bi-book-half"></i> Data Mata Pelajaran
            </h1>
            <p class="text-muted">Kelola data mata pelajaran yang diajarkan</p>
        </div>

        <div class="row mb-4">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm" style="border-top: 4px solid #ffc107;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Total Mata Pelajaran</h6>
                                <h2 class="mb-0" style="color: #ffc107;">
                                    <strong>{{ $totalMapel }}</strong>
                                </h2>
                            </div>
                            <div class="p-3 rounded-circle" style="background-color: #fff8e1;">
                                <i class="bi bi-book-half" style="font-size: 24px; color: #ffc107;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (auth()->user()->role === 'admin')
            <div class="col-lg-3">
                <a href="{{ route('mata-pelajaran.create') }}" class="btn btn-primary btn-lg w-100 h-100" style="padding: 20px;">
                    <i class="bi bi-plus-circle"></i> Tambah Mapel
                </a>
            </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Mata Pelajaran</h5>
            </div>
            <div class="card-body">
                @if ($totalMapel > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Nama Mata Pelajaran</th>
                                    <th>Jumlah Jam</th>
                                    <th>Status</th>
                                    <th style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mapelList as $index => $mapel)
                                    <tr>
                                        <td><strong>{{ $index + 1 }}</strong></td>
                                        <td>{{ $mapel->NAMA_MAPEL }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $mapel->JUMLAH_JAM }} jam</span>
                                        </td>
                                        <td>
                                            @if ($mapel->STATUS === 'Aktif')
                                                <span class="badge bg-success">{{ $mapel->STATUS }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ $mapel->STATUS }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (auth()->user()->role === 'admin')
                                                <a href="{{ route('mata-pelajaran.edit', $mapel) }}" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger" onclick="deleteData({{ $mapel->ID_MAPEL }})">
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
                        {{ $mapelList->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada data Mata Pelajaran.</p>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('mata-pelajaran.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Tambah Mata Pelajaran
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
                    <p>Apakah Anda yakin ingin menghapus data Mata Pelajaran ini?</p>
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
                deleteForm.action = '/mata-pelajaran/' + id;
                deleteModal.show();
            }
        </script>
    @endpush
@endsection
