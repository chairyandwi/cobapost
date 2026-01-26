                <!-- sidebar menu-->
                <ul class="sidebar-menu" data-widget="tree"><br><br>
                    <div class="card text-center p-3 shadow-sm border-0 bg-white" style="border-radius: 1rem;">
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

                    <li class="header">Daftar Menu</li>
                    <li class="{{ Route::is('home') ? 'active' : '' }}">
                        <a href="{{ route('home') }}" title="Beranda">
                            <i class="fa fa-home"><span class="path1"></span>
                                <span class="path2"></span></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="{{ Route::is('aktambahcalonmhs') ? 'active' : '' }}"><a
                            href="{{ route('aktambahcalonmhs') }}"><i class="icon-Commit"><span
                                    class="path1"></span><span class="path2"></span></i>Tambah
                            Calon
                            Mahasiswa</a></li>
                    <li class="{{ Route::is('daftarmaba') ? 'active' : '' }}">
                        <a href="{{ route('daftarmaba') }}"><i class="icon-Commit"><span class="path1"></span><span
                                    class="path2"></span></i>Daftar
                            Calon Mahasiswa</a>
                    </li>
                    <li class="{{ Route::is('akregistrasipmb') ? 'active' : '' }}">
                        <a href="{{ route('akregistrasipmb') }}"><i class="icon-Commit"><span
                                    class="path1"></span><span class="path2"></span></i>
                            Registrasi Mahasiswa</a>
                    </li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-cogs"><span class="path1"></span><span class="path2"></span></i>
                            <span>Pengaturan</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->is('akademik/gantipassword') ? 'active' : '' }}">
                                <a href="{{ url('akademik/gantipassword') }}"><i class="icon-Commit"><span
                                            class="path1"></span><span class="path2"></span></i>Ganti Password</a>
                            </li>
                        </ul>
                    </li>
                </ul>
