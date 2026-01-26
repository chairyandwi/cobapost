@extends('layout')

@section('content')


    <style>
        .btn-download {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            border-radius: 10px;
            padding: 8px 14px;
            margin: 4px 0;
            text-decoration: none !important;
            transition: 0.2s ease-in-out;
        }

        .btn-download i {
            font-size: 16px;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .btn-bni {
            background: #f87171;
            color: #fff !important;
        }

        .btn-cara {
            background: #3b82f6;
            color: #fff !important;
        }

        .btn-mandiri {
            background: #3b82f6;
            color: #fff !important;
        }

        .card-modern {
            border-radius: 16px;
            color: #fff;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: 0.3s ease-in-out;
        }

        .card-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12);
        }

        .card-modern .info-box-text {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 6px;
            display: block;
        }

        .card-modern .info-value {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        /* Variasi gradient */
        .card-gradient-red {
            background: linear-gradient(135deg, #f87171, #ef4444);
        }

        .card-gradient-blue {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        .card-gradient-green {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        /* Ikon dekoratif */
        .card-modern i.bg-icon {
            position: absolute;
            right: 15px;
            bottom: -10px;
            font-size: 64px;
            opacity: 0.15;
        }

        /* —— Compact table —— */
        .table-compact thead th,
        .table-compact tbody td,
        .table-compact tfoot td {
            padding: 6px 10px !important;
            vertical-align: middle !important;
            font-size: 12.5px;
            line-height: 1.25;
        }

        .table-compact thead th {
            text-transform: uppercase;
            letter-spacing: .3px;
            font-weight: 700;
        }

        .table-compact input[type="checkbox"].check-va,
        .table-compact input[type="checkbox"]#checkAllVa {
            position: static !important;
            left: auto !important;
            opacity: 1 !important;
            width: 16px;
            height: 16px;
            margin: 0 auto;
            display: inline-block;
        }

        /* —— Sticky header agar nyaman saat scroll —— */
        .table-sticky thead th {
            position: sticky;
            top: 0;
            z-index: 3;
            /* background: #0c5bd9; */
            /* fallback utk .bg-info */
            color: #fff;
        }

        /* —— Tampilan angka & teks —— */
        .text-num {
            text-align: right !important;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .text-trunc {
            max-width: 420px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* —— Badge soft (lebih kekinian) —— */
        .badge-soft {
            border-radius: 999px;
            padding: 4px 10px;
            font-weight: 600;
            font-size: 11.5px;
        }

        .badge-soft-danger {
            color: #b42318;
            background: #fee4e2;
        }

        .badge-soft-info {
            color: #1849a9;
            background: #dbeafe;
        }

        /* —— Info-box modern —— */
        .info-box {
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.06);
        }

        .info-box .box-body {
            padding: 16px 18px;
        }

        .info-box .info-box-text {
            font-size: 12.5px;
            opacity: .85;
        }

        .info-value {
            font-size: 20px !important;
            font-weight: 800;
            letter-spacing: .3px;
        }

        /* —— Tombol VA lebih kecil tapi tegas —— */
        .btn-va {
            padding: 6px 10px;
            font-weight: 700;
            border-radius: 10px;
        }

        /* —— Box header modern —— */
        .box .box-header.with-border {
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            padding: 14px 16px;
        }

        .box .box-title {
            font-weight: 800;
            letter-spacing: .2px;
        }
    </style>
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">{{ $title }}</h3>
                    <div class="d-inline-block align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                            <li class="breadcrumb-item">{{ $parent_breadcrumb }}</li>
                            <li class="breadcrumb-item active" aria-current="page">Tagihan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="row col-xl-12">
                <div class="col-xl-4">
                    <div class="card-modern card-gradient-blue">
                        <span class="info-box-text">Jumlah Tagihan Anda Sekarang</span>
                        <div class="info-value tghnmhs">Rp. 0</div>
                        <i class="fa fa-money-bill-wave bg-icon"></i>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card-modern card-gradient-green">
                        <span class="info-box-text">Download Panduan Pembayaran</span>
                        <div class="row mt-3 col-md-12">
                            <a href="{{ url('file/carabayar.pdf') }}" target="_blank" class="btn-download btn-cara">
                                <i class="fa fa-download"></i> Tata Cara Pembayaran
                            </a> &nbsp; &nbsp;
                            <a href="{{ url('file/BNI-Pembayaran.pdf') }}" target="_blank" class="btn-download btn-bni">
                                <i class="fa fa-download"></i> Panduan VA BNI
                            </a>
                        </div>
                        <i class="fa fa-book bg-icon"></i>
                    </div>
                </div>
            </div>

            {{-- Tabel Tagihan Belum Lunas --}}
            <div class="col-12">
                <div class="box box-solid box-inverse box-danger">
                    <div class="box-header with-border d-flex justify-content-between align-items-center">
                        <h4 class="box-title">Tagihan <strong>Belum Lunas</strong></h4>
                        <button class="btn btn-primary btn-sm" id="btnBuatVaTerpilih">
                            <i class="fa fa-university mr-1"></i> Buat VA Terpilih
                        </button>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped table-sm align-middle table-compact table-sticky">
                            <thead class="bg-danger text-center text-white">
                                <tr>
                                    <th style="width: 5%"><input type="checkbox" id="checkAllVa"></th>
                                    <th style="width: 8%">Aksi</th>
                                    <th style="width: 10%">Nomor VA</th>
                                    <th style="width: 16%">Tahun / Semester</th>
                                    <th>Nama Tagihan</th>
                                    <th style="width: 5%">Cicilan</th>
                                    <th style="width: 16%">Jumlah Tagihan</th>
                                    <th style="width: 16%">Jumlah Bayar</th>
                                    <th style="width: 12%">Batas Pembayaran</th>
                                    <th style="width: 12%">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-belumlunas"></tbody>
                            <tfoot id="foot-belumlunas"></tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tabel Tagihan Lunas --}}
            <div class="col-12">
                <div class="box box-solid box-inverse box-success">
                    <div class="box-header with-border">
                        <h4 class="box-title">Tagihan <strong>Lunas</strong></h4>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped table-sm align-middle table-compact table-sticky">
                            <thead class="bg-success text-center text-white">
                                <tr>
                                    <th style="width: 10%">Nomor VA</th>
                                    <th style="width: 16%">Tahun / Semester</th>
                                    <th>Nama Tagihan</th>
                                    <th style="width: 8%">Cicilan</th>
                                    <th style="width: 8%">Jumlah Tagihan</th>
                                    <th style="width: 8%">Jumlah Bayar</th>
                                    <th style="width: 12%">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-lunas"></tbody>
                            <tfoot id="foot-lunas"></tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tabel Riwayat Pembayaran --}}
            <div class="col-12">
                <div class="box box-solid box-inverse box-info">
                    <div class="box-header with-border d-flex justify-content-between align-items-center">
                        <h4 class="box-title"><strong>Riwayat Pembayaran</strong></h4>
                        <ul class="box-controls pull-right mb-0">
                            <li><a class="box-btn-slide" href="#"></a></li>
                            <li><a class="box-btn-fullscreen" href="#"></a></li>
                        </ul>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped table-sm table-compact table-sticky">
                            <thead class="bg-info text-center text-white">
                                <tr>
                                    <th width="6%">#</th>
                                    <th width="18%">Tahun / Semester</th>
                                    <th>Keterangan Pembayaran</th>
                                    <th width="18%">Jumlah Bayar</th>
                                    <th width="18%">Tanggal Bayar</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-riwayat"></tbody>
                            <tfoot id="isinyariw"></tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Info Buat VA -->
    <div class="modal fade" id="modalVaInfo" tabindex="-1" role="dialog" aria-labelledby="modalVaInfoLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius:16px">
                <div class="modal-header" style="border-bottom:1px solid rgba(0,0,0,.08)">
                    <h5 class="modal-title font-weight-bold" id="modalVaInfoLabel">Informasi Pembayaran via VA BNI</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="font-size:14px">
                    <ul class="mb-3 pl-3">
                        <li>Virtual Account (VA) BNI khusus untuk tagihan Anda satu VA per tagihan.</li>
                        <li>Nomor VA BNI tersedia pada kolom Nomor VA pada tabel Tagihan.</li>
                        <li>Bayar dari channel BNI: ATM, Mobile Banking, Internet Banking, Teller, atau transfer antar bank
                            ke VA BNI.</li>
                        <li>Biaya admin mengikuti ketentuan bank/penyedia layanan.</li>
                    </ul>
                    <div id="totalVaNominal" class="alert alert-info mt-3" style="display:none;">
                        Total Nominal VA: <span id="totalVaNominalValue">Rp. 0</span>
                    </div>
                    <div class="p-3 rounded" style="background:#dbeafe;border:1px solid rgba(0,0,0,.06)">
                        Butuh panduan langkah demi langkah? <br>
                        <a href="{{ url('file/BNI-Pembayaran.pdf') }}" target="_blank" class="font-weight-bold">Lihat
                            tutorial pembayaran BNI di sini</a>.
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid rgba(0,0,0,.08)">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btnLanjutBuatVA">
                        <i class="fa fa-university mr-1"></i> Lanjut Buat VA
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script-master')
    <script type="text/javascript">
        tabeltabel();

        function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }

        function hasVA(no_va) {
            return no_va !== null && no_va !== undefined && String(no_va).trim() !== '' && String(no_va).trim() !== '0';
        }

        function getTagihanDataById(id) {
            return (window.tagihanBelumLunas || []).find(item => item.id_tagihan == id);
        }

        function getTotalVaNominal(ids) {
            let total = 0;
            if (!Array.isArray(ids)) ids = [ids];
            ids.forEach(id => {
                const data = getTagihanDataById(id);
                if (data) {
                    total += parseInt(data.no_va && String(data.no_va).trim() !== '' ? data.biaya : data.biaya) ||
                        0;
                }
            });
            total += 2000; // biaya admin
            return total;
        }



        function showTotalVaNominal(ids) {
            const total = getTotalVaNominal(ids);
            $('#totalVaNominalValue').text(formatRupiah(total.toString(), 'Rp.'));
            $('#totalVaNominal').show();
        }

        $('#modalVaInfo').on('hidden.bs.modal', function() {
            $('#totalVaNominal').hide();
        });

        function tabeltabel() {
            $(document).ready(function() {
                const token = "{{ Session::get('token') }}";
                const userlogin = "{{ Session::get('username') }}";
                const nim = "{{ Session::get('username') }}";

                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}mahasiswa/tampilstatuspembayaran",
                    headers: {
                        Authorization: 'Bearer ' + token,
                        username: userlogin
                    },
                    data: {
                        nim
                    },
                    success: function(result) {
                        window.tagihanBelumLunas = result.filter(item => item.status == '0');
                        let rowsBelum = '',
                            rowsLunas = '';
                        let totalTagihanBL = 0,
                            totalBayarBL = 0;
                        let totalTagihanL = 0,
                            totalBayarL = 0;

                        // --- BELUM LUNAS: GROUP BY VA & ROWSPAN ---
                        const vaGroupsBelum = {};
                        result.forEach(item => {
                            if (item.status == '0') {
                                const vaKey = item.no_va ?? '';
                                if (!vaGroupsBelum[vaKey]) vaGroupsBelum[vaKey] = [];
                                vaGroupsBelum[vaKey].push(item);
                            }
                        });

                        Object.keys(vaGroupsBelum).forEach(no_va => {
                            const group = vaGroupsBelum[no_va];
                            group.forEach((item, idx) => {
                                const smthrf = item.semester == '1' ? 'Ganjil' :
                                    'Genap';
                                let statusEl = '';
                                if (item.tanggal_dispen && item.tanggal_dispen !==
                                    'null' && item.tanggal_dispen !== '') {
                                    statusEl =
                                        '<button class="btn btn-success btn-sm">Dispensasi sampai ' +
                                        item.tanggal_dispen + '</button>';
                                } else {
                                    statusEl =
                                        '<span class="badge-soft badge-soft-danger">Belum Lunas</span>';
                                }
                                const jumlahTagihan = formatRupiah((item.biaya ?? 0)
                                    .toString(), 'Rp.');
                                const jumlahTagihanva = formatRupiah((item.biayava ?? 0)
                                    .toString(), 'Rp.');
                                const jumlahBayar = formatRupiah((item.jumbayar ?? 0)
                                    .toString(), 'Rp.');
                                const sudahAdaVA = item.no_va && String(item.no_va)
                                    .trim() !== '';
                                const iniby = (!sudahAdaVA) ? jumlahTagihan :
                                    jumlahTagihanva;
                                const inibymurni = (!sudahAdaVA) ? item.biaya : item
                                    .biayava;

                                // Tombol VA
                                const tglBuatDate = item.tglbuat ? new Date(item.tglbuat
                                    .replace(' ', 'T')) : null;
                                let vaExpired = false;
                                if (tglBuatDate) {
                                    const batasDate = new Date(tglBuatDate.getTime());
                                    batasDate.setDate(batasDate.getDate() + 3);
                                    if (Date.now() > batasDate.getTime()) vaExpired =
                                        true;
                                }
                                const showBtnVA = (!sudahAdaVA) || (sudahAdaVA &&
                                    vaExpired);
                                const btnVA = showBtnVA ?
                                    `<button class='btn btn-danger btn-va btn-block btn-sm' onclick="openVaModal('${item.id_tagihan}')">
                                        <i class='fa fa-university mr-1'></i> Buat VA
                                    </button>` : '';
                                const chkckva = showBtnVA ?
                                    `<input type="checkbox" class="check-va" value="${item.id_tagihan}">` :
                                    '';

                                const tglbuatPlus3 = tglBuatDate ? new Date(tglBuatDate
                                    .getTime() + 3 * 24 * 60 * 60 * 1000) : null;
                                const tglbuatDisplay = tglbuatPlus3 ? tglbuatPlus3
                                    .toISOString().slice(0, 10) : '';

                                rowsBelum += `<tr>
                                    <td class="text-center">
                                        ${chkckva}
                                    </td>
                                    <td class="text-center">${btnVA}</td>`;
                                // Gabung row VA hanya jika no_va valid (tidak null/kosong/'0'), jika tidak tampilkan satu-satu
                                if (hasVA(no_va)) {
                                    if (idx === 0) {
                                        rowsBelum += `<td class="text-center" style="font-size:15px;" rowspan="${group.length}">
                                            <b>${no_va}</b>
                                        </td>`;
                                    }
                                } else {
                                    rowsBelum += `<td class="text-center" style="font-size:15px;">
                                        <b></b>
                                    </td>`;
                                }
                                rowsBelum += `
                                    <td class="text-center">${item.tahun} / ${smthrf}</td>
                                    <td class="text-trunc">${item.nama_biaya ?? ''}</td>
                                    <td class="text-center">${item.cicilan}</td>`;

                                if (hasVA(no_va)) {
                                    if (idx === 0) {
                                        rowsBelum += `<td class="text-center" style="font-size:15px;" rowspan="${group.length}">
                                            <b>${iniby}</b>
                                        </td>`;
                                    }
                                } else {
                                    rowsBelum += `<td class="text-center" style="font-size:15px;">
                                        <b>${iniby}</b>
                                    </td>`;
                                }
                                rowsBelum += `
                                    <td class="text-num">${jumlahBayar}</td>
                                    <td class="text-center">${tglbuatDisplay}</td>
                                    <td class="text-center">${statusEl}</td>
                                </tr>`;
                                // totalTagihanBL += parseInt(inibymurni ?? 0, 10) || 0;
                                // totalBayarBL += parseInt(item.jumbayar ?? 0, 10) || 0;
                            });


                            const sudahAdaVA = hasVA(no_va);

                            // total tagihan per grup:
                            // - Jika sudah punya VA gabungan → pakai biayava (sekali saja)
                            // - Jika belum punya VA → jumlahkan biaya per item
                            const groupTotalTagihan = sudahAdaVA ?
                                (parseInt(group[0].biayava ?? 0, 10) || 0) :
                                group.reduce((sum, it) => sum + (parseInt(it.biaya ?? 0, 10) ||
                                    0), 0);

                            // total bayar tetap agregat per item
                            const groupTotalBayar = group.reduce((sum, it) => sum + (parseInt(it
                                .jumbayar ??
                                0, 10) || 0), 0);

                            // ✅ Tambahkan total SEKALI per grup
                            totalTagihanBL += groupTotalTagihan;
                            totalBayarBL += groupTotalBayar;
                        });

                        // --- LUNAS: GROUP BY VA & ROWSPAN ---
                        const vaGroupsLunas = {};
                        result.forEach(item => {
                            if (item.status == '1') {
                                const vaKey = item.no_va ?? '';
                                if (!vaGroupsLunas[vaKey]) vaGroupsLunas[
                                    vaKey] = [];
                                vaGroupsLunas[vaKey].push(item);
                            }
                        });




                        Object.keys(vaGroupsLunas).forEach(no_va => {
                            const group = vaGroupsLunas[no_va];
                            group.forEach((item, idx) => {
                                const smthrf = item.semester == '1' ? 'Ganjil' :
                                    'Genap';
                                const jumlahTagihan = formatRupiah((item.biaya ?? 0)
                                    .toString(), 'Rp.');
                                const jumlahBayar = formatRupiah((item.jumbayar ?? 0)
                                    .toString(), 'Rp.');
                                const statusEl =
                                    '<span class="badge-soft badge-soft-info">Lunas</span>';
                                rowsLunas += `<tr>`;
                                // Gabung row VA hanya jika no_va valid (tidak null/kosong/'0'), jika tidak tampilkan satu-satu

                                if (hasVA(no_va)) {
                                    if (idx === 0) {
                                        rowsLunas += `<td class="text-center" style="font-size:15px;" rowspan="${group.length}">
                                            <b>${no_va}</b>
                                        </td>`;
                                    }
                                } else {
                                    rowsLunas += `<td class="text-center" style="font-size:15px;">
                                        <b></b>
                                    </td>`;
                                }
                                rowsLunas += `
                                    <td class="text-center">${item.tahun} / ${smthrf}</td>
                                    <td class="text-trunc">${item.nama_biaya ?? ''}</td>
                                    <td class="text-center">${item.cicilan}</td>
                                    <td class="text-num">${jumlahTagihan}</td>
                                    <td class="text-num">${jumlahBayar}</td>
                                    <td class="text-center">${statusEl}</td>
                                </tr>`;
                                totalTagihanL += parseInt(item.biaya ?? 0, 10) || 0;
                                totalBayarL += parseInt(item.jumbayar ?? 0, 10) || 0;
                            });
                        });

                        // Footers
                        const footBelum = `
                            <tr>
                                <td colspan="6" class="text-center font-weight-bold">Total</td>
                                <td class="text-num font-weight-bold">${formatRupiah(totalTagihanBL.toString(), 'Rp.')}</td>
                                <td class="text-num font-weight-bold">${formatRupiah(totalBayarBL.toString(), 'Rp.')}</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr class="bg-danger text-center text-white">
                                <td colspan="7" class="font-weight-bold">Sisa Tagihan</td>
                                <td colspan="1" class="text-num font-weight-bold">${formatRupiah((totalTagihanBL - totalBayarBL).toString(), 'Rp.')}</td>
                                <td></td>
                                <td></td>
                            </tr>`;
                        const footLunas = `
                            <tr>
                                <td colspan="3" class="text-center font-weight-bold">Total</td>
                                <td class="text-num font-weight-bold">${formatRupiah(totalTagihanL.toString(), 'Rp.')}</td>
                                <td class="text-num font-weight-bold">${formatRupiah(totalBayarL.toString(), 'Rp.')}</td>
                                <td></td>
                            </tr>`;

                        $('#tbody-belumlunas').html(rowsBelum);
                        $('#foot-belumlunas').html(footBelum);
                        $('#tbody-lunas').html(rowsLunas);
                        $('#foot-lunas').html(footLunas);

                        // Update ringkasan atas
                        const sisaSaldo = formatRupiah((totalTagihanBL - totalBayarBL).toString(),
                            'Rp.');
                        $('.tghnmhs').html((sisaSaldo && sisaSaldo.trim() !== '') ? sisaSaldo :
                            'Tidak ada Tagihan');
                    }
                });

                // Riwayat Pembayaran
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}mahasiswa/tampilstatuspembayaranriwayat",
                    headers: {
                        Authorization: 'Bearer ' + token,
                        username: userlogin
                    },
                    data: {
                        nim
                    },
                    success: function(result) {
                        let rows = '';
                        if (!Array.isArray(result) || result.length === 0) {
                            rows =
                                "<tr><td colspan='5' class='text-center'>Anda belum memiliki pembayaran.</td></tr>";
                        } else {
                            result.forEach((item, i) => {
                                const smthrf = item.semester == '1' ? 'Ganjil' : 'Genap';
                                const jumlahBayar = formatRupiah((item.bayar ?? 0).toString(),
                                    'Rp.');
                                rows += `
                                    <tr>
                                        <td class="text-center">${i + 1}</td>
                                        <td class="text-center text-nowrap">${item.tahun} / ${smthrf}</td>
                                        <td class="text-left text-trunc" title="${item.nama_komponen ?? ''}">${item.nama_komponen ?? ''}</td>
                                        <td class="text-num">${jumlahBayar}</td>
                                        <td class="text-center">${item.tglbayarnya ?? '-'}</td>
                                    </tr>
                                `;
                            });
                        }
                        $('#tbody-riwayat').html(rows);
                    }
                });

                // Status VA
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}mahasiswa/tampilstatusva",
                    headers: {
                        Authorization: 'Bearer ' + token,
                        username: userlogin
                    },
                    data: {
                        nim
                    },
                    success: function(result) {
                        let output = '';
                        result.forEach(item => {
                            if (item.va_bni) {
                                output += `Nomor VA BNI: <b>${item.va_bni}</b><br>`;
                            }
                            if (item.va_mandiri) {
                                output += `Nomor VA Mandiri: <b>${item.va_mandiri}</b>`;
                            }
                        });
                        $('.vamahasiswa').html(output && output.trim() !== '' ? output :
                            'Tidak Terdeteksi');
                    }
                });
            });
        }

        // --- FUNGSI MODAL & VA ---
        let pendingIdTagihan = null;

        function openVaModal(idTagihan) {
            pendingIdTagihan = idTagihan;
            showTotalVaNominal(idTagihan);
            $('#btnLanjutBuatVA').prop('disabled', false).html('<i class="fa fa-university mr-1"></i> Lanjut Buat VA');
            $('#modalVaInfo').modal('show');
        }

        $('#btnLanjutBuatVA').on('click', function() {
            if (!pendingIdTagihan) return;
            $(this).prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Memproses...'
            );
            buatVA(pendingIdTagihan);
        });

        function buatVA(ids) {
            const token = "{{ Session::get('token') }}";
            const userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/buatvapertagihanmahasiswa",
                headers: {
                    Authorization: 'Bearer ' + token,
                    username: userlogin
                },
                data: {
                    id: Array.isArray(ids) ? ids.join(',') : ids
                },
                success: function(result) {
                    $('#modalVaInfo').modal('hide');
                    tabeltabel();
                    try {
                        if (window.toastr) toastr.success('VA berhasil dibuat.');
                    } catch (e) {}
                },
                error: function() {
                    $('#btnLanjutBuatVA').prop('disabled', false).html(
                        '<i class="fa fa-university mr-1"></i> Lanjut Buat VA');
                    try {
                        if (window.toastr) toastr.error('Gagal membuat VA. Coba lagi.');
                    } catch (e) {}
                }
            });
        }

        $(document).on('click', '#checkAllVa', function() {
            $('.check-va').prop('checked', this.checked);
        });

        $('#btnBuatVaTerpilih').on('click', function() {
            const ids = $('.check-va:checked').map(function() {
                return $(this).val();
            }).get();
            if (ids.length === 0) {
                alert('Pilih tagihan yang ingin dibuat VA!');
                return;
            }
            pendingIdTagihan = ids;
            showTotalVaNominal(ids);
            $('#btnLanjutBuatVA').prop('disabled', false).html(
                '<i class="fa fa-university mr-1"></i> Lanjut Buat VA');
            $('#modalVaInfo').modal('show');
        });
    </script>
@stop
