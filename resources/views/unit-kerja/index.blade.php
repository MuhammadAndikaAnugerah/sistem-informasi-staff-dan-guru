@extends('layouts.app')

@section('title', 'Data Unit Kerja')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h1 class="h3 mb-2" style="color: #343a40;">
                <i class="bi bi-building"></i> Data Unit Kerja
            </h1>
            <p class="text-muted">Kelola data unit kerja institusi</p>
        </div>

        <div class="row mb-4">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm" style="border-top: 4px solid #28a745;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-muted mb-2">Total Unit Kerja</h6>
                                <h2 class="mb-0" style="color: #28a745;">
                                    <strong>{{ $totalUnit }}</strong>
                                </h2>
                            </div>
                            <div class="p-3 rounded-circle" style="background-color: #e8f5e9;">
                                <i class="bi bi-building" style="font-size: 24px; color: #28a745;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (auth()->user()->role === 'admin')
            <div class="col-lg-3">
                <a href="{{ route('unit-kerja.create') }}" class="btn btn-primary btn-lg w-100 h-100" style="padding: 20px;">
                    <i class="bi bi-plus-circle"></i> Tambah Unit
                </a>
            </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Unit Kerja</h5>
            </div>
            <div class="card-body">
                @if ($totalUnit > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Nama Unit</th>
                                    <th>Lokasi</th>
                                    <th>Keterangan</th>
                                    <th style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($unitList as $index => $unit)
                                    <tr>
                                        <td><strong>{{ $index + 1 }}</strong></td>
                                        <td>{{ $unit->NAMA_UNIT }}</td>
                                        <td>{{ $unit->LOKASI }}</td>
                                        <td>{{ $unit->KETERANGAN ?? '-' }}</td>
                                        <td>
                                            @if (auth()->user()->role === 'admin')
                                                <a href="{{ route('unit-kerja.edit', $unit) }}" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger" onclick="deleteData({{ $unit->ID_UNIT }})">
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
                        {{ $unitList->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                        <p class="text-muted mt-3">Belum ada data Unit Kerja.</p>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('unit-kerja.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Tambah Unit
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
                    <p>Apakah Anda yakin ingin menghapus data Unit Kerja ini?</p>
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
                deleteForm.action = '/unit-kerja/' + id;
                deleteModal.show();
            }
        </script>
    @endpush
@endsection
