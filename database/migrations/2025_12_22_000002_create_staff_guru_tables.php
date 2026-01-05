<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel Jabatan
        if (!Schema::hasTable('jabatan')) {
            Schema::create('jabatan', function (Blueprint $table) {
                $table->integer('id_jabatan')->primary();
                $table->string('nama_jabatan', 35);
                $table->string('keterangan', 80);
                $table->string('status', 25);
                $table->string('level', 25);
            });
        }

        // Tabel Unit Kerja
        if (!Schema::hasTable('unit_kerja')) {
            Schema::create('unit_kerja', function (Blueprint $table) {
                $table->integer('id_unit')->primary();
                $table->string('nama_unit', 50)->nullable();
                $table->string('lokasi', 50)->nullable();
                $table->string('keterangan', 80)->nullable();
            });
        }

        // Tabel Guru/Staff
        if (!Schema::hasTable('guru')) {
            Schema::create('guru', function (Blueprint $table) {
                $table->integer('id_guru')->primary();
                $table->integer('id_jabatan')->nullable();
                $table->integer('id_unit')->nullable();
                $table->string('nip', 30);
                $table->string('nama', 65);
                $table->string('status', 25);
                $table->string('no_hp', 20);

                $table->foreign('id_jabatan')->references('id_jabatan')->on('jabatan')->onDelete('restrict')->onUpdate('restrict');
                $table->foreign('id_unit')->references('id_unit')->on('unit_kerja')->onDelete('restrict')->onUpdate('restrict');
            });
        }

        // Tabel Mata Pelajaran
        if (!Schema::hasTable('mata_pelajaran')) {
            Schema::create('mata_pelajaran', function (Blueprint $table) {
                $table->integer('id_mapel')->primary();
                $table->string('nama_mapel', 50)->nullable();
                $table->integer('jumlah_jam')->nullable();
                $table->string('status', 25)->nullable();
            });
        }

        // Tabel Mengajar
        if (!Schema::hasTable('mengajar')) {
            Schema::create('mengajar', function (Blueprint $table) {
                $table->integer('id_mengajar')->primary();
                $table->integer('id_mapel')->nullable();
                $table->string('semester', 15)->nullable();
                $table->string('tahun_ajaran', 15)->nullable();

                $table->foreign('id_mapel')->references('id_mapel')->on('mata_pelajaran')->onDelete('restrict')->onUpdate('restrict');
            });
        }

        // Tabel Melaksanakan (Junction table Guru & Mengajar)
        if (!Schema::hasTable('melaksanakan')) {
            Schema::create('melaksanakan', function (Blueprint $table) {
                $table->integer('id_mengajar');
                $table->integer('id_guru');

                $table->primary(['id_mengajar', 'id_guru']);
                $table->foreign('id_mengajar')->references('id_mengajar')->on('mengajar')->onDelete('restrict')->onUpdate('restrict');
                $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('restrict')->onUpdate('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('melaksanakan');
        Schema::dropIfExists('mengajar');
        Schema::dropIfExists('mata_pelajaran');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('unit_kerja');
        Schema::dropIfExists('jabatan');
    }
};
