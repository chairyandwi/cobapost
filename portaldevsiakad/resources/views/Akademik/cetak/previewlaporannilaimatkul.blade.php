@extends('layout')

@section('content')
@php
    $infoRow = $info ?? null;
    $namaFakultas = strtoupper((string) data_get($infoRow, 'nama_fakultas', ''));
    $namaProdi = data_get($infoRow, 'nama_program_studi', '');
    $kodeProdi = data_get($infoRow, 'kode_prodi_forlab', '');
    $kodeMatkul = data_get($infoRow, 'kode_matakuliah', '');
    $namaMatkul = data_get($infoRow, 'nama_matakuliah', '');
    $namaKelas = data_get($infoRow, 'nama_kelas', '');
    $sksMatkul = data_get($infoRow, 'sks_matakuliah', data_get($infoRow, 'sks_penawaran', ''));
    $dosen1 = data_get($infoRow, 'dosen1', '');
    $dosen2 = data_get($infoRow, 'dosen2', '');
    $namaDosen = trim($dosen1 . ($dosen2 ? ' / ' . $dosen2 : ''));
@endphp
<div class="container-full">
    <div class="content-header">
        <div class="d-flex align-items-center">
            <div class="mr-auto">
                <h3 class="page-title">{{ $title }}</h3>
                <div class="d-inline-block align-items-center">
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                            <li class="breadcrumb-item" aria-current="page">Laporan</li>
                            <li class="breadcrumb-item active" aria-current="page">Nilai Per Mata Kuliah</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="text-right">
                <a href="{{ $pdf_url }}" class="btn btn-warning"><i class="fa fa-print"></i> Cetak PDF</a>
            </div>
        </div>
    </div>

    <section class="content">
        @if (!empty($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif
        <div class="box">
            <div class="box-header with-border">
                <h6 class="box-subtitle">Preview Laporan Nilai Per Mata Kuliah</h6>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td style="width:160px;">Semester</td>
                                <td style="width:10px;">:</td>
                                <td>{{ $session_nama_tahunakademik ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Program Studi</td>
                                <td>:</td>
                                <td>{{ $kodeProdi }} {{ $namaProdi }}</td>
                            </tr>
                            <tr>
                                <td>Mata Kuliah</td>
                                <td>:</td>
                                <td>{{ $kodeMatkul }} {{ $namaMatkul }}</td>
                            </tr>
                            <tr>
                                <td>Kelas</td>
                                <td>:</td>
                                <td>{{ $namaKelas }}</td>
                            </tr>
                            <tr>
                                <td>Dosen</td>
                                <td>:</td>
                                <td>{{ $namaDosen }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td style="width:160px;">Fakultas</td>
                                <td style="width:10px;">:</td>
                                <td>{{ $namaFakultas }}</td>
                            </tr>
                            <tr>
                                <td>Jenjang</td>
                                <td>:</td>
                                <td>C-S-1</td>
                            </tr>
                            <tr>
                                <td>SKS</td>
                                <td>:</td>
                                <td>{{ $sksMatkul }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-bordered" width="100%">
                        <thead class="bg-primary">
                            <tr>
                                <th style="width:50px;">No</th>
                                <th style="width:140px;">NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th style="width:90px;">Kehadiran</th>
                                <th style="width:80px;">Tugas</th>
                                <th style="width:80px;">UTS</th>
                                <th style="width:80px;">UAS</th>
                                <th style="width:100px;">Nilai Akhir</th>
                                <th style="width:70px;">Huruf</th>
                                <th style="width:70px;">Mutu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $row)
                                <tr>
                                    @php
                                        $kehadiran = data_get($row, 'nilai_kehadiran');
                                    @endphp
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ data_get($row, 'nim') }}</td>
                                    <td>{{ data_get($row, 'nama_mahasiswa') }}</td>
                                    <td class="text-center">{{ $kehadiran === null ? '' : $kehadiran . '%' }}</td>
                                    <td class="text-center">{{ data_get($row, 'nilai_tugas') }}</td>
                                    <td class="text-center">{{ data_get($row, 'nilai_uts') }}</td>
                                    <td class="text-center">{{ data_get($row, 'nilai_uas') }}</td>
                                    <td class="text-center">{{ data_get($row, 'nilai_akhir_angka') }}</td>
                                    <td class="text-center">{{ data_get($row, 'nilai_akhir_huruf') }}</td>
                                    <td class="text-center">{{ data_get($row, 'mutu') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">Data mahasiswa belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="text-right mt-4">
                    <div>Yogyakarta, {{ date('d-m-Y') }}</div>
                    <div>Dosen Pengajar</div>
                    <div style="height:60px;"></div>
                    <div>{{ $dosen1 ?: $dosen2 }}</div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
