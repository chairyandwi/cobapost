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
                            <img src="{{ url('images/student.png') }}" class="h-50 align-self-end" alt="">
                        </a><br><br><small>Mahasiswa</small></center><br><br> --}}

        {{-- <div class="media-list media-list-hover">
            <div class="media flex-column align-items-center text-center p-3 border rounded shadow-sm bg-white">
                <a class="avatar avatar-lg status-success mb-2" href="#">
                    @if (Session::get('gender') == 'L')
                        <img src="{{ url('images/svg-icon/color-svg/st-4.svg') }}" alt="pp" class="rounded-circle"
                            style="width: 70px;">
                    @else
                        <img src="{{ url('images/svg-icon/color-svg/st-3.svg') }}" alt="pp" class="rounded-circle"
                            style="width: 70px;">
                    @endif
                </a>
                <div class="media-body">
                    <p class="mb-1 fw-bold" style="font-size: 14px;">{{ Session::get('nama') }}</p>
                    <p class="mb-2 text-muted" style="font-size: 12px;">({{ Session::get('username') }})</p>
                    <p class="text-muted mb-0" style="font-size: 12px;">
                        Informasi Dosen Wali:<br>
                        <strong>{{ Session::get('dosenwali') }}</strong><br>
                        <small>({{ Session::get('nowali') }})</small>
                    </p>
                </div>
            </div>
        </div> --}}




        <li class="{{ Route::is('home') ? 'active' : '' }}">
            <a href="{{ route('home') }}"><i class="fa fa-home"><span class="path1"></span><span
                        class="path2"></span></i>
                <span>Beranda</span></a>
        </li>
        <li class="treeview">
            <a href="#">
                <i class="fa fa-pencil-square-o"><span class="path1"></span><span
                        class="path2"></span></i><span>Akademik</span>

            </a>
            <ul class="treeview-menu">
                <li class="{{ Route::is('presensikuliah') ? 'active' : '' }}">
                    <a href="{{ route('presensikuliah') }}"><i class="fa fa-calendar-check-o"><span
                                class="path1"></span><span class="path2"></span></i>Presensi Kuliah</a>
                </li>
                <li class="{{ Route::is('jadwalkuliah') ? 'active' : '' }}">
                    <a href="{{ route('jadwalkuliah') }}"><i class="fa fa-calendar"><span class="path1"></span><span
                                class="path2"></span></i>Jadwal Kuliah</a>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-pencil-square-o"><span class="path1"></span><span class="path2"></span></i>KRS

                    </a>
                    <ul class="treeview-menu">
                        <li class="{{ Route::is('mhskrs') ? 'active' : '' }}">
                            <a href="{{ route('mhskrs') }}"><i class="icon-Commit"><span class="path1"></span><span
                                        class="path2"></span></i>Ambil KRS </a>
                        </li>
                        <li class="{{ Route::is('mhsprakrs') ? 'active' : '' }}">
                            <a href="{{ route('mhsprakrs') }}"><i class="icon-Commit"><span
                                        class="path1"></span><span class="path2"></span></i>PRA KRS</a>
                        </li>
                        <li class="{{ Route::is('mhsrevisikrs') ? 'active' : '' }}">
                            <a href="{{ route('mhsrevisikrs') }}"><i class="icon-Commit"><span
                                        class="path1"></span><span class="path2"></span></i>Revisi KRS</a>
                        </li>
                    </ul>
                </li>
                <li class="{{ Route::is('mhskhs') ? 'active' : '' }}">
                    <a href="{{ route('mhskhs') }}"><i class="fa fa-id-card-o"><span class="path1"></span><span
                                class="path2"></span></i>KHS</a>
                </li>
                <li class="{{ Route::is('jadwalujian') ? 'active' : '' }}">
                    <a href="{{ route('jadwalujian') }}"><i class="fa fa-calendar"><span class="path1"></span><span
                                class="path2"></span></i>Jadwal Ujian</a>
                </li>
                <li class="{{ Route::is('mhskartuujian') ? 'active' : '' }}">
                    <a href="{{ route('mhskartuujian') }}"><i class="fa fa-address-card-o"><span
                                class="path1"></span><span class="path2"></span></i>Kartu Ujian</a>
                </li>
                <li class="treeview">
                    <a href="#">
                        <i class="fa fa-pencil-square-o"><span class="path1"></span><span
                                class="path2"></span></i>Pengajuan

                    </a>
                    <ul class="treeview-menu">
                        <li class="{{ Route::is('mhsaktivitasmahasiswa') ? 'active' : '' }}">
                            <a href="{{ route('mhsaktivitasmahasiswa') }}"><i class="fa fa-file-text-o"><span
                                        class="path1"></span><span class="path2"></span></i>Aktivitas Mahasiswa
                            </a>
                        </li>
                        <li class="{{ Route::is('mhsmbkmmahasiswa') ? 'active' : '' }}">
                            <a href="{{ route('mhsmbkmmahasiswa') }}"><i class="fa fa-file-text-o"><span
                                        class="path1"></span><span class="path2"></span></i>MBKM Mahasiswa
                            </a>
                        </li>
                        {{-- <li class="{{ Route::is('mhscutimahasiswa') ? 'active' : '' }}">
                            <a href="{{ route('mhscutimahasiswa') }}"><i class="fa fa-file-text-o"><span
                                        class="path1"></span><span class="path2"></span></i>Cuti Mahasiswa
                            </a>
                        </li> --}}
                    </ul>
                </li>
                <li class="{{ Route::is('mhspengajuankerjapraktek') ? 'active' : '' }}">
                    <a href="{{ route('mhspengajuankerjapraktek') }}"><i class="fa fa-file-text-o"><span
                                class="path1"></span><span class="path2"></span></i>KERJA PRAKTEK</a>
                </li>
                <li class="{{ Route::is('mhspengajuanskripsi') ? 'active' : '' }}">
                    <a href="{{ route('mhspengajuanskripsi') }}"><i class="fa fa-file-text-o"><span
                                class="path1"></span><span class="path2"></span></i>SKRIPSI</a>
                </li>
                <li class="{{ Route::is('mhstranskripnilai') ? 'active' : '' }}">
                    <a href="{{ route('mhstranskripnilai') }}"><i class="fa fa-file-text-o"><span
                                class="path1"></span><span class="path2"></span></i>Transkrip
                    </a>
                </li>

                <li class="{{ Route::is('mhskonversirpl') ? 'active' : '' }}">
                    <a href="{{ route('mhskonversirpl') }}"><i class="fa fa-random"><span
                                class="path1"></span><span class="path2"></span></i>Konversi RPL
                    </a>
                </li>
                <li class="{{ Route::is('mhsdraftijazahtranskrip') ? 'active' : '' }}">
                    <a href="{{ route('mhsdraftijazahtranskrip') }}"><i class="fa fa-print"><span
                                class="path1"></span><span class="path2"></span></i>Draft Ijazah & Transkrip
                    </a>
                </li>
            </ul>
        </li>
        <li class="treeview">
            <a href="#">
                <i class="fa fa-money"><span class="path1"></span><span
                        class="path2"></span></i><span>Keuangan</span>

            </a>
            <ul class="treeview-menu">
                <li class="{{ Route::is('statuspembayaran') ? 'active' : '' }}">
                    <a href="{{ route('statuspembayaran') }}"><i class="fa fa-money"><span
                                class="path1"></span><span class="path2"></span></i>
                        <span>Status Pembayaran</span>
                    </a>
                </li>
            </ul>
        </li>

        <li class="treeview">
            <a href="#">
                <i class="fa fa-list-alt"><span class="path1"></span><span
                        class="path2"></span></i><span>Kuesioner</span>

            </a>
            <ul class="treeview-menu">
                <li class="{{ Route::is('mhskuesionerpenilaiandosen') ? 'active' : '' }}">
                    <a href="{{ route('mhskuesionerpenilaiandosen') }}"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>Dosen</a>
                </li>
                <li class="{{ Route::is('mhskuesionerpenilaianuniv') ? 'active' : '' }}">
                    <a href="{{ route('mhskuesionerpenilaianuniv') }}"><i class="icon-Commit"><span
                                class="path1"></span><span class="path2"></span></i>Universitas</a>
                </li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)" id="bantuan_mhs" title="Download Bantuan Modul Mahasiswa">
                <i class="fa fa-question-circle"><span class="path1"></span><span class="path2"></span></i>
                <span>Bantuan</span>
            </a>
        </li>
    </ul>
</nav>
@section('script-advanced')
    <script type="text/javascript">
        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            $('#bantuan_mhs').on('click', function() {
                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/download-bantuan-mhs",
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
                        a.download = 'Release_Panduan_Module_Mahasiswa_v1.pdf';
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
