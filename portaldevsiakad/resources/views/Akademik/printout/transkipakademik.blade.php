@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Transkip Akademik</h3>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Melihat Transkip Akademik</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <input class="form-control" type="hidden" name="nimjamak" id="nimjamak">
                        <input class="form-control" type="hidden" name="tahun" id="tahun"
                            value="{{ $session_tahun }}">
                        <input class="form-control" type="hidden" name="semester" id="semester"
                            value="{{ $session_semester }}">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0"></p>
                        </div> <!-- end box-body-->
                    </div>
                    <div class="box-header no-border">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-control" name="tahunangkatan" id="tahunangkatan">
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="kgttranskipakademik" class="table table-hover table-striped">
                            <thead class="bg-primary">
                                <tr>
                                    <th>Pilih</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Prodi</th>
                                    <th>Proses</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>

                        <div class="box-header no-border">
                        </div>
                    </div>
                    <div class="col-sm-1">
                    </div>
                    <div class="col-sm-3">
                        <div class="text-left">
                            <button type="button" class="btn btn-warning btn-sm float-left" onclick="cetak();"
                                data-toggle="modal" data-target="#modal_add"><i class="fa fa-print"></i>
                                Cetak</button>
                        </div>
                        <div class="text-left mt-5">
                            <button type="button" class="btn btn-success btn-sm float-left mr-5"
                                onclick="exportExcelSingle();"><i class="fa fa-file-excel-o"></i>
                                Excel</button>
                            <button type="button" class="btn btn-success btn-sm float-left"
                                onclick="exportExcelBatch();"><i class="fa fa-files-o"></i>
                                Excel (Batch)</button>
                        </div>
                        {{-- <div class="text-center">
                            <button type="button" class="btn btn-warning btn-sm float-center" onclick="cetak1();"
                                data-toggle="modal" data-target="#modal_add1"><i class="fa fa-print"></i>
                                Inggris</button>
                        </div> --}}
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
            <iframe id="printff" name="printff" style="display: none;"></iframe>
            {{-- <iframe id="printff1" name="printff1" style="display: none;"></iframe> --}}

    </div>

    <div class="modal fade" id="modal_edit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Kelengkapan Transkip</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                </div>
                <form id="form_edit" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>No. Transkrip</label>
                            <input class="form-control" type="text" name="no_transkip" id="no_transkip"
                                placeholder="No. Transkrip">
                            <input class="form-control" type="hidden" name="enim" id="enim"
                                placeholder="ID Fakultas">
                        </div>
                        <div class="form-group">
                            <label>No. SK BAN PT</label>
                            <input class="form-control" type="text" name="no_sk_banpt" id="no_sk_banpt"
                                placeholder="No. SK BAN PT">
                        </div>
                        <div class="form-group">
                            <label>No. Ijazah</label>
                            <input class="form-control" type="text" name="no_ijazah" id="no_ijazah"
                                placeholder="No. Ijazah">
                        </div>
                        <div class="form-group">
                            <label>Status Akreditasi</label>
                            <select class="form-control" name="status_akreditasi" id="status_akreditasi">
                                <option value="">Pilih</option>
                                <option value="Terakreditasi">Terakreditasi</option>
                                <option value="Terakreditasi / A">Terakreditasi / A</option>
                                <option value="Terakreditasi / B">Terakreditasi / B</option>
                                <option value='Unggul'>Unggul</option>
                                <option value='Baik Sekali'>Baik Sekali</option>
                                <option value='Baik'>Baik</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Diberikan</label>
                            <input class="form-control" type="date" name="tgl_yudisium" id="tgl_yudisium"
                                placeholder="Tanggal Diberikan">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lulus</label>
                            <input class="form-control" type="date" name="tgl_lulus" id="tgl_lulus"
                                placeholder="Tanggal Lulus">
                        </div>
                        <div class="form-group">
                            <label>Judul Skripsi Indo</label><br>
                            <textarea name="judul_skripsi_indo" id="judul_skripsi_indo" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Judul Skripsi Inggris</label><br>
                            <textarea name="judul_skripsi_inggris" id="judul_skripsi_inggris" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer float-right">
                        <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1" data-dismiss="modal">
                            <i class="fa fa-times"></i> Close
                        </button>
                        <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit">
                            <i class="ti-save-alt"></i> Save
                        </button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    </section>
    <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        function cetak(nim, tahunangkatan) {
            var nim = $('#nimjamak').val();
            var link = "{{ url('akademik/cetak/cetaktranskipakademik') }}/" + nim;
            // $("#printff")

            //     .attr("src", "{{ url('akademik/cetak/cetaktranskipakademik') }}/" + nim + "")
            //     .appendTo("body");
            window.open(link, '_blank').focus();
        }

        function no_transkip() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilno_transkip",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    s = result.no_transkrip;
                    t = result.no_sk;

                    $('#status_akreditasi').val(result.status_akreditasi);
                    $('#tgl_yudisium').val(result.tanggal_yudicium);
                    $('#tgl_lulus').val(result.tanggal_lulus);
                    // console.log(result);
                    $('#no_transkip').val(s);
                    $('#no_sk_banpt').val(t);
                }
            })
        }

        function cetak1() {
            var nim = $('#nimjamak').val();
            var link = "{{ url('akademik/cetak/cetaktranskipakademikinggris') }}/" + nim;
            // $("#printff")

            //     .attr("src", "{{ url('akademik/cetak/cetaktranskipakademikinggris') }}/" + nim + "")
            //     .appendTo("body");
            window.open(link, '_blank').focus();
        }

        function escapeHtml(value) {
            if (value === null || value === undefined) {
                return '';
            }
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function downloadExcelHtml(content, filename) {
            var html = '<html><head><meta charset="utf-8"></head><body>' + content + '</body></html>';
            var blob = new Blob([html], {
                type: 'application/vnd.ms-excel;charset=utf-8;'
            });
            var url = window.URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
        }

        function escapeXml(value) {
            if (value === null || value === undefined) {
                return '';
            }
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function downloadExcelWorkbook(content, filename) {
            var blob = new Blob([content], {
                type: 'application/vnd.ms-excel;charset=utf-8;'
            });
            var url = window.URL.createObjectURL(blob);
            var link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
        }

        function sanitizeSheetName(value, fallback) {
            var name = String(value || fallback || 'Sheet');
            name = name.replace(/[\\\/\?\*\[\]\:]/g, ' ').trim();
            if (!name) {
                name = String(fallback || 'Sheet');
            }
            if (name.length > 31) {
                name = name.substr(0, 31);
            }
            return name;
        }

        function normalizeList(list) {
            var seen = {};
            var seenName = {};
            return list.filter(function(item) {
                var key = item.id_matakuliah || item.kode_matakuliah;
                var nameKey = (item.nama_matakuliah || '')
                    .toLowerCase()
                    .replace(/\s+/g, ' ')
                    .trim();
                if (key && seen[key]) {
                    return false;
                }
                if (nameKey && seenName[nameKey]) {
                    return false;
                }
                if (key) {
                    seen[key] = true;
                }
                if (nameKey) {
                    seenName[nameKey] = true;
                }
                return true;
            });
        }

        function fetchTranskripData(nim) {
            var reqList = $.ajax({
                type: 'POST',
                dataType: 'json',
                url: "{{ config('setting.second_url') }}akademik/cetak-transkipnilai1",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                }
            });
            var reqInfo = $.ajax({
                type: 'POST',
                dataType: 'json',
                url: "{{ config('setting.second_url') }}akademik/get-transkipnilai",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                }
            });
            return $.when(reqList, reqInfo).then(function(listResp, infoResp) {
                var list = Array.isArray(listResp[0]) ? listResp[0] : [];
                var info = Array.isArray(infoResp[0]) ? infoResp[0][0] : infoResp[0];
                return {
                    nim: nim,
                    list: normalizeList(list),
                    info: info || {}
                };
            });
        }

        function predikatKelulusan(nim, ipk, tgllulus, tglmasuk) {
            var ipkVal = parseFloat(ipk);
            if (isNaN(ipkVal)) {
                return '';
            }
            if (ipkVal >= 3.51 && ipkVal <= 4.00) {
                var hasilpehitungan = 0;
                if (tgllulus && tglmasuk) {
                    hasilpehitungan = parseInt(tgllulus.substr(-4)) - parseInt(tglmasuk.substr(-4));
                }
                if (hasilpehitungan <= 5) {
                    if (nim == '19420420004') {
                        return 'Sangat Memuaskan';
                    }
                    return 'Cumlaude';
                }
                return 'Sangat Memuaskan';
            }
            if (ipkVal >= 3.01 && ipkVal <= 3.50) {
                return 'Sangat Memuaskan';
            }
            if (ipkVal >= 2.76 && ipkVal <= 3.00) {
                return 'Memuaskan';
            }
            if (ipkVal >= 2.00 && ipkVal <= 2.75) {
                return 'Baik';
            }
            return '';
        }

        function formatTanggalIndo(tanggal) {
            if (!tanggal) {
                return '';
            }
            var day = tanggal.substr(0, 2);
            var month = tanggal.substr(3, 2);
            var year = tanggal.substr(6, 4);
            if (!day || !month || !year) {
                return tanggal;
            }
            var bulanarray = [
                'Januari',
                'Februari',
                'Maret',
                'April',
                'Mei',
                'Juni',
                'Juli',
                'Agustus',
                'September',
                'Oktober',
                'November',
                'Desember'
            ];
            var idx = parseInt(month, 10) - 1;
            if (isNaN(idx) || idx < 0 || idx >= bulanarray.length) {
                return tanggal;
            }
            return day + ' ' + bulanarray[idx] + ' ' + year;
        }

        function toText(value) {
            if (value === null || value === undefined) {
                return '';
            }
            return String(value);
        }

        function splitList(list) {
            var mid = Math.ceil(list.length / 2);
            return {
                left: list.slice(0, mid),
                right: list.slice(mid)
            };
        }

        function buildWorkbookXml(sheets) {
            var xml = '';
            xml += '<?xml version="1.0"?>';
            xml += '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" ' +
                'xmlns:o="urn:schemas-microsoft-com:office:office" ' +
                'xmlns:x="urn:schemas-microsoft-com:office:excel" ' +
                'xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet" ' +
                'xmlns:html="http://www.w3.org/TR/REC-html40">';
            xml += '<Styles>';
            xml += '<Style ss:ID="sCell"><Borders>' +
                '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '</Borders></Style>';
            xml += '<Style ss:ID="sTitle"><Font ss:Bold="1"/><Alignment ss:Horizontal="Center"/>' +
                '<Borders>' +
                '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '</Borders></Style>';
            xml += '<Style ss:ID="sHeader"><Font ss:Bold="1"/><Alignment ss:Horizontal="Center"/>' +
                '<Borders>' +
                '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '</Borders></Style>';
            xml += '<Style ss:ID="sCenter"><Alignment ss:Horizontal="Center"/>' +
                '<Borders>' +
                '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '</Borders></Style>';
            xml += '<Style ss:ID="sWrap"><Alignment ss:WrapText="1" ss:Vertical="Top"/>' +
                '<Borders>' +
                '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>' +
                '</Borders></Style>';
            xml += '</Styles>';

            sheets.forEach(function(sheet) {
                xml += '<Worksheet ss:Name="' + escapeXml(sheet.name) + '">';
                xml += '<Table>';
                if (sheet.columnWidths && sheet.columnWidths.length) {
                    sheet.columnWidths.forEach(function(width) {
                        xml += '<Column ss:AutoFitWidth="0" ss:Width="' + width + '"/>';
                    });
                }
                sheet.rows.forEach(function(row) {
                    xml += '<Row>';
                    row.forEach(function(cell) {
                        var attrs = '';
                        var styleId = cell.style || 'sCell';
                        var style = styleId ? ' ss:StyleID="' + styleId + '"' : '';
                        if (cell.mergeAcross) {
                            attrs += ' ss:MergeAcross="' + cell.mergeAcross + '"';
                        }
                        var type = cell.type || 'String';
                        xml += '<Cell' + attrs + style + '><Data ss:Type="' + type + '">' +
                            escapeXml(cell.value) + '</Data></Cell>';
                    });
                    xml += '</Row>';
                });
                xml += '</Table></Worksheet>';
            });

            xml += '</Workbook>';
            return xml;
        }

        function buildTranskripSheetRows(data) {
            var info = data.info || {};
            var list = data.list || [];
            var split = splitList(list);
            var totalSks = 0;
            var totalBobot = 0;

            list.forEach(function(item) {
                var sks = parseFloat(item.sks_matakuliah || 0);
                var mutu = parseFloat(item.mutu || 0);
                totalSks += sks;
                totalBobot += (sks * mutu);
            });

            var ipk = totalSks > 0 ? (totalBobot / totalSks) : 0;
            var predikat = predikatKelulusan(data.nim, ipk, info.tgllulus, info.tglmasuk);
            var tglYudisium = formatTanggalIndo(info.tglyud || '');
            var ketdekan = info.plt === '1' ? 'Plt. Dekan' : 'Dekan';

            var rows = [];
            rows.push([{
                value: 'UNIVERSITAS PROKLAMASI 45',
                mergeAcross: 7,
                style: 'sTitle'
            }]);
            rows.push([{
                value: 'FAKULTAS ' + String(info.nama_fakultas || '').toUpperCase(),
                mergeAcross: 7,
                style: 'sTitle'
            }]);
            rows.push([{
                value: 'TRANSKRIP AKADEMIK',
                mergeAcross: 7,
                style: 'sTitle'
            }]);
            rows.push([{
                value: 'Nomor : ' + (info.no_transkrip || ''),
                mergeAcross: 7,
                style: 'sCenter'
            }]);
            rows.push([{
                value: '',
                mergeAcross: 7
            }]);

            rows.push([{
                    value: 'Nama'
                },
                {
                    value: info.nama_mahasiswa || '',
                    mergeAcross: 2,
                    style: 'sWrap'
                },
                {
                    value: 'Tanggal Masuk/Lulus'
                },
                {
                    value: (info.tglmasuk || '') + '/' + (info.tgllulus || ''),
                    mergeAcross: 2
                }
            ]);
            rows.push([{
                    value: 'NIM'
                },
                {
                    value: toText(data.nim || ''),
                    mergeAcross: 2,
                    type: 'String',
                    style: 'sWrap'
                },
                {
                    value: 'Jenjang Pendidikan'
                },
                {
                    value: 'Sarjana/Strata Satu (S1)',
                    mergeAcross: 2,
                    style: 'sWrap'
                }
            ]);
            rows.push([{
                    value: 'Tempat Lahir'
                },
                {
                    value: info.tempat_lahir || '',
                    mergeAcross: 2,
                    style: 'sWrap'
                },
                {
                    value: 'Akreditasi'
                },
                {
                    value: info.status_akreditasi || '',
                    mergeAcross: 2,
                    style: 'sWrap'
                }
            ]);
            rows.push([{
                    value: 'Tanggal Lahir'
                },
                {
                    value: toText(info.tgllahir || ''),
                    mergeAcross: 2,
                    type: 'String',
                    style: 'sWrap'
                },
                {
                    value: 'Nomor SK Akreditasi'
                },
                {
                    value: toText(info.no_sk || ''),
                    mergeAcross: 2,
                    type: 'String',
                    style: 'sWrap'
                }
            ]);
            rows.push([{
                    value: 'Program Studi'
                },
                {
                    value: info.nama_program_studi || '',
                    mergeAcross: 2,
                    style: 'sWrap'
                },
                {
                    value: 'Nomor Ijazah'
                },
                {
                    value: toText(info.no_ijazah || ''),
                    mergeAcross: 2,
                    type: 'String',
                    style: 'sWrap'
                }
            ]);
            rows.push([{
                value: '',
                mergeAcross: 7
            }]);

            rows.push([{
                    value: 'No',
                    style: 'sHeader'
                },
                {
                    value: 'Nama Matakuliah',
                    style: 'sHeader'
                },
                {
                    value: 'SKS',
                    style: 'sHeader'
                },
                {
                    value: 'Nilai',
                    style: 'sHeader'
                },
                {
                    value: 'No',
                    style: 'sHeader'
                },
                {
                    value: 'Nama Matakuliah',
                    style: 'sHeader'
                },
                {
                    value: 'SKS',
                    style: 'sHeader'
                },
                {
                    value: 'Nilai',
                    style: 'sHeader'
                }
            ]);

            var maxRows = Math.max(split.left.length, split.right.length);
            for (var i = 0; i < maxRows; i++) {
                var left = split.left[i];
                var right = split.right[i];
                var leftNama = '';
                var leftSks = '';
                var leftNilai = '';
                var rightNama = '';
                var rightSks = '';
                var rightNilai = '';
                if (left) {
                    leftNama = left.nama_matakuliah || '';
                    if (left.nama_matakuliah_inggris && left.nama_matakuliah_inggris !== '0' &&
                        left.nama_matakuliah_inggris !== '-') {
                        leftNama += ' / ' + left.nama_matakuliah_inggris;
                    }
                    leftSks = left.sks_matakuliah || '';
                    leftNilai = left.biji || '';
                }
                if (right) {
                    rightNama = right.nama_matakuliah || '';
                    if (right.nama_matakuliah_inggris && right.nama_matakuliah_inggris !== '0' &&
                        right.nama_matakuliah_inggris !== '-') {
                        rightNama += ' / ' + right.nama_matakuliah_inggris;
                    }
                    rightSks = right.sks_matakuliah || '';
                    rightNilai = right.biji || '';
                }
                rows.push([{
                        value: left ? (i + 1) : ''
                    },
                    {
                        value: leftNama,
                        style: 'sWrap'
                    },
                    {
                        value: leftSks,
                        style: 'sCenter'
                    },
                    {
                        value: leftNilai,
                        style: 'sCenter'
                    },
                    {
                        value: right ? (split.left.length + i + 1) : ''
                    },
                    {
                        value: rightNama,
                        style: 'sWrap'
                    },
                    {
                        value: rightSks,
                        style: 'sCenter'
                    },
                    {
                        value: rightNilai,
                        style: 'sCenter'
                    }
                ]);
            }

            rows.push([{
                    value: 'Hasil Komulatif',
                    mergeAcross: 3,
                    style: 'sHeader'
                },
                {
                    value: 'Judul Skripsi',
                    mergeAcross: 3,
                    style: 'sHeader'
                }
            ]);
            rows.push([{
                    value: 'Jumlah SKS'
                },
                {
                    value: totalSks,
                    mergeAcross: 2,
                    style: 'sCenter'
                },
                {
                    value: 'Judul Skripsi Indonesia',
                    style: 'sHeader'
                },
                {
                    value: (info.judul_skripsi_indo || '').toUpperCase(),
                    mergeAcross: 2,
                    style: 'sWrap'
                }
            ]);
            rows.push([{
                    value: 'Jumlah Bobot'
                },
                {
                    value: totalBobot,
                    mergeAcross: 2,
                    style: 'sCenter'
                },
                {
                    value: 'Judul Skripsi Inggris',
                    style: 'sHeader'
                },
                {
                    value: (info.judul_skripsi_inggris || '').toUpperCase(),
                    mergeAcross: 2,
                    style: 'sWrap'
                }
            ]);
            rows.push([{
                    value: 'Indeks Prestasi'
                },
                {
                    value: ipk.toFixed(2),
                    mergeAcross: 2,
                    style: 'sCenter'
                },
                {
                    value: '',
                    mergeAcross: 3
                }
            ]);
            rows.push([{
                    value: 'Predikat Kelulusan'
                },
                {
                    value: predikat,
                    mergeAcross: 2,
                    style: 'sWrap'
                },
                {
                    value: '',
                    mergeAcross: 3
                }
            ]);
            rows.push([{
                value: '',
                mergeAcross: 7
            }]);
            rows.push([{
                    value: '',
                    mergeAcross: 3
                },
                {
                    value: 'Yogyakarta, ' + tglYudisium,
                    mergeAcross: 3,
                    style: 'sWrap'
                }
            ]);
            rows.push([{
                    value: '',
                    mergeAcross: 3
                },
                {
                    value: ketdekan,
                    mergeAcross: 3,
                    style: 'sWrap'
                }
            ]);
            rows.push([{
                value: '',
                mergeAcross: 7
            }]);
            rows.push([{
                    value: '',
                    mergeAcross: 3
                },
                {
                    value: info.namadekan || '',
                    mergeAcross: 3,
                    style: 'sWrap'
                }
            ]);

            return rows;
        }

        function buildTranskripHtml(data) {
            var info = data.info || {};
            var list = data.list || [];
            var totalSks = 0;
            var totalBobot = 0;
            var split = splitList(list);

            var html = '';
            html += '<table border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse;width:100%;">';
            html += '<tr><td colspan="8" style="text-align:center;font-weight:bold;">UNIVERSITAS PROKLAMASI 45</td></tr>';
            html += '<tr><td colspan="8" style="text-align:center;font-weight:bold;">FAKULTAS ' +
                escapeHtml((info.nama_fakultas || '').toUpperCase()) + '</td></tr>';
            html += '<tr><td colspan="8" style="text-align:center;font-weight:bold;">TRANSKRIP AKADEMIK</td></tr>';
            html += '<tr><td colspan="8" style="text-align:center;">Nomor : ' + escapeHtml(info.no_transkrip || '') +
                '</td></tr>';
            html += '<tr><td colspan="8"></td></tr>';

            html += '<tr><td style="width:120px;">Nama</td><td colspan="3">' + escapeHtml(info.nama_mahasiswa || '') +
                '</td>' +
                '<td style="width:140px;">Tanggal Masuk/Lulus</td><td colspan="3">' +
                escapeHtml((info.tglmasuk || '') + '/' + (info.tgllulus || '')) + '</td></tr>';
            html += '<tr><td>NIM</td><td colspan="3" style="mso-number-format:\\@;">' + escapeHtml(data.nim || '') +
                '</td>' +
                '<td>Jenjang Pendidikan</td><td colspan="3">Sarjana/Strata Satu (S1)</td></tr>';
            html += '<tr><td>Tempat Lahir</td><td colspan="3">' + escapeHtml(info.tempat_lahir || '') + '</td>' +
                '<td>Akreditasi</td><td colspan="3">' + escapeHtml(info.status_akreditasi || '') + '</td></tr>';
            html += '<tr><td>Tanggal Lahir</td><td colspan="3" style="mso-number-format:\\@;">' +
                escapeHtml(info.tgllahir || '') + '</td>' +
                '<td>Nomor SK Akreditasi</td><td colspan="3" style="mso-number-format:\\@;">' +
                escapeHtml(info.no_sk || '') + '</td></tr>';
            html += '<tr><td>Program Studi</td><td colspan="3">' + escapeHtml(info.nama_program_studi || '') + '</td>' +
                '<td>Nomor Ijazah</td><td colspan="3" style="mso-number-format:\\@;">' +
                escapeHtml(info.no_ijazah || '') + '</td></tr>';
            html += '<tr><td colspan="8"></td></tr>';

            html += '<tr><th style="width:30px;">No</th><th>Nama Matakuliah</th><th style="width:40px;">SKS</th><th style="width:45px;">Nilai</th>' +
                '<th style="width:30px;">No</th><th>Nama Matakuliah</th><th style="width:40px;">SKS</th><th style="width:45px;">Nilai</th></tr>';
            var maxRows = Math.max(split.left.length, split.right.length);
            for (var i = 0; i < maxRows; i++) {
                var left = split.left[i];
                var right = split.right[i];
                var leftNama = '';
                var leftSks = '';
                var leftNilai = '';
                var rightNama = '';
                var rightSks = '';
                var rightNilai = '';
                if (left) {
                    leftNama = left.nama_matakuliah || '';
                    if (left.nama_matakuliah_inggris && left.nama_matakuliah_inggris !== '0' &&
                        left.nama_matakuliah_inggris !== '-') {
                        leftNama += ' / ' + left.nama_matakuliah_inggris;
                    }
                    var leftSksNum = parseFloat(left.sks_matakuliah || 0);
                    var leftMutu = parseFloat(left.mutu || 0);
                    totalSks += leftSksNum;
                    totalBobot += (leftSksNum * leftMutu);
                    leftSks = leftSksNum;
                    leftNilai = left.biji || '';
                }
                if (right) {
                    rightNama = right.nama_matakuliah || '';
                    if (right.nama_matakuliah_inggris && right.nama_matakuliah_inggris !== '0' &&
                        right.nama_matakuliah_inggris !== '-') {
                        rightNama += ' / ' + right.nama_matakuliah_inggris;
                    }
                    var rightSksNum = parseFloat(right.sks_matakuliah || 0);
                    var rightMutu = parseFloat(right.mutu || 0);
                    totalSks += rightSksNum;
                    totalBobot += (rightSksNum * rightMutu);
                    rightSks = rightSksNum;
                    rightNilai = right.biji || '';
                }
                html += '<tr><td style="text-align:center;">' + (left ? (i + 1) : '') + '</td><td>' +
                    escapeHtml(leftNama) + '</td><td style="text-align:center;">' + leftSks +
                    '</td><td style="text-align:center;">' + escapeHtml(leftNilai) + '</td>' +
                    '<td style="text-align:center;">' + (right ? (split.left.length + i + 1) : '') + '</td><td>' +
                    escapeHtml(rightNama) + '</td><td style="text-align:center;">' + rightSks +
                    '</td><td style="text-align:center;">' + escapeHtml(rightNilai) + '</td></tr>';
            }

            var ipk = totalSks > 0 ? (totalBobot / totalSks) : 0;
            var predikat = predikatKelulusan(data.nim, ipk, info.tgllulus, info.tglmasuk);
            html += '<tr><td colspan="8"></td></tr>';
            html += '<tr><td colspan="4"><strong>Hasil Komulatif</strong></td><td colspan="4"><strong>Judul Skripsi</strong></td></tr>';
            html += '<tr><td>Jumlah SKS</td><td colspan="3">' + totalSks + '</td>' +
                '<td>Judul Skripsi Indonesia</td><td colspan="3">' +
                escapeHtml((info.judul_skripsi_indo || '').toUpperCase()) + '</td></tr>';
            html += '<tr><td>Jumlah Bobot</td><td colspan="3">' + totalBobot + '</td>' +
                '<td>Judul Skripsi Inggris</td><td colspan="3">' +
                escapeHtml((info.judul_skripsi_inggris || '').toUpperCase()) + '</td></tr>';
            html += '<tr><td>Indeks Prestasi</td><td colspan="3">' + ipk.toFixed(2) + '</td><td colspan="4"></td></tr>';
            html += '<tr><td>Predikat Kelulusan</td><td colspan="3">' + escapeHtml(predikat) + '</td><td colspan="4"></td></tr>';
            html += '<tr><td colspan="8"></td></tr>';

            var tglYudisium = formatTanggalIndo(info.tglyud || '');
            var ketdekan = info.plt === '1' ? 'Plt. Dekan' : 'Dekan';
            html += '<tr><td colspan="5"></td><td colspan="3">Yogyakarta, ' + escapeHtml(tglYudisium) + '</td></tr>';
            html += '<tr><td colspan="5"></td><td colspan="3">' + escapeHtml(ketdekan) + '</td></tr>';
            html += '<tr><td colspan="5"></td><td colspan="3" style="height:60px;"></td></tr>';
            html += '<tr><td colspan="5"></td><td colspan="3">' + escapeHtml(info.namadekan || '') + '</td></tr>';
            html += '</table>';
            return html;
        }

        function exportExcelSingle() {
            var nim = $('#nimjamak').val();
            if (!nim) {
                showToastr('error', 'Error!', 'Pilih mahasiswa terlebih dahulu.');
                return;
            }
            if (nim.indexOf('-') !== -1) {
                showToastr('error', 'Error!', 'Pilih hanya satu mahasiswa untuk Excel.');
                return;
            }
            fetchTranskripData(nim).then(function(data) {
                var html = buildTranskripHtml(data);
                downloadExcelHtml(html, 'transkrip_akademik_' + nim + '.xls');
            });
        }

        function exportExcelBatch() {
            var nimjamak = $('#nimjamak').val();
            if (!nimjamak) {
                showToastr('error', 'Error!', 'Pilih mahasiswa terlebih dahulu.');
                return;
            }
            var nims = nimjamak.split('-').filter(function(n) {
                return n;
            });
            if (!nims.length) {
                showToastr('error', 'Error!', 'Pilih mahasiswa terlebih dahulu.');
                return;
            }
            var reqs = nims.map(function(nim) {
                return fetchTranskripData(nim);
            });
            $.when.apply($, reqs).then(function() {
                var results = [];
                if (nims.length === 1) {
                    results = [arguments[0]];
                } else {
                    results = Array.prototype.slice.call(arguments).map(function(arg) {
                        return arg;
                    });
                }
                var nameCounts = {};
                var sheets = results.map(function(res) {
                    var baseName = sanitizeSheetName((res.nim || '') + ' ' + (res.info.nama_mahasiswa ||
                        ''), res.nim || 'Sheet');
                    var name = baseName;
                    if (nameCounts[name]) {
                        nameCounts[name] += 1;
                        name = sanitizeSheetName(baseName + ' (' + nameCounts[name] + ')', baseName);
                    } else {
                        nameCounts[name] = 1;
                    }
                    return {
                        name: name,
                        rows: buildTranskripSheetRows(res),
                        columnWidths: [35, 260, 45, 55, 35, 260, 45, 55]
                    };
                });
                var workbookXml = buildWorkbookXml(sheets);
                downloadExcelWorkbook(workbookXml, 'transkrip_akademik_batch.xls');
            });
        }
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            tahunangkatan();

            function tahunangkatan() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampiltahunangkatan",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].tahun_angkatan + '"> ' + result[i]
                                .tahun_angkatan +
                                '</option>';
                        }
                        // console.log(result);
                        $('#tahunangkatan').html(s);
                        var thnn = $('#tahunangkatan').val();
                        tbnilai(thnn);
                    }
                })
            }

            $('#tahunangkatan').on('change', function(event) {
                var thnn = $('#tahunangkatan').val();
                tbnilai(thnn);

            });


            var id_mhs = $('#id_mhs').val();

            // function dropdown_angkatan() {
            //     $.ajax({
            //         type: "POST",
            //         url: "{{ config('setting.second_url') }}akademik/dropdown-angkatan",
            //         dataType: "json",
            //         headers: {
            //             "Authorization": 'Bearer ' + token,
            //             "username": userlogin
            //         },
            //         success: function(data) {
            //             // $('.test').fadeOut();
            //             let target = $(".dropdown-prodi")
            //             $.each(data, function(index, value) {
            //                 var el = data[index];
            //                 var flag = 0;
            //                 target.append(
            //                     '<a href="#" class="dropdown-item" id="btmodal_add" data-id=' +
            //                     el.id_mhs + ' data-prodi=' + el
            //                     .tahun_angkatan +
            //                     ' data-toggle="modal" data-target="#modal_add">' + el
            //                     .tahun_angkatan + '</a>')
            //             });
            //         },
            //         error: function(error) {
            //             alert(error);
            //         }
            //     });
            // }
            // dropdown_angkatan();

            // $(".tst3").on("click", function () {
            //     // $.toast({
            //     //     heading: 'Welcome to my EduAdmin',
            //     //     text: 'Use the predefined ones, or specify a custom position object.',
            //     //     position: 'top-right',
            //     //     loaderBg: '#ff6849',
            //     //     icon: 'success',
            //     //     hideAfter: 3500,
            //     //     stack: 6
            //     // });
            //     showToastr('error', 'Success!', 'Data telah disimpan');
            // });

            // var nim = $('#nim').val();
            // var ta = $('#ta').val();
            // var smt = $('#smt').val();
            // var token = $('#token').val();
            var table = null;

            function tbnilai(thn) {
                table = $("#kgttranskipakademik").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel'
                    ],
                    // responsive: true,
                    // autoWidth: false,
                    // lengthMenu: [
                    //     [10, 25, 50, -1],
                    //     [10, 25, 50, "All"]
                    // ],
                    processing: true,
                    lengthChange: true,
                    // searching: false,
                    // serverSide: true,
                    // stateSave: true,
                    // scrollX: true,
                    // orderable: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/transkipakademik",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            tahunangkatan: thn,
                        },
                        dataSrc: function(json) {
                            return json;
                        }
                    },
                    columnDefs: [{
                        orderable: false,
                        className: 'select-checkbox',
                        targets: 0
                    }],
                    select: {
                        style: 'multi',
                        selector: 'td:first-child'
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                return '';

                            }
                        },

                        {
                            data: 'nm'
                        },
                        {
                            data: 'namamhs'
                        },
                        {
                            data: 'nama_program_pendidikan'
                        },
                        {
                            data: 'nama_program_studi'
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                if (full.id == null) {
                                    return '<a href="javascript:void(0)" class="waves-effect waves-light btn btn-xs btn-outline btn-primary" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-plus"></i> Tambah</a>';
                                } else {
                                    return '<a href="javascript:void(0)" class="waves-effect waves-light btn btn-xs btn-outline btn-success" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i> Edit</a>';
                                }
                            }
                        },

                    ],
                    order: []
                });

                table
                    .on('select', function(e, dt, type, indexes) {
                        var oData = table.rows('.selected').data();
                        var str = "";
                        for (var i = 0; i < oData.length; i++) {
                            if (i <= 0) {
                                str = oData[i]['nm'];
                            } else {
                                str = str + "-" + oData[i]['nm'];
                            }
                        }
                        // console.log(str);
                        $('#nimjamak').val(str);
                    })
                    .on('deselect', function(e, dt, type, indexes) {
                        // var rowData = table.rows(indexes).data().toArray();
                        // console.log(table.rows('.selected').data());
                        var oData = table.rows('.selected').data();
                        var str = "";
                        for (var i = 0; i < oData.length; i++) {
                            if (i <= 0) {
                                str = oData[i]['nm'];
                            } else {
                                str = str + "-" + oData[i]['nm'];
                            }
                        }
                        // console.log(str);
                        $('#nimjamak').val(str);
                    });

                // show data edit
                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#enim').val(data['nm']);
                    var nimnya = data['nm'];

                    $.ajax({
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/cek-nimakademik",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: nimnya,
                        },
                        dataType: "json",
                        success: function(data) {
                            console.log(data.length);
                            if (data.length > 0) {
                                $('#no_transkip').val(data[0].no_transkrip);
                                $('#no_sk_banpt').val(data[0].no_sk);
                                $('#no_ijazah').val(data[0].no_ijazah);
                                $('#status_akreditasi').val(data[0].status_akreditasi);
                                $('#tgl_yudisium').val(data[0].tanggal_yudicium);
                                $('#tgl_lulus').val(data[0].tanggal_lulus);
                                $('#judul_skripsi_indo').val(data[0].judul_skripsi_indo);
                                $('#judul_skripsi_inggris').val(data[0].judul_skripsi_inggris);
                            } else {
                                no_transkip();
                                $('#no_ijazah').val('');
                                $('#status_akreditasi').val('');
                                $('#tgl_yudisium').val('');
                                $('#tgl_lulus').val('');
                                $('#judul_skripsi_indo').val('');
                                $('#judul_skripsi_inggris').val('');
                            }
                        },
                        error: function(error) {
                            alert(error);
                        }
                    });
                    $('#modal_edit').modal('show');
                });

                // edit
                $('#form_edit').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-transkipakademik",
                        method: "POST",
                        data: form_data,
                        dataType: "json",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        beforeSend: function() {
                            $("#btsubmit").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                $("#btsubmit").prop('disabled', false);
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                            } else if (data.success) {
                                $("#btsubmit").prop('disabled', false);
                                $('#modal_edit').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_edit')[0].reset();
                            }
                        }
                    })
                });

            }
        });
    </script>
@stop
