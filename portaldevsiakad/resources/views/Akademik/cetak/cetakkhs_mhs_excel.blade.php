@php
    $mhs = $mhs ?? [];
    $rows = $rows ?? [];
    $meta = $meta ?? [];
    $summary = $summary ?? [];
@endphp
<table>
    <tr>
        <td></td>
        <td></td>
        <td style="font-size:20px;font-weight:bold;">UNIVERSITAS PROKLAMASI 45</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td style="font-size:20px;">FAKULTAS {{ strtoupper($mhs['nama_fakultas'] ?? '') }}</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td style="font-size:10px;">
            Jl. Proklamasi No. 1, Babarsari, Yogyakarta 55281. Telp : (0274) 485517, 485535. Fax : (0274) 486008
        </td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td style="text-align:center;font-size:18px;">KARTU HASIL STUDI</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td style="text-align:center;font-size:12px;">{{ $meta['semester_label'] ?? '' }}</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
    </tr>
</table>

<table>
    <tr>
        <td style="width:60px;">Nama</td>
        <td style="width:10px;">:</td>
        <td colspan="2">{{ $mhs['nama_mahasiswa'] ?? '' }}</td>
        <td style="width:10px;"></td>
        <td style="width:110px;">Status Jurusan</td>
        <td style="width:10px;">:</td>
        <td>Terakreditasi</td>
    </tr>
    <tr>
        <td>NIM</td>
        <td>:</td>
        <td colspan="2">{{ $mhs['nim'] ?? '' }}</td>
        <td></td>
        <td>Jenjang Studi</td>
        <td>:</td>
        <td>Strata 1 (S1)</td>
    </tr>
    <tr>
        <td>Jurusan/Prodi</td>
        <td>:</td>
        <td colspan="2">{{ $mhs['nama_program_studi'] ?? '' }}</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
</table>

<table>
    <tr>
        <td colspan="9" style="border-top:1px solid #000;"></td>
    </tr>
    <tr>
        <td style="width:5%;">NO</td>
        <td style="width:12%;">Kode MK</td>
        <td style="width:30%;text-align:center;">Matakuliah</td>
        <td style="width:5%;">SKS</td>
        <td style="width:8%;">Nilai</td>
        <td style="width:8%;">Mutu</td>
        <td style="width:8%;">Bobot</td>
        <td style="width:24%;text-align:center;">Dosen</td>
        <td></td>
    </tr>
    <tr>
        <td colspan="9" style="border-top:1px solid #000;"></td>
    </tr>
    @php $no = 1; @endphp
    @foreach ($rows as $row)
        <tr>
            <td style="text-align:center;">{{ $no++ }}</td>
            <td>{{ $row['kode_matakuliah'] ?? '' }}</td>
            <td>{{ $row['nama_matakuliah'] ?? '' }}</td>
            <td style="text-align:center;">{{ $row['sks'] ?? '' }}</td>
            <td style="text-align:center;">{{ $row['nilai_huruf_akhir'] ?? '' }}</td>
            <td style="text-align:center;">{{ $row['nilai_akhir_angka'] ?? '' }}</td>
            <td style="text-align:center;">{{ $row['total_nilai'] ?? '' }}</td>
            <td>{{ $row['nama_dosen'] ?? '' }}</td>
            <td></td>
        </tr>
    @endforeach
    <tr>
        <td colspan="9" style="border-top:1px solid #000;"></td>
    </tr>
</table>

<table>
    <tr>
        <td style="width:35px;">IP</td>
        <td style="width:7px;">:</td>
        <td style="width:40px;">{{ number_format((float) ($summary['ip'] ?? 0), 2) }}</td>
        <td style="width:120px;text-align:right;padding-right:4px;">Jumlah SKS</td>
        <td style="width:7px;">:</td>
        <td style="width:40px;">{{ $summary['total_sks'] ?? 0 }}</td>
        <td style="width:120px;text-align:right;padding-right:4px;">Jumlah Bobot</td>
        <td style="width:7px;">:</td>
        <td style="width:60px;">{{ number_format((float) ($summary['total_bobot'] ?? 0), 2) }}</td>
        <td style="width:70px;">Hak SKS</td>
        <td style="width:7px;">:</td>
        <td style="width:40px;">{{ $summary['batas_sks'] ?? 0 }}</td>
    </tr>
</table>

<table>
    <tr><td></td></tr>
    <tr><td></td></tr>
    <tr><td></td></tr>
    <tr>
        <td colspan="5"></td>
        <td colspan="3">Yogyakarta, {{ $meta['tanggal'] ?? '' }}</td>
    </tr>
    <tr>
        <td colspan="3">Ketua Program Studi</td>
        <td colspan="2"></td>
        <td colspan="3">Pembimbing Akademik</td>
    </tr>
    <tr><td></td></tr>
    <tr><td></td></tr>
    <tr>
        <td colspan="3">{{ $mhs['namaprodi'] ?? '' }}</td>
        <td colspan="2"></td>
        <td colspan="3">{{ $mhs['dosen_wali'] ?? '' }}</td>
    </tr>
</table>
