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
                    </div>

                    <li class="header">Daftar Menu</li> --}}

                    <li class="{{ Route::is('home') ? 'active' : '' }}">
                        <a href="{{ route('home') }}" title="Beranda">
                            <i class="fa fa-home"><span class="path1"></span>
                                <span class="path2"></span></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-bullhorn"><span class="path1"></span><span class="path2"></span></i>
                            <span>Informasi</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ Route::is('dekregistrasi') ? 'active' : '' }}">
                                <a href="{{ route('dekregistrasi') }}" title="Dosen Wali">
                                    <i class="fa fa-list-ul" aria-hidden="true"><span class="path1"></span><span
                                            class="path2"></span></i>
                                    Daftar Camaba
                                </a>
                            </li>
                            <li class="{{ Route::is('dkndaftar_mhs') ? 'active' : '' }}">
                                <a href="{{ route('dkndaftar_mhs') }}" title="Dosen Wali">
                                    <i class="fa fa-list-ul" aria-hidden="true"><span class="path1"></span><span
                                            class="path2"></span></i>
                                    Daftar Mahasiswa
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
                            <li class="{{ Route::is('dkndosenwali') ? 'active' : '' }}">
                                <a href="{{ route('dkndosenwali') }}" title="Dosen Wali">
                                    <i class="fa fa-users"><span class="path1"></span><span
                                            class="path2"></span></i>Dosen Pembimbing Akademik
                                </a>
                            </li>
                            <li class="{{ Route::is('dknhasilstudi') ? 'active' : '' }}">
                                <a href="{{ route('dknhasilstudi') }}"><i class="fa fa-check-square-o"><span
                                            class="path1"></span><span class="path2"></span></i>Kartu Hasil Studi</a>
                            </li>
                            <li class="{{ Route::is('dknmakulpenawaran') ? 'active' : '' }}">
                                <a href="{{ route('dknmakulpenawaran') }}"
                                    title="Penawaran
                                Matakuliah"><i
                                        class="fa fa-book"><span class="path1"></span><span
                                            class="path2"></span></i>Penawaran Mata Kuliah
                                </a>
                            </li>
                            <li class="{{ request()->is('akademik/krsmahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/krsmahasiswa') }}"><i class="fa fa-print"><span
                                            class="path1"></span><span class="path2"></span></i>KRS
                                    Mahasiswa</a>
                            </li>
                            <li class="{{ Route::is('dkndaftarhadirkuliah') ? 'active' : '' }}">
                                <a href="{{ route('dkndaftarhadirkuliah') }}"><i class="fa fa-file-text-o"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar
                                    Hadir Kuliah</a>
                            </li>
                            <li>
                                <a href="https://docs.google.com/spreadsheets/d/1sQMdT2eKn7ohJko3g_JhI1Evk1sIpn0hW-BcjF0Rnxw/edit?usp=sharing"
                                    target="_blank" title="Jadwal Ujian"><i class="fa fa-calendar"><span
                                            class="path1"></span><span class="path2"></span></i>Jadwal Ujian</a>
                            </li>
                            <li class="{{ Route::is('dkndaftarhadirujian') ? 'active' : '' }}">
                                <a href="{{ route('dkndaftarhadirujian') }}"><i class="fa fa-list-ul"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar
                                    Hadir Ujian</a>
                            </li>
                            <li class="{{ Route::is('dknlap_ipkmahasiswa') ? 'active' : '' }}">
                                <a href="{{ route('dknlap_ipkmahasiswa') }}"><i class="fa fa-file-text-o"><span
                                            class="path1"></span><span class="path2"></span></i>Laporan IPK
                                </a>
                            </li>
                            <li class="{{ Route::is('dkninput_nilai_khs') ? 'active' : '' }}">
                                <a href="{{ route('dkninput_nilai_khs') }}"
                                    title="Penawaran
                                Matakuliah"><i
                                        class="fa fa-book"><span class="path1"></span><span
                                            class="path2"></span></i>Input Nilai
                                </a>
                            </li>
                            <li class="{{ Route::is('dknlap_nilai_matkul') ? 'active' : '' }}">
                                <a href="{{ route('dknlap_nilai_matkul') }}"><i class="fa fa-file-text-o"><span
                                            class="path1"></span><span class="path2"></span></i>Laporan Nilai Matkul</a>
                            </li>
                            <li class="{{ Route::is('dkntranskrip_nilai') ? 'active' : '' }}">
                                <a href="{{ route('dkntranskrip_nilai') }}"><i class="fa fa-file-text-o"><span
                                            class="path1"></span><span class="path2"></span></i>Transkrip Nilai</a>
                            </li>
                            <li class="{{ Route::is('dkntranskripakademik') ? 'active' : '' }}">
                                <a href="{{ route('dkntranskripakademik') }}"><i class="fa fa-file-text-o"><span
                                            class="path1"></span><span class="path2"></span></i>Transkrip Akademik</a>
                            </li>
                            <li class="{{ Route::is('dknaktivitas_mahasiswa') ? 'active' : '' }}">
                                <a href="{{ route('dknaktivitas_mahasiswa') }}" title="Validasi Aktivitas Mhs"><i
                                        class="fa fa-book"><span class="path1"></span><span
                                            class="path2"></span></i>Aktivitas Mahasiswa
                                </a>
                            </li>
                            <li class="{{ Route::is('dknpengajuancutimahasiswa') ? 'active' : '' }}">
                                <a href="{{ route('dknpengajuancutimahasiswa') }}" title="Validasi Pengajuan Cuti Mhs"><i
                                        class="fa fa-book"><span class="path1"></span><span
                                            class="path2"></span></i>Pengajuan Cuti Mahasiswa
                                </a>
                            </li>
                            <!-- <li class="{{ Route::is('dknmbkm_mahasiswa') ? 'active' : '' }}">
                                <a href="{{ route('dknmbkm_mahasiswa') }}"
                                    title="Validasi MBKM Mhs"><i class="fa fa-book"><span
                                            class="path1"></span><span class="path2"></span></i>
                                    <span>Validasi MBKM Mhs</span>
                                </a>
                            </li>
                            <li class="{{ Route::is('dknkerja_praktek') ? 'active' : '' }}">
                                <a href="{{ route('dknkerja_praktek') }}"><i class="fa fa-file-text-o"><span
                                            class="path1"></span><span class="path2"></span></i>Kerja Praktek (KP)</a>
                            </li>
                            <li class="{{ Route::is('dknskripsi') ? 'active' : '' }}">
                                <a href="{{ route('dknskripsi') }}"><i class="fa fa-file-text-o"><span
                                            class="path1"></span><span class="path2"></span></i>Skripsi</a>
                            </li> -->
                        </ul>
                    </li>
                    {{-- <li>
                        <a href="https://bit.ly/ruangup45" target="_blank" title="Ruangan Kelas"><i
                                class="fa fa-building"><span class="path1"></span><span class="path2"></span></i>
                            Ruangan Kelas</a>
                    </li> --}}
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-cogs"><span class="path1"></span><span class="path2"></span></i>
                            <span>Pengaturan</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ Route::is('dkngantipassword') ? 'active' : '' }}">
                                <a href="{{ route('dkngantipassword') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Ganti
                                    Password</a>
                            </li>
                        </ul>
                    </li>
                </ul>
