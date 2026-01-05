@extends('layouts.app')

@section('title', 'Upload Data KHS')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="mb-4">
            <h1 class="h3 mb-2" style="color: #343a40;">
                <i class="bi bi-cloud-upload"></i> Upload Data KHS
            </h1>
            <p class="text-muted">Unggah file HTML berisi data KHS untuk diimpor ke sistem</p>
        </div>

        <div class="row">
            <!-- Upload Card -->
            <div class="col-lg-8 offset-lg-2">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-file-upload"></i> Pilih File HTML
                        </h5>
                    </div>
                    <div class="card-body p-5">
                        <form action="{{ route('khs.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- File Input -->
                            <div class="mb-4">
                                <label for="html_file" class="form-label">
                                    <strong>Pilih File HTML</strong>
                                </label>
                                <div class="input-group">
                                    <input type="file" class="form-control @error('html_file') is-invalid @enderror"
                                        id="html_file" name="html_file" accept=".html,.htm" required>
                                    <label class="input-group-text" for="html_file">
                                        <i class="bi bi-folder-open"></i>
                                    </label>
                                </div>
                                @error('html_file')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="d-block text-muted mt-2">
                                    <i class="bi bi-info-circle"></i> Format file: HTML atau HTM (maksimal 2MB)
                                </small>
                            </div>

                            <!-- File Requirements -->
                            <div class="alert alert-info" role="alert">
                                <h6 class="alert-heading">
                                    <i class="bi bi-exclamation-triangle"></i> Persyaratan File HTML
                                </h6>
                                <p class="mb-0">File HTML harus memiliki struktur tabel dengan kolom:</p>
                                <ul class="mb-0 mt-2">
                                    <li><strong>Kolom 1:</strong> Nama Mahasiswa</li>
                                    <li><strong>Kolom 2:</strong> NIM (Nomor Induk Mahasiswa)</li>
                                    <li><strong>Kolom 3:</strong> Mata Kuliah</li>
                                    <li><strong>Kolom 4:</strong> Nilai (0-100)</li>
                                </ul>
                            </div>

                            <!-- Sample HTML -->
                            <div class="alert alert-warning" role="alert">
                                <h6 class="alert-heading">
                                    <i class="bi bi-file-code"></i> Contoh Struktur HTML
                                </h6>
                                <pre style="background-color: #f8f9fa; padding: 12px; border-radius: 4px; overflow-x: auto; font-size: 12px;"><code>&lt;table&gt;
  &lt;thead&gt;
    &lt;tr&gt;
      &lt;th&gt;Nama&lt;/th&gt;
      &lt;th&gt;NIM&lt;/th&gt;
      &lt;th&gt;Mata Kuliah&lt;/th&gt;
      &lt;th&gt;Nilai&lt;/th&gt;
    &lt;/tr&gt;
  &lt;/thead&gt;
  &lt;tbody&gt;
    &lt;tr&gt;
      &lt;td&gt;Muhammad Andika&lt;/td&gt;
      &lt;td&gt;c050424009&lt;/td&gt;
      &lt;td&gt;Pemrograman Web&lt;/td&gt;
      &lt;td&gt;85&lt;/td&gt;
    &lt;/tr&gt;
  &lt;/tbody&gt;
&lt;/table&gt;</code></pre>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-upload"></i> Upload & Impor Data
                                </button>
                                <a href="{{ route('khs.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle"></i> Informasi Proses
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Sistem akan otomatis membaca data dari tabel HTML yang diunggah</li>
                            <li>Data yang sudah ada tidak akan diimpor kembali (duplikat)</li>
                            <li>Nilai harus berupa angka antara 0-100</li>
                            <li>NIM dan Nama tidak boleh kosong</li>
                            <li>Setelah impor selesai, data akan muncul di halaman Data KHS</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            // Preview file name when selected
            document.getElementById('html_file').addEventListener('change', function(e) {
                const fileName = this.files[0]?.name;
                if (fileName) {
                    const label = this.nextElementSibling;
                    if (label) {
                        label.textContent = fileName;
                    }
                }
            });
        </script>
    @endpush
@endsection
