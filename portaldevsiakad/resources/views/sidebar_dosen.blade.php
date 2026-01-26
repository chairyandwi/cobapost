<nav class="main-nav" role="navigation">
    <!-- Mobile menu toggle button (hamburger/x icon) -->
    <input id="main-menu-state" type="checkbox" />
    <label class="main-menu-btn" for="main-menu-state">
        <span class="main-menu-btn-icon"></span> Toggle main menu visibility
    </label>
    <!-- sidebar menu-->
    <ul id="main-menu" class="sm sm-blue">
        {{-- <center><a href="#"
                            class="mr-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                            <img src="{{ url('images/usernew.jpg') }}" class="h-50 align-self-end" alt="">
                    </a><br><br><small>Admin Akademik</small></center><br><br> --}}
        {{-- <div class="card text-center p-3 shadow-sm border-0 bg-white" style="border-radius: 1rem;">
                        <div class="position-relative mx-auto" style="width: 90px;">
                            <img src="{{ url('images/usernew.jpg') }}" alt="Foto Profil"
                                class="rounded-circle shadow-sm img-fluid"
                                style="width: 90px; height: 90px; object-fit: cover;">
                            <span
                                class="position-absolute bottom-0 end-0 translate-middle p-1 bg-success border border-white rounded-circle"
                                style="width: 14px; height: 14px;"></span>
                        </div>
                        <div class="mt-2">
                            <p class="mb-1 font-weight-bold" style="font-size: 14px;">
                                <a href="#" class="text-dark text-decoration-none">{{ Session::get('nama') }}</a>
                            </p>
                            <small class="text-muted" style="font-size: 12px;">Online</small>
                        </div>
                    </div> --}}
        @if (Session::get('data_complete') === false)
            {{-- Show only basic menu --}}
            <li class="{{ Route::is('home') ? 'active' : '' }}">
                <a href="{{ route('home') }}" title="Beranda">
                    <i class="fa fa-home"><span class="path1"></span><span class="path2"></span></i>
                    <span>Beranda</span>
                </a>
            </li>
            <li class="{{ Route::is('dsnprofil') ? 'active' : '' }}">
                <a href="{{ route('dsnprofil') }}" title="Profil">
                    <i class="fa fa-user"><span class="path1"></span><span class="path2"></span></i>
                    <span>Profil</span>
                </a>
            </li>
            <li class="{{ Route::is('dsneditprofil') ? 'active' : '' }}">
                <a href="{{ route('dsneditprofil') }}" title="Edit Profil">
                    <i class="fa fa-edit"><span class="path1"></span><span class="path2"></span></i>
                    <span>Edit Profil</span>
                </a>
            </li>
        @else
            {{-- Show full menu --}}
            <li class="{{ Route::is('home') ? 'active' : '' }}">
                <a href="{{ route('home') }}" title="Beranda">
                    <i class="fa fa-home"><span class="path1"></span><span class="path2"></span></i>
                    <span>Beranda</span>
                </a>
            </li>
            @if (Session::get('dosen_wali_status') == true)
                <li class="{{ Route::is('dosenacckrs') ? 'active' : '' }}">
                    <a href="{{ route('dosenacckrs') }}" title="Acc KRS">
                        <i class="fa fa-check-square-o"><span class="path1"></span><span class="path2"></span></i>
                        <span>Acc KRS</span>
                    </a>
                </li>
                <li class="{{ Route::is('dosendaftarmhs_pa') ? 'active' : '' }}">
                    <a href="{{ route('dosendaftarmhs_pa') }}" title="Mahasiswa Pembimbing Akademik">
                        <i class="fa fa-users"><span class="path1"></span><span class="path2"></span></i>
                        <span>Mahasiswa PA</span>
                    </a>
                </li>
            @endif
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-bullhorn"><span class="path1"></span><span class="path2"></span></i>
                    <span>Informasi Akademik</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ Route::is('dsnriwayat_mengajar') ? 'active' : '' }}">
                        <a href="{{ route('dsnriwayat_mengajar') }}">
                            <i class="fa fa-book"><span class="path1"></span><span class="path2"></span></i>
                            <span>Riwayat Mengajar</span>
                        </a>
                    </li>
                    <li class="{{ Route::is('makul_diampu_dosen') ? 'active' : '' }}">
                        <a href="{{ route('makul_diampu_dosen') }}" title="Makul Diampu">
                            <i class="fa fa-id-card"><span class="path1"></span><span class="path2"></span></i>
                            <span>Makul Diampu</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-file-text-o"><span class="path1"></span><span class="path2"></span></i>
                    <span>Perkuliahan</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ Route::is('berita_acara_dosen') ? 'active' : '' }}">
                        <a href="{{ route('berita_acara_dosen') }}" title="Berita Acara">
                            <i class="fa fa-window-restore"><span class="path1"></span><span class="path2"></span></i>
                            <span>Berita Acara Perkuliahan</span>
                        </a>
                    </li>
                    <li class="{{ Route::is('dsnpresensi_mhs') ? 'active' : '' }}">
                        <a href="{{ route('dsnpresensi_mhs') }}" title="Presensi Mahasiswa">
                            <i class="fa fa-table"><span class="path1"></span><span class="path2"></span></i>
                            <span>Presensi Mahasiswa</span>
                        </a>
                    </li>
                    <li class="{{ Route::is('input_nilai_khs_dosen') ? 'active' : '' }}">
                        <a href="{{ route('input_nilai_khs_dosen') }}" title="Input Nilai">
                            <i class="fa fa-bookmark"><span class="path1"></span><span class="path2"></span></i>
                            <span>Input Nilai</span>
                        </a>
                    </li>
                    <li class="{{ Route::is('dsnlap_nilai_matkul') ? 'active' : '' }}">
                        <a href="{{ route('dsnlap_nilai_matkul') }}" title="Laporan Nilai Per Mata Kuliah">
                            <i class="fa fa-file-text-o"><span class="path1"></span><span class="path2"></span></i>
                            <span>Laporan Nilai Matkul</span>
                        </a>
                    </li>
                    <li class="{{ Route::is('pengajuan_ujian_dosen') ? 'active' : '' }}">
                        <a href="{{ route('pengajuan_ujian_dosen') }}" title="Pengajuan Ujian Dosen">
                            <i class="fa fa-id-card"><span class="path1"></span><span class="path2"></span></i>
                            <span>Pengajuan Ujian</span>
                        </a>
                    </li>
                    @if (Session::get('pimpinan_prodi') == Session::get('id_dosen'))
                    <li class="{{ Route::is('dsnpengajuancutimahasiswa') ? 'active' : '' }}">
                        <a href="{{ route('dsnpengajuancutimahasiswa') }}" title="Pengajuan Cuti Mahasiswa">
                            <i class="fa fa-id-card"><span class="path1"></span><span class="path2"></span></i>
                            <span>Pengajuan Cuti</span>
                        </a>
                    </li>
                    @endif
                    {{-- <li>
                        <a href="https://docs.google.com/spreadsheets/d/1sQMdT2eKn7ohJko3g_JhI1Evk1sIpn0hW-BcjF0Rnxw/edit?usp=sharing"
                            target="_blank" title="Jadwal Ujian"><i class="fa fa-calendar"><span
                                    class="path1"></span><span class="path2"></span></i>
                            <span>Jadwal Ujian</span></a>
                    </li> --}}
                    <li class="{{ Route::is('berita_acara_ujian_dosen') ? 'active' : '' }}">
                        <a href="{{ route('berita_acara_ujian_dosen') }}" title="Berita Acara Ujian">
                            <i class="fa fa-sticky-note-o"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Berita Acara Input Nilai</span>
                        </a>
                    </li>
                    <li class="{{ Route::is('dsnkerja_praktek_mhs') ? 'active' : '' }}">
                        <a href="{{ route('dsnkerja_praktek_mhs') }}"><i class="fa fa-file-text-o">
                                <span class="path1"></span><span class="path2"></span></i>Kerja
                            Praktek</a>
                    </li>
                    <li class="{{ Route::is('dsnskripsi_mhs') ? 'active' : '' }}">
                        <a href="{{ route('dsnskripsi_mhs') }}"><i class="fa fa-file-text-o">
                                <span class="path1"></span><span class="path2"></span></i>Skripsi</a>
                    </li>
                </ul>
            </li>
            @if (Session::get('dosen_wali_status') == true)
                <li class="{{ Route::is('dsnaktivitasmahasiswa') ? 'active' : '' }}">
                    <a href="{{ route('dsnaktivitasmahasiswa') }}" title="Aktivitas Mahasiswa">
                        <i class="fa fa-users"><span class="path1"></span><span class="path2"></span></i>
                        <span>Aktivitas Mahasiswa</span>
                    </a>
                </li>
                <li class="{{ Route::is('dsnmbkmmahasiswa') ? 'active' : '' }}">
                    <a href="{{ route('dsnmbkmmahasiswa') }}" title="MBKM Mahasiswa">
                        <i class="fa fa-users"><span class="path1"></span><span class="path2"></span></i>
                        <span>MBKM Mahasiswa</span>
                    </a>
                </li>
                <!-- <li class="{{ Route::is('dsnkuesionerdosen') ? 'active' : '' }}">
                                <a href="{{ route('dsnkuesionerdosen') }}" title="Aktivitas Mahasiswa">
                                    <i class="fa fa-users"><span class="path1"></span><span class="path2"></span></i>
                                    <span>Kuesioner Penilaian</span>
                                </a>
                            </li> -->
            @endif
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-cogs"><span class="path1"></span><span class="path2"></span></i>
                    <span>Pengaturan</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ Route::is('dsngantipassword') ? 'active' : '' }}">
                        <a href="{{ route('dsngantipassword') }}"><i class="icon-Commit"><span
                                    class="path1"></span><span class="path2"></span></i>Ganti
                            Password</a>
                    </li>
                </ul>
            </li>
            <li>
                <a target="_blank"
                    href="https://docs.google.com/document/d/1sIxlOjIN8EBleDocCEg0XIWGb9PouHhv/edit?usp=sharing_eip_se_dm&rtpof=true&sd=true&ts=62ba883f"
                    title="Link Panduan Modul Dosen">
                    <i class="fa fa-question-circle"><span class="path1"></span><span class="path2"></span></i>
                    <span>Bantuan</span>
                </a>
                {{-- <a href="javascript:void(0)" id="bantuan" title="Download">
                            <i class="fa fa-question-circle"><span class="path1"></span><span
                                    class="path2"></span></i>
                            <span>Bantuan</span>
                        </a> --}}
            </li>
        @endif

    </ul>
</nav>
@section('script-advanced')
    <script type="text/javascript">
        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            $('#bantuan').on('click', function() {
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/download-bantuan",
                    method: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data) {
                        var a = document.createElement('a');
                        var url = window.URL.createObjectURL(data);
                        a.href = url;
                        a.download = 'Release_Panduan_Module_Dosen_v1.pdf';
                        document.body.append(a);
                        a.click();
                        a.remove();
                        window.URL.revokeObjectURL(url);
                    }
                });
            });
        });
    </script>
@endsection
