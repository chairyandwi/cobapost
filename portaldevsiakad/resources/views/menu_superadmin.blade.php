                <!-- sidebar menu-->
                <ul id="main-menu" class="sm sm-blue">
                    {{-- <div class="card text-center p-3 shadow-sm border-0 bg-white" style="border-radius: 1rem;">
                        <div class="position-relative mx-auto" style="width: 40px;">
                            <img src="{{ url('images/usernew.jpg') }}" alt="Foto Profil"
                                class="rounded-circle shadow-sm img-fluid"
                                style="width: 40px; height: 40px; object-fit: cover;">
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

                    {{-- <li class="header">Daftar Menu</li> --}}
                    <li class="treeview">
                        <a href="{{ route('home') }}" title="Beranda">
                            <i class="fa fa-home"><span class="path1"></span>
                                <span class="path2"></span></i>
                            Beranda
                        </a>
                    </li>

                    {{-- @if (Session::get('jabatan') != 'Akademik') --}}

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-address-card"><span class="path1"></span><span class="path2"></span></i>
                            <span>Mahasiswa</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ Route::is('aktambahcalonmhs') ? 'active' : '' }}"><a
                                    href="{{ route('aktambahcalonmhs') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Tambah
                                    Mahasiswa Baru</a></li>
                            <li class="{{ Route::is('daftarmaba') ? 'active' : '' }}">
                                <a href="{{ route('daftarmaba') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Mahasiswa Baru</a>
                            <li class="{{ request()->is('akademik/mahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/mahasiswa') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar
                                    Mahasiswa</a>
                            </li>
                            <li class="{{ request()->is('akademik/registrasi') ? 'active' : '' }}">
                                <a href="{{ url('akademik/registrasi') }}" title="Registrasi">
                                    <i class="icon-Commit"><span class="path1"></span><span
                                            class="path2"></span></i>Registrasi
                                </a>
                            </li>

                            <li class="{{ request()->is('akademik/herregistrasi') ? 'active' : '' }}">
                                <a href="{{ url('akademik/herregistrasi') }}" title="Her Registrasi"><i
                                        class="icon-Commit"><span class="path1"></span><span
                                            class="path2"></span></i>Her
                                    Registrasi</a>
                            </li>
                            <li class="{{ Route::is('datamenurpl') ? 'active' : '' }}">
                                <a href="{{ route('datamenurpl') }}"><i class="icon-Commit">
                                        <span class="path1"></span><span class="path2"></span></i>RPL Camaba</a>
                            </li>
                            <li class="{{ Route::is('datamenurplmhs') ? 'active' : '' }}">
                                <a href="{{ route('datamenurplmhs') }}"><i class="icon-Commit">
                                        <span class="path1"></span><span class="path2"></span></i>RPL Mahasiswa</a>
                            </li>
                            <li class="{{ request()->is('akademik/validasi-mahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/validasi-mahasiswa') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Validasi
                                </a>
                            </li>
                            <li class="{{ request()->is('akademik/passwordmahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/passwordmahasiswa') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Password
                                    Mahasiswa</a>
                            </li>

                            {{-- <li class="{{ request()->is('akademik/nilaimahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/nilaimahasiswa') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span
                                            class="path2"></span></i>Input Nilai Mahasiswa</a>
                            </li> --}}
                            <li class="{{ request()->is('akademik/mahasiswalulusan') ? 'active' : '' }}"><a
                                    href="{{ url('akademik/mahasiswalulusan') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Mahasiswa
                                    Lulus</a>
                            </li>
                            <!-- <li class="{{ request()->is('akademik/aktivitas-akademik') ? 'active' : '' }}"><a
                                    href="{{ url('akademik/aktivitas-akademik') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Aktivitas Akademik</a>
                            </li> -->
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"><span class="path1"></span><span class="path2"></span></i>
                            <span>Dosen</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->is('akademik/dosen') ? 'active' : '' }}">
                                <a href="{{ url('akademik/dosen') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar
                                    Dosen</a>
                            </li>
                            <li class="{{ request()->is('akademik/passworddosen') ? 'active' : '' }}">
                                <a href="{{ url('akademik/passworddosen') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Password
                                    Dosen</a>
                            </li>
                            <li class="{{ Route::is('dkndosenwali') ? 'active' : '' }}">
                                <a href="{{ route('dkndosenwali') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Dosen
                                    Wali</a>
                            </li>
                            <li class="{{ request()->is('akademik/beban-sks-dosen') ? 'active' : '' }}">
                                <a href="{{ url('akademik/beban-sks-dosen') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Beban SKS
                                    Dosen</a>
                            </li>

                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-bullhorn"><span class="path1"></span><span class="path2"></span></i>
                            <span>Informasi Akademik</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->is('akademik/tahunajaran') ? 'active' : '' }}">
                                <a href="{{ url('akademik/tahunajaran') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Tahun
                                    Akademik</a>
                            </li>
                            <li class="{{ request()->is('akademik/kalenderakademik') ? 'active' : '' }}">
                                <a href="{{ url('akademik/kalenderakademik') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Kalender
                                    Akademik</a>
                            </li>
                            <li class="{{ request()->is('akademik/kegiatanakademik') ? 'active' : '' }}">
                                <a href="{{ url('akademik/kegiatanakademik') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Kegiatan
                                    Akademik</a>
                            </li>
                            <li class="{{ request()->is('akademik/fakultas') ? 'active' : '' }}">
                                <a href="{{ url('akademik/fakultas') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Fakultas</a>
                            </li>
                            <li class="{{ request()->is('akademik/programstudi') ? 'active' : '' }}">
                                <a href="{{ url('akademik/programstudi') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Program
                                    Studi</a>
                            </li>
                            <li class="treeview">
                                <a href="#">
                                    <i class="fa fa-pencil-square-o"><span class="path1"></span><span class="path2"></span></i>Aturan

                                </a>
                                <ul class="treeview-menu">
                                    <li class="{{ request()->is('akademik/aturankuesioner') ? 'active' : '' }}">
                                        <a href="{{ url('akademik/aturankuesioner') }}"><i class="fa fa-file-text-o"><span
                                                    class="path1"></span><span class="path2"></span></i>Aturan Kuesioner
                                        </a>
                                    </li>
                                    <li class="{{ request()->is('akademik/aturaninputnilai') ? 'active' : '' }}">
                                        <a href="{{ url('akademik/aturaninputnilai') }}"><i class="fa fa-file-text-o"><span
                                                    class="path1"></span><span class="path2"></span></i>Aturan Input Nilai
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-book"><span class="path1"></span><span class="path2"></span></i>
                            <span>Matakuliah</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->is('akademik/kurikulum') ? 'active' : '' }}">
                                <a href="{{ url('akademik/kurikulum') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Kurikulum</a>
                            </li>
                            <li class="{{ request()->is('akademik/matakuliah') ? 'active' : '' }}">
                                <a href="{{ url('akademik/matakuliah') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar Mata
                                    Kuliah</a>
                            </li>
                            <li class="{{ Route::is('akmakulprasyarat') ? 'active' : '' }}">
                                <a href="{{ route('akmakulprasyarat') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Mata Kuliah
                                    Prasyarat</a>
                            </li>
                            <li class="{{ Route::is('akmakulkonversi') ? 'active' : '' }}">
                                <a href="{{ route('akmakulkonversi') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Mata Kuliah
                                    Konversi</a>
                            </li>
                            <li class="{{ Route::is('akkonversi_krs_transkrip') ? 'active' : '' }}">
                                <a href="{{ route('akkonversi_krs_transkrip') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Konversi KRS
                                    &amp; Transkrip</a>
                            </li>
                            <li class="{{ Route::is('akmakulpenawaran') ? 'active' : '' }}"><a
                                    href="{{ route('akmakulpenawaran') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Penawaran
                                    Mata Kuliah</a>
                            </li>
                            <!-- <li class="{{ Route::is('akinputnilaikhs') ? 'active' : '' }}"><a
                                        href="{{ route('akinputnilaikhs') }}"><i class="icon-Commit"><span
                                                class="path1"></span><span class="path2"></span></i>Input
                                        Nilai KHS</a></li> -->
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-file-text-o"><span class="path1"></span><span class="path2"></span></i>
                            <span>Perkuliahan</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->is('akademik/daftarhadirkuliah') ? 'active' : '' }}">
                                <a href="{{ url('akademik/daftarhadirkuliah') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar Hadir
                                    Kuliah</a>
                            </li>
                            <li class="{{ request()->is('akademik/aktivitas_mahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/aktivitas_mahasiswa') }}" title="Aktivitas Mahasiswa"><i
                                        class="icon-Commit"><span class="path1"></span><span
                                            class="path2"></span></i>Aktivitas
                                    Mahasiswa</a>
                            </li>
                            <li class="{{ request()->is('akademik/mbkm_mahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/mbkm_mahasiswa') }}" title="Aktivitas Mahasiswa"><i
                                        class="icon-Commit"><span class="path1"></span><span
                                            class="path2"></span></i>MBKM</a>
                            </li>
                            <li class="{{ request()->is('akademik/krsmahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/krsmahasiswa') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Kartu
                                    Rencana
                                    Studi</a>
                            </li>
                            <li class="{{ request()->is('akademik/hasilstudi') ? 'active' : '' }}">
                                <a href="{{ url('akademik/hasilstudi') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Kartu Hasil
                                    Studi</a>
                            </li>
                            <li class="{{ Route::is('input_nilai_khs_akademik') ? 'active' : '' }}">
                                <a href="{{ route('input_nilai_khs_akademik') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Input Nilai
                                    Studi</a>
                            </li>
                            <li class="{{ request()->is('akademik/nilai-matakuliah-mhs') ? 'active' : '' }}">
                                <a href="{{ url('akademik/nilai-matakuliah-mhs') }}" title="Her Registrasi"><i
                                        class="icon-Commit"><span class="path1"></span><span
                                            class="path2"></span></i>Nilai
                                    Perkuliahan</a>
                            </li>
                            <li class="{{ Route::is('akdaftardosen') ? 'active' : '' }}">
                                <a href="{{ route('akdaftardosen') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Berita Acara
                                    Perkuliahan</a>
                            </li>
                            <li class="{{ Route::is('kerja_praktek') ? 'active' : '' }}">
                                <a href="{{ route('kerja_praktek') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Kerja
                                    Praktek
                                    (KP)</a>
                            </li>
                            <li class="{{ Route::is('skripsi') ? 'active' : '' }}">
                                <a href="{{ route('skripsi') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Skripsi</a>
                            </li>
                            <li class="{{ Route::is('admpengajuancutimahasiswa') ? 'active' : '' }}">
                                <a href="{{ route('admpengajuancutimahasiswa') }}" title="Validasi Pengajuan Cuti Mhs"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Pengajuan Cuti Mahasiswa
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-database"><span class="path1"></span><span class="path2"></span></i>
                            <span>Ujian</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ Route::is('akpengajuan_ujian_dosen') ? 'active' : '' }}">
                                <a href="{{ route('akpengajuan_ujian_dosen') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Pengajuan
                                    Ujian</a>
                            </li>
                            <li class="{{ Route::is('akdaftardosen_ba_ujian') ? 'active' : '' }}">
                                <a href="{{ route('akdaftardosen_ba_ujian') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Berita Acara
                                    Ujian</a>
                            </li>
                            <li class="{{ request()->is('akademik/kartuujian') ? 'active' : '' }}">
                                <a href="{{ url('akademik/kartuujian') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Kartu
                                    Ujian</a>
                            </li>
                            <li class="{{ request()->is('akademik/daftarhadirujian') ? 'active' : '' }}">
                                <a href="{{ url('akademik/daftarhadirujian') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar Hadir
                                    Ujian</a>
                            </li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-file-text-o"><span class="path1"></span><span class="path2"></span></i>
                            <span>Ijazah/Transkrip</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ Route::is('akpenomoranijazah') ? 'active' : '' }}">
                                <a href="{{ route('akpenomoranijazah') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Ijazah</a>
                            </li>
                            <li class="{{ request()->is('akademik/transkipnilai') ? 'active' : '' }}">
                                <a href="{{ url('akademik/transkipnilai') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Transkip
                                    Nilai</a>
                            </li>
                            <li class="{{ request()->is('akademik/transkipakademik') ? 'active' : '' }}">
                                <a href="{{ url('akademik/transkipakademik') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Transkip
                                    Akademik</a>
                            </li>
                            <!-- <li class="{{ Route::is('akpenomoranyudisium') ? 'active' : '' }}">
                                    <a href="{{ route('akpenomoranyudisium') }}"><i class="icon-Commit"><span
                                                class="path1"></span><span class="path2"></span></i>Penomoran
                                        Yudisium</a>
                                </li> -->
                            <li class="{{ Route::is('akpenomorantranskrip') ? 'active' : '' }}">
                                <a href="{{ route('akpenomorantranskrip') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Penomoran
                                    Transkrip</a>
                            </li>
                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-file-text-o"><span class="path1"></span><span class="path2"></span></i>
                            <span>Yudisium/Wisuda</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->is('akademik/periode-yudisium') ? 'active' : '' }}">
                                <a href="{{ url('akademik/periode-yudisium') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Periode
                                    Yudisium</a>
                            </li>

                            <li class="{{ Route::is('akdaftaryudisium') ? 'active' : '' }}">
                                <a href="{{ route('akdaftaryudisium') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Data
                                    Yudisium</a>
                            </li>

                        </ul>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"><span class="path1"></span><span class="path2"></span></i>
                            <span>Kuesioner</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ Route::is('akdatakuesionerdosen') ? 'active' : '' }}"><a
                                    href="{{ route('akdatakuesionerdosen') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar
                                    Kuesioner
                                    Dosen</a></li>
                            <li class="{{ Route::is('akdatakuesioneruniv') ? 'active' : '' }}">
                                <a href="{{ route('akdatakuesioneruniv') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Daftar
                                    Kuesioner
                                    Univ</a>
                            </li>
                            <li class="{{ request()->is('akademik/pertanyaan-dosen') ? 'active' : '' }}">
                                <a href="{{ url('akademik/pertanyaan-dosen') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>
                                    Pertanyaan Kuesioner Dosen</a>
                            </li>
                            <li class="{{ request()->is('akademik/pertanyaan-univ') ? 'active' : '' }}">
                                <a href="{{ url('akademik/pertanyaan-univ') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>
                                    Pertanyaan Kuesioner Univ</a>
                            </li>
                        </ul>
                    </li>
                    {{-- @endif --}}

                    <!-- <li class="{{ request()->is('akademik/validasi-herregistrasi') ? 'active' : '' }}">
                        <a href="{{ url('akademik/validasi-herregistrasi') }}" title="Her Registrasi"><i
                                class="fa fa-user-plus"><span class="path1"></span><span
                                    class="path2"></span></i><span> Validasi Her
                                Registrasi</span></a>
                    </li> -->

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-file-text-o"><span class="path1"></span><span class="path2"></span></i>
                            <span>Laporan</span>

                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ Route::is('rekap_ba_dosen') ? 'active' : '' }}">
                                <a href="{{ route('rekap_ba_dosen') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Berita
                                    Acara</a>
                            </li>
                            <li class="{{ request()->is('akademik/krsmahasiswa') ? 'active' : '' }}">
                                <a href="{{ url('akademik/krsmahasiswa') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>KRS
                                    Mahasiswa</a>
                            </li>
                            <li class="{{ Route::is('lap_ipkmahasiswa') ? 'active' : '' }}">
                                <a href="{{ route('lap_ipkmahasiswa') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>IPK
                                    Mahasiswa</a>
                            </li>
                            <li class="{{ Route::is('lap_nilai_matkul') ? 'active' : '' }}">
                                <a href="{{ route('lap_nilai_matkul') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Nilai Per Mata Kuliah</a>
                            </li>
                            <li class="{{ Route::is('lap_herregistrasi') ? 'active' : '' }}">
                                <a href="{{ route('lap_herregistrasi') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Her
                                    Registrasi
                                    Mahasiswa</a>
                            </li>
                            <li class="{{ Route::is('kewarganegaraan') ? 'active' : '' }}"><a
                                    href="{{ route('kewarganegaraan') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Kewarganegaraan</a>
                            </li>
                            <li class="{{ Route::is('dispensasi') ? 'active' : '' }}">
                                <a href="{{ route('dispensasi') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Dispensasi</a>
                            </li>

                        </ul>
                    </li>

                    @if (Session::get('impersonating'))
                        <li class="treeview">
                            <a href="javascript:void(0)">
                                <form class="form-stop-impersonate d-inline" method="POST"
                                    action="{{ route('admin.impersonate.stop') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Kembali ke Admin
                                    </button>
                                </form>
                            </a>
                        </li>
                    @elseif (Session::get('tipe') == 'Pegawai' && in_array(Session::get('jabatan'), ['Super Admin', 'Akademik', 'Administrator']))
                        <li class="treeview">
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#modal_impersonate">
                                <i class="fa fa-user-secret"><span class="path1"></span><span class="path2"></span></i>
                                <span>Login As</span>
                            </a>
                        </li>
                    @endif
