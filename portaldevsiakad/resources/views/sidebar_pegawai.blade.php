<nav class="main-nav" role="navigation">
    <!-- Mobile menu toggle button (hamburger/x icon) -->
    <input id="main-menu-state" type="checkbox" />
    <label class="main-menu-btn" for="main-menu-state">
        <span class="main-menu-btn-icon"></span> Toggle main menu visibility
    </label>
    <!-- sidebar-->
    {{-- <section class="sidebar position-relative">
        <div class="multinav">
            <div class="multinav-scroll" style="height: 100%;"> --}}
    @if (Session::get('jabatan') == 'Super Admin')
        @include('menu_superadmin')
    @elseif(Session::get('jabatan') == 'Akademik')
        @include('menu_superadmin')
    @elseif (Session::get('jabatan') == 'Dekanat')
        @include('menu_dekanat')
    @elseif (Session::get('jabatan') == 'Prodi')
        @include('menu_prodi')
    @elseif (Session::get('jabatan') == 'Penerimaan Mahasiswa Baru')
        @include('menu_pmb')
    @endif
    {{-- </div>
        </div>
    </section> --}}
    {{-- <div class="sidebar-footer">

        <a href="javascript:void(0)" class="link" data-toggle="tooltip" title="" data-original-title="Keluar"><span
                class="icon-Lock-overturning"><span class="path1"></span><span class="path2"></span></span></a>
    </div> --}}
</nav>
