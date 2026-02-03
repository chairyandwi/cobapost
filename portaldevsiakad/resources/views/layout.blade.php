<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SIAKAD UP 45">
    <meta name="author" content="Labkom UP45">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ url('imageup45/logo_up.png') }}">

    <title>{{ $title }}</title>

    <!-- Vendors Style-->
    <link rel="stylesheet" href="{{ url('css/vendors_css.css') }}">

    <link rel="stylesheet" href="{{ url('css/horizontal-menu.css') }}">

    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}

    <!-- Style-->
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <link rel="stylesheet" href="{{ url('css/skin_color.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ url('assets/vendor_components/bootstrap-duallistbox-4/dist/bootstrap-duallistbox.css') }}">
    <link rel="stylesheet" href="{{ url('assets/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.css') }}">

    <style>
        .theme-primary.light-skin .sidebar-menu>li.active {
            background-color: rgba(0, 82, 204, 0);
            /* color: #0052cc; */
            border-left: 5px solid #00baff;
        }

        .swal-popup {
            font-size: 0.5rem !important;
            /* width:400px !important;
            height:300px !important; */
        }

        table.dataTable tr th.select-checkbox.selected::after {
            content: "✔";
            margin-top: -11px;
            margin-left: -4px;
            text-align: center;
            text-shadow: rgb(176, 190, 217) 1px 1px, rgb(176, 190, 217) -1px -1px, rgb(176, 190, 217) 1px -1px, rgb(176, 190, 217) -1px 1px;
        }

        table.dataTable tbody th,
        table.dataTable tbody td {
            padding: 4px 10px;
            /* e.g. change 8x to 4px here */
        }

        .page-title {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .main-header {
            background: linear-gradient(to right, #e9edfb, #1170f5) !important;
            /* gradasi biru ke hijau */
            /* gradasi biru ke hijau */
            color: white;
            /* warna teks */
            padding: 20px 30px;
            /* jarak dalam */
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            /* bayangan lembut */
            border-bottom: 3px solid #2C9AB7;
            /* garis bawah sebagai aksen */
        }

        .logo-box {
            background: none !important;
        }

        /* Style dasar tombol user */
        .user-toggle {
            background-color: #f83333;
            padding: 20px 30px;
            border-radius: 15px;
            color: white;
            font-weight: 500;
            max-width: 200vw;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        /* Nama dan role di dalam tombol */
        .user-name,
        .user-role {
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-toggle-mini {
            background-color: #f83333;
            color: white;
            padding: 8px 12px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            font-size: 16px;
        }
        .list-presensi div {
            padding: 2px 0;
        }
        .list-presensi strong {
            width: 120px;
            display: inline-block;
        }

    </style>

    @yield('css')

</head>

<body class="layout-top-nav light-skin theme-primary">

    <div class="wrapper">
        <div id="loader"></div>

        <header class="main-header">
            <div class="inside-header">
                <!-- Logo -->
                {{-- <a href="#"
                    class="waves-effect waves-light nav-link d-none d-md-inline-block mx-10 push-btn bg-transparent"
                    data-toggle="push-menu" role="button">
                    <span class="icon-Align-right"><span class="path1"></span><span class="path2"></span><span
                            class="path3"></span></span>
                </a> --}}

                <div class="d-flex align-items-center logo-box justify-content-start">
                    <a href="index.html" class="logo">
                        <!-- logo-->
                        <div class="logo-lg">
                            <span class="light-logo"><img src="{{ url('imageup45/UP_45.png') }}" alt="logo"
                                    style="width:100px"></span>
                            <span class="dark-logo"><img src="{{ url('imageup45/UP_45.png') }}" alt="logo"
                                    style="width:100px"></span>
                        </div>
                    </a>
                </div>
            </div>
            <!-- Header Navbar -->
            <nav class="navbar navbar-static-top">
                <!-- Sidebar toggle button-->
                <div class="app-menu">
                    {{-- <ul class="header-megamenu nav">
                        <li class="btn-group nav-item d-md-none">
                            <a href="#" class="waves-effect waves-light nav-link push-btn" data-toggle="push-menu"
                                role="button">
                                <span class="icon-Align-left"><span class="path1"></span><span
                                        class="path2"></span><span class="path3"></span></span>
                            </a>
                        </li>

                    </ul> --}}
                </div>

                <div class="navbar-custom-menu r-side">
                    <ul class="nav navbar-nav">
                        @php
                            $tipe_login = strtolower(trim(Session::get('tipe') ?? ''));
                            $kode_group = (int) (Session::get('kode_group') ?? 0);
                            $is_superadmin = $kode_group === 1;
                        @endphp
                        @if ($tipe_login == 'pegawai' || $tipe_login == 'dosen')
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modal-right" title="Setting"
                                    class="waves-effect waves-light dropdown-toggle">
                                    <i class="icon-Settings"><span class="path1"></span><span
                                            class="path2"></span></i>
                                </a>
                            </li>
                        @endif
                        <!-- User Info Dropdown -->
                        <li class="nav-item dropdown user user-menu d-none d-sm-flex" style="margin-right: 10px;">
                            <div class="dropdown">
                                <a class="d-flex align-items-center dropdown-toggle user-toggle" href="#"
                                    id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-User mr-2" style="font-size: 18px;"></i>
                                    <div class="d-flex flex-column align-items-start text-truncate">
                                        <span class="user-name text-truncate">{{ Session::get('nama') }}</span>
                                        <small class="user-role text-truncate">{{ Session::get('tipe') }}</small>
                                        @if (Session::get('impersonating'))
                                            <small class="badge badge-danger mt-1">IMPERSONASI</small>
                                        @endif
                                    </div>
                                    <i class="ml-2 fa fa-chevron-down"></i>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right mt-2" aria-labelledby="userDropdown">
                                    @if (Session::get('tipe') == 'Mahasiswa')
                                        <a class="dropdown-item" href="{{ route('mhsprofil') }}"><i
                                                class="ti-user text-muted mr-2"></i> Profil</a>
                                        <a class="dropdown-item" href="{{ route('mhseditprofil') }}"><i
                                                class="ti-user text-muted mr-2"></i> Edit Profil</a>
                                        <a class="dropdown-item" href="{{ route('mhsgantipassword') }}"><i
                                                class="ti-settings text-muted mr-2"></i> Ganti Password</a>
                                    @endif

                                    @if (Session::get('tipe') == 'Dosen')
                                        <a class="dropdown-item" href="{{ route('dsnprofil') }}"><i
                                                class="ti-user text-muted mr-2"></i> Profil</a>
                                        <a class="dropdown-item" href="{{ route('dsneditprofil') }}"><i
                                                class="ti-user text-muted mr-2"></i> Edit Profil</a>
                                    @endif

                                    @if (Session::get('tipe') == 'Pegawai')
                                        <a class="dropdown-item" href="{{ url('akademik/user') }}"><i
                                                class="ti-user text-muted mr-2"></i> User</a>
                                        <a class="dropdown-item" href="{{ url('akademik/gantipassword') }}"><i
                                                class="ti-user text-muted mr-2"></i> Ganti Password</a>
                                    @endif

                                    @if (Session::get('impersonating'))
                                        <div class="dropdown-divider"></div>
                                        <form class="form-stop-impersonate" method="POST"
                                            action="{{ route('admin.impersonate.stop') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="ti-back-left text-muted mr-2"></i> Kembali ke Admin
                                            </button>
                                        </form>
                                    @elseif (Session::get('tipe') == 'Pegawai' && $is_superadmin)
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#" data-toggle="modal"
                                            data-target="#modal_impersonate">
                                            <i class="ti-user text-muted mr-2"></i> Login As
                                        </a>
                                    @endif

                                    <div class="dropdown-divider"></div>
                                    <button type="button" class="dropdown-item" onclick="logout();"><i
                                            class="ti-lock text-muted mr-2"></i> Logout</button>
                                </div>
                            </div>
                        </li>

                        <!-- Tombol mini user dropdown (versi mobile) -->
                        <li class="nav-item dropdown d-block d-sm-none"> {{-- Hanya tampil di mobile --}}
                            <a class="nav-link dropdown-toggle user-toggle-mini" href="#" id="miniUserDropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                title="{{ Session::get('nama') }}">
                                <i class="icon-User"></i>
                                <i class="fa fa-chevron-down ml-1"></i>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right mt-2" aria-labelledby="miniUserDropdown">
                                {{-- Isi Dropdown tetap sama --}}
                                @if (Session::get('tipe') == 'Mahasiswa')
                                    <a class="dropdown-item" href="{{ route('mhsprofil') }}"><i
                                            class="ti-user text-muted mr-2"></i> Profil</a>
                                    <a class="dropdown-item" href="{{ route('mhseditprofil') }}"><i
                                            class="ti-user text-muted mr-2"></i> Edit Profil</a>
                                    <a class="dropdown-item" href="{{ route('mhsgantipassword') }}"><i
                                            class="ti-settings text-muted mr-2"></i> Ganti Password</a>
                                @endif

                                @if (Session::get('tipe') == 'Dosen')
                                    <a class="dropdown-item" href="{{ route('dsnprofil') }}"><i
                                            class="ti-user text-muted mr-2"></i> Profil</a>
                                    <a class="dropdown-item" href="{{ route('dsneditprofil') }}"><i
                                            class="ti-user text-muted mr-2"></i> Edit Profil</a>
                                @endif

                                @if (Session::get('tipe') == 'Pegawai')
                                    <a class="dropdown-item" href="{{ url('akademik/user') }}"><i
                                            class="ti-user text-muted mr-2"></i> User</a>
                                    <a class="dropdown-item" href="{{ url('akademik/gantipassword') }}"><i
                                            class="ti-user text-muted mr-2"></i> Ganti Password</a>
                                @endif

                                @if (Session::get('impersonating'))
                                    <div class="dropdown-divider"></div>
                                    <form class="form-stop-impersonate" method="POST"
                                        action="{{ route('admin.impersonate.stop') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="ti-back-left text-muted mr-2"></i> Kembali ke Admin
                                        </button>
                                    </form>
                                @elseif (Session::get('tipe') == 'Pegawai' && $is_superadmin)
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#" data-toggle="modal"
                                        data-target="#modal_impersonate">
                                        <i class="ti-user text-muted mr-2"></i> Login As
                                    </a>
                                @endif

                                <div class="dropdown-divider"></div>
                                <button type="button" class="dropdown-item" onclick="logout();"><i
                                        class="ti-lock text-muted mr-2"></i> Logout</button>
                            </div>
                        </li>


                    </ul>

                </div>
            </nav>
        </header>

        <div class="modal modal-right fade" id="modal-right" tabindex="-1">
            <div class="modal-dialog">
                <form id="form_tahunakademik" method="GET">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tahun Akademik</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <p class="text-dark my-10 font-size-16">
                            <div class="px-25 py-10 w-100"><span class="badge badge-warning" id="ta"></span>
                            </div>
                            Sesuaikan <strong class="text-warning">Tahun Akademik</strong> pilihanmu!
                            </p>
                            <p class="mb-2 text-dark my-10 font-size-16">
                                <select class="form-control selecttahunakademik" style="width: 100%;"
                                    name="tahunakademik" id="tahunakademik"></select>
                            </p>
                            {{-- <p>
                        <button type="submit" class="btn btn-sm btn-rounded btn-primary btn-outline"><i class="ti-reload"></i> Pilih
                        </button>
                    </p> --}}
                        </div>
                        <div class="modal-footer modal-footer-uniform">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary float-right">Save changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="modal_impersonate" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form id="form_impersonate" method="POST" action="{{ route('admin.impersonate') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Login As (Impersonasi)</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-warning" role="alert">
                                Gunakan fitur ini hanya untuk bantuan/monitoring. Semua aktivitas tercatat.
                            </div>
                            <div class="form-group">
                                <label>Tipe User</label>
                                <select class="form-control" name="type" id="impersonate_type" required>
                                    <option value="">-Pilih-</option>
                                    <option value="Mahasiswa">Mahasiswa</option>
                                    <option value="Dosen">Dosen</option>
                                    <option value="Pegawai">Pegawai</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Username / NIM / Email</label>
                                <select class="form-control" name="username" id="impersonate_username" required style="width: 100%;"></select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="btn_impersonate_submit">
                                Login As
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if (Session::get('tipe') == 'Pegawai')
            @include('sidebar_pegawai')
        @elseif (Session::get('tipe') == 'Dosen')
            @include('sidebar_dosen')
        @else
            @include('sidebar_mahasiswa')
        @endif


        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <br>
            @yield('content')
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <div class="pull-right d-none d-sm-inline-block">
                <ul class="nav nav-primary nav-dotted nav-dot-separated justify-content-center justify-content-md-end">
                    <li class="nav-item">
                        {{-- <a class="nav-link" href="javascript:void(0)">FAQ</a> --}}
                    </li>
                    <li class="nav-item">
                        {{-- <a class="nav-link" href="#">Purchase Now</a> --}}
                    </li>
                </ul>
            </div>
            &copy; 2022 <a href="#">Universitas UP45</a>. All Rights Reserved.
        </footer>

        <!-- Control Sidebar -->

        <!-- /.control-sidebar -->

        <!-- Add the sidebar's background. This div must be placed immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>

    </div>
    <!-- ./wrapper -->


    <!-- Page Content overlay -->
    <script src="{{ URL::asset('js/jquery.min.js') }}"></script>

    <!-- Vendor JS -->
    <script src="{{ url('js/vendors.min.js') }}"></script>
    <script src="{{ url('js/pages/chat-popup.js') }}"></script>
    <script src="{{ url('assets/icons/feather-icons/feather.min.js') }}"></script>
    <script src="{{ url('js/pages/advanced-form-element.js') }}"></script>
    <script src="{{ url('assets/vendor_plugins/iCheck/icheck.min.js') }}"></script>

    {{-- <script src="{{ url('assets/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script> --}}
    <script src="{{ url('assets/vendor_components/moment/min/moment.min.js') }}"></script>
    <script src="{{ url('assets/vendor_components/fullcalendar/fullcalendar.js') }}"></script>
    <script src="{{ url('assets/vendor_components/datatable/datatables.min.js') }}"></script>

    <!-- EduAdmin App -->
    {{-- <script src="{{ url('js/pages/dashboard.js') }}"></script> --}}
    {{-- <script src="{{ url('js/pages/calendar.js') }}"></script> --}}
    <script src="{{ url('assets/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ url('assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
    <script src="{{ url('assets/vendor_components/bootstrap-select/dist/js/bootstrap-select.js') }}"></script>
    <script src="{{ url('assets/vendor_components/select2/dist/js/select2.full.js') }}"></script>
    {{-- <script src="{{ url('js/pages/c3-bar-pie.js') }}"></script> --}}
    <script src="{{ url('assets/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
    <script src="{{ url('assets/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
    <script src="{{ url('js/pages/steps.js') }}"></script>
    <script src="{{ url('js/template.js') }}"></script>
    <script src="{{ url('js/jquery.smartmenus.js') }}"></script>

    <script src="{{ url('js/menus.js') }}"></script>

    <script src="{{ url('assets/vendor_components/bootstrap-duallistbox-4/dist/jquery.bootstrap-duallistbox.js') }}">
    </script>
    <script src="{{ url('assets/vendor_components/bootstrap-tagsinput/dist/bootstrap-tagsinput.js') }}"></script>
    <script src="{{ url('assets/vendor_components/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.js') }}">
    </script>
    <script src="{{ url('assets/vendor_plugins/input-mask/jquery.inputmask.js') }}"></script>
    <script src="{{ url('assets/vendor_plugins/input-mask/jquery.inputmask.date.extensions.js') }}"></script>
    <script src="{{ url('assets/vendor_plugins/input-mask/jquery.inputmask.extensions.js') }}"></script>
    <script src="{{ url('assets/vendor_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ url('assets/vendor_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ url('assets/vendor_components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js') }}">
    </script>
    <script src="{{ url('assets/vendor_plugins/timepicker/bootstrap-timepicker.min.js') }}"></script>
	<script src="{{ url('assets/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
    <script src="{{ url('assets/vendor_components/ckeditor/ckeditor.js') }}"></script>	
    <script src="{{ url('js/pages/media.js') }}"></script>	
	<script src="{{ url('js/pages/editor.js') }}"></script>
    <script type="text/javascript">
        (function() {
            var token = "{{ Session::get('token') }}";
            if (token) {
                localStorage.setItem('auth_token', token);
            }
        })();
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            // $.ajaxSetup({
            //             headers: {
            //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //             }
            // });


            $('.selecttahunakademik').select2({
                allowClear: true,
                placeholder: '-Select Tahun Akademik-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/select-tahunakademik",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    delay: 100,
                    data: function(params) {
                        return {
                            search: params.term
                        }
                    },
                    processResults: function(data) {
                        var data_array = [];
                        data.data.forEach(function(value, key) {
                            data_array.push({
                                id: value.id,
                                text: value.text
                            })
                        });

                        return {
                            results: data_array
                        }
                    }
                }
            }).on('selecttahunakademik:select', function(evt) {
                $(".selecttahunakademik option:selected").val();
            });

            function make_session_depan(a) {
                $.ajax({
                    url: "{{ route('make_session') }}",
                    method: "GET",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        semester: a.smtta[0].semester,
                        tahun: a.smtta[0].tahun,
                        tahun_ajaran: a.smtta[0].tahun_ajaran
                    },
                    dataType: "json",
                    success: function(result) {
                        location.reload();
                    }
                })
            }

            $('#form_tahunakademik').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/change-session-tahunakademik",
                    method: "GET",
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
                            showToastr('error', 'Error!', data.error);
                            $("#btsubmit").prop('disabled', false);
                        } else if (data.success) {
                            showToastr('success', 'Success!', data.success);
                            $("#btsubmit").prop('disabled', false);
                            make_session_depan(data);

                        }
                    }
                })
            });

            $('#modal-right').on('shown.bs.modal', function() {
                $.ajax({
                    url: "{{ route('getsession_ta') }}",
                    method: "GET",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $("#ta").html(data.ket);
                    }
                });

            })


        });

        function showToastr(type, title, message) {
            let body;
            $.toast({
                heading: title,
                text: message,
                position: 'top-right',
                loaderBg: '#ff6849',
                icon: type,
                hideAfter: 3500,
                stack: 6
            });
        }

        $(document).ready(function() {
            function initImpersonateSelect(typeValue) {
                var token = "{{ Session::get('token') }}";
                if (!token) {
                    token = localStorage.getItem('auth_token');
                }
                var userlogin = "{{ Session::get('username') }}";
                var $select = $('#impersonate_username');
                if ($select.data('select2')) {
                    $select.select2('destroy');
                }
                $select.empty();
                $select.select2({
                    allowClear: true,
                    placeholder: '-Cari NIM/Username/Email-',
                    dropdownParent: $('#modal_impersonate'),
                    minimumInputLength: 2,
                    width: '100%',
                    ajax: {
                        dataType: 'json',
                        url: "{{ url('/admin/impersonate/suggest') }}",
                        headers: {
                            "Authorization": token ? ('Bearer ' + token) : '',
                            "username": userlogin
                        },
                        delay: 150,
                        data: function(params) {
                            return {
                                q: params.term,
                                type: typeValue
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data || []
                            };
                        }
                    },
                    escapeMarkup: function(markup) {
                        return markup;
                    }
                });
            }

            initImpersonateSelect($('#impersonate_type').val());

            $('#impersonate_type').on('change', function() {
                initImpersonateSelect($(this).val());
            });

            $('#modal_impersonate').on('shown.bs.modal', function() {
                initImpersonateSelect($('#impersonate_type').val());
            });

            $('#form_impersonate').on('submit', function(event) {
                event.preventDefault();
                var form = $(this);
                var submitBtn = $('#btn_impersonate_submit');
                submitBtn.prop('disabled', true);
                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    success: function(resp) {
                        if (resp.error) {
                            showToastr('error', 'Gagal', resp.error);
                            submitBtn.prop('disabled', false);
                        } else {
                            showToastr('success', 'Sukses', resp.success || 'Impersonasi berhasil.');
                            window.location.href = "{{ url('home') }}";
                        }
                    },
                    error: function(xhr) {
                        var errMsg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error :
                            'Terjadi kesalahan saat melakukan impersonasi.';
                        showToastr('error', 'Error', errMsg);
                        submitBtn.prop('disabled', false);
                    }
                });
            });

            $(document).on('click', '[data-impersonate-type]', function() {
                var targetType = $(this).data('impersonate-type');
                if (targetType) {
                    $('#impersonate_type').val(targetType).trigger('change');
                }
            });

            $('.form-stop-impersonate').on('submit', function(event) {
                event.preventDefault();
                var form = $(this);
                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    success: function(resp) {
                        if (resp.error) {
                            showToastr('error', 'Gagal', resp.error);
                        } else {
                            showToastr('success', 'Sukses', resp.success || 'Berhasil kembali ke admin.');
                            window.location.href = "{{ url('home') }}";
                        }
                    },
                    error: function(xhr) {
                        var errMsg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error :
                            'Terjadi kesalahan saat menghentikan impersonasi.';
                        showToastr('error', 'Error', errMsg);
                    }
                });
            });
        });

        function logout_session_depan() {
            $.ajax({
                url: "{{ route('logout') }}",
                method: "POST",
                dataType: "json",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                // headers: {
                //     "Authorization": 'Bearer ' + token,
                //     "username": userlogin
                // },
                success: function(result) {
                    document.location.href = "{{ url('/') }}";
                }
            })
        }

        function logout() {
            $.ajax({
                url: "{{ config('setting.second_url') }}logout",
                method: "POST",
                dataType: "json",
                // headers: {
                //     "Authorization": 'Bearer ' + token,
                //     "username": userlogin
                // },
                success: function(data) {
                    logout_session_depan();
                }
            })

        }

        function dtExportData(dt) {
            if (dt && dt.buttons && typeof dt.buttons.exportData === 'function') {
                return dt.buttons.exportData({
                    modifier: {
                        search: 'applied',
                        order: 'applied'
                    }
                });
            }
            var headers = dt.columns().header().toArray().map(function(th) {
                return $(th).text().trim();
            });
            var body = [];
            dt.rows({
                search: 'applied',
                order: 'applied'
            }).every(function() {
                var cells = $(this.node()).find('td').map(function() {
                    return $(this).text().trim();
                }).get();
                body.push(cells);
            });
            return {
                header: headers,
                body: body
            };
        }

        function dtToCsv(data) {
            var rows = [];
            if (data.header && data.header.length) {
                rows.push(data.header);
            }
            if (data.body && data.body.length) {
                rows = rows.concat(data.body);
            }
            return rows.map(function(row) {
                return row.map(function(cell) {
                    var text = (cell === null || cell === undefined) ? '' : String(cell);
                    return '"' + text.replace(/"/g, '""') + '"';
                }).join(',');
            }).join('\r\n');
        }

        function dtDownload(content, filename, mime) {
            var blob = new Blob([content], {
                type: mime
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

        function dtCopy(text) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text);
                return;
            }
            var textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'absolute';
            textarea.style.left = '-9999px';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
        }

        function dtFilename(prefix, ext) {
            var d = new Date();
            var y = d.getFullYear();
            var m = String(d.getMonth() + 1).padStart(2, '0');
            var day = String(d.getDate()).padStart(2, '0');
            return (prefix || 'export') + '_' + y + m + day + '.' + ext;
        }

        $(document).on('click', '.dt-buttons .buttons-copy, .dt-buttons .buttons-csv, .dt-buttons .buttons-excel',
            function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();
                var $wrapper = $(this).closest('.dataTables_wrapper');
                var $table = $wrapper.find('table.dataTable').first();
                if (!$table.length) {
                    return;
                }
                var dt = $table.DataTable();
                var exportData = dtExportData(dt);
                if ($(this).hasClass('buttons-copy')) {
                    var rows = [];
                    if (exportData.header && exportData.header.length) {
                        rows.push(exportData.header.join('\t'));
                    }
                    if (exportData.body && exportData.body.length) {
                        exportData.body.forEach(function(row) {
                            rows.push(row.join('\t'));
                        });
                    }
                    dtCopy(rows.join('\n'));
                    return;
                }
                var csv = dtToCsv(exportData);
                if ($(this).hasClass('buttons-csv')) {
                    dtDownload(csv, dtFilename('export', 'csv'), 'text/csv;charset=utf-8;');
                    return;
                }
                if ($(this).hasClass('buttons-excel')) {
                    dtDownload(csv, dtFilename('export', 'xls'), 'application/vnd.ms-excel;charset=utf-8;');
                    return;
                }
            });

        // select: {
        //     style: 'multi',
        //     selector: 'td:first-child'
        // },
    </script>
    @yield('script-master')
    @yield('script-advanced')
</body>

</html>
