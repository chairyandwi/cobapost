<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ url('imageup45/logo_up.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


    <title> Log in - Portal Akademik</title>

    <!-- Vendors Style-->
    {{-- <link rel="stylesheet" href="{{ url('css/vendors_css.css') }}"> --}}
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Background Image */
        body {
            background: url('{{ asset('imageup45/bannerbiru.png') }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
    </style>

    <!-- Style-->
    {{-- <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <link rel="stylesheet" href="{{ url('css/skin_color.css') }}"> --}}
    <style>
        /* .bg-img{
        filter: blur(8px);
    } */
    </style>
</head>

<body class="m-0">
    <div class="min-h-screen w-full flex flex-col md:flex-row items-center md:items-stretch justify-center md:justify-end bg-cover bg-center"
        style="background-image: url('{{ asset('imageup45/bannerbiru.png') }}');">

        <!-- Box Login -->
        <div
            class="w-full md:w-[500px] bg-white bg-opacity-90 shadow-2xl h-screen md:rounded-none rounded-lg p-8 flex items-center justify-center md:fixed md:right-0 md:top-0">
            <div class="w-full max-w-md">
                <!-- Logo dan Judul -->
                <div class="text-center">
                    <img src="{{ asset('images/logoup45.png') }}" alt="Logo UP45" class="mx-auto w-24 mb-4">
                    <h2 class="text-xl font-bold text-gray-800">SIMAPRO<br>Universitas Proklamasi 45</h2>
                </div>

                <!-- Tampilkan pesan error (jika ada) -->
                @if (session('error'))
                    <div class="mt-4 text-center text-red-600">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Form Login -->
                <div class="space-y-4 mt-6" id="login-container">
                    @csrf
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                        <input type="text" id="username" name="username" placeholder="Username" required
                            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            value="{{ old('email') }}">
                        @error('email')
                            <div class="text-xs text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Password" required
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10">
                            <!-- Icon eye untuk toggle password -->
                            <span onclick="togglePassword()"
                                class="absolute inset-y-0 right-3 flex items-center cursor-pointer">
                                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    class="w-6 h-6 text-gray-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.42 15.42A5 5 0 018.58 8.58M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z" />
                                </svg>
                            </span>
                        </div>
                        @error('password')
                            <div class="text-xs text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            {{-- <input type="checkbox" id="remember" name="remember"
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">Ingat Saya</label> --}}
                            &nbsp;
                        </div>
                        <div>
                            {{-- <a href="#" class="text-sm text-blue-600 hover:text-blue-500">Lupa Password?</a> --}}
                            &nbsp;
                        </div>
                    </div>
                    <button id="login_enter" onclick="aksilogin()"
                        class="w-full bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        MASUK
                    </button>
                </div>

                <!-- Divider -->
                <div class="my-6 flex items-center">
                    <div class="flex-grow border-t border-gray-300"></div>
                    <span class="mx-4 text-gray-500">Atau</span>
                    <div class="flex-grow border-t border-gray-300"></div>
                </div>

                <!-- Tombol Login Google -->
                <a href="#"
                    class="w-full flex items-center justify-center bg-transparent border border-gray-300 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2">
                    <img src="{{ asset('images/google.png') }}" class="w-5 h-5 mr-2" alt="Google Logo">
                    Masuk dengan Google
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                // Ganti icon sesuai preferensi (contoh ini menggunakan ikon yang berbeda)
                eyeIcon.innerHTML =
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z M14.83 14.83a4 4 0 00-5.66-5.66" />';
            } else {
                passwordField.type = 'password';
                eyeIcon.innerHTML =
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M15.42 15.42A5 5 0 018.58 8.58M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z" />';
            }
        }
    </script>



    <!-- Vendor JS -->
    <script src="{{ url('js/vendors.min.js') }}"></script>
    <script src="{{ url('js/pages/chat-popup.js') }}"></script>
    <script src="{{ url('assets/icons/feather-icons/feather.min.js') }}"></script>
    <script src="{{ url('assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        // $("#password").keypress(function(event) {
        //     if (event.keyCode === 13) {
        //         $("#login_enter").click();
        //     }
        // });
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3500"
        };

        function showToastr(type, title, message) {

            if (type === 'success') {
                toastr.success(message, title);
            } else if (type === 'error') {
                toastr.error(message, title);
            } else if (type === 'warning') {
                toastr.warning(message, title);
            } else {
                toastr.info(message, title);
            }
        }



        $(document).keypress(function(event) {
            var keycode = (event.keyCode ? event.keyCode : event.which);
            if (keycode == '13') {
                $("#login_enter").click();
            }
        });

        function startSpinner() {
            $("#login_enter").prop("disabled", true);
            $("#login_enter").html(
                '<svg class="animate-spin h-5 w-5 mr-2 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg> Loading...'
            );
        }

        function stopSpinner() {
            $("#login_enter").prop("disabled", false);
            $("#login_enter").html('<i class="fas fa-sync"></i> Login');
        }


        function aksilogin() {
            var username = $("input[name=username]").val();
            var password = $("input[name=password]").val();
            startSpinner();
            $.ajax({
                type: 'POST',
                url: "{{ config('setting.second_url') }}auth-login",
                data: {
                    username: username,
                    password: password
                },
                success: function(result) {
                    if (result.success == 'Pegawai') {
                        // console.log(result.data);
                        $.ajax({
                            type: 'POST',
                            url: "{{ url('makesession-pegawai') }}",
                            data: {
                                _token: "{{ csrf_token() }}",
                                username: username,
                                nama: result.data.nama,
                                jabatan: result.data.jabatan,
                                nm_module: result.data.nm_module,
                                kode_group: result.data.kode_group,
                                kode_fakultas: result.data.kode_fakultas,
                                semester: result.smtta[0].semester,
                                tahun: result.smtta[0].tahun,
                                tahun_ajaran: result.smtta[0].tahun_ajaran,
                                token: result.token
                            },
                            success: function(result) {
                                // console.log(result.data.username);
                                document.location.href = "{{ url('home') }}";
                            }
                        })
                    } else if (result.success == 'Mahasiswa') {
                        $.ajax({
                            type: 'POST',
                            url: "{{ url('makesession-mahasiswa') }}",
                            data: {
                                _token: "{{ csrf_token() }}",
                                username: username,
                                nama: result.data.nama_mahasiswa,
                                gender: result.data.jenis_kelamin,
                                dosenwali: result.data.gelar_depan + " " + result.data.nama + " " +
                                    result.data.gelar_belakang,
                                nowali: result.data.hp,
                                kode_program_studi: result.data.kode_program_studi,
                                semester: result.smtta[0].semester,
                                tahun: result.smtta[0].tahun,
                                tahun_ajaran: result.smtta[0].tahun_ajaran,
                                token: result.token
                            },
                            success: function(result) {
                                console.log(result);
                                document.location.href = "{{ route('home') }}";
                            }
                        })

                    } else if (result.success == 'Dosen') {
                        $.ajax({
                            type: 'POST',
                            url: "{{ url('makesession-dosen') }}",
                            data: {
                                _token: "{{ csrf_token() }}",
                                username: result.data.email_login,
                                nama: result.data.nama_dosen,
                                pimpinan_prodi: result.data.pimpinan_prodi,
                                kode_program_studi: result.data.kode_prodi,
                                dosen_wali: result.data.dosen_wali,
                                id_dosen: result.data.id_pegawai,
                                semester: result.smtta[0].semester,
                                tahun: result.smtta[0].tahun,
                                tahun_ajaran: result.smtta[0].tahun_ajaran,
                                token: result.token,
                                data_complete: result.data_complete // Tambahkan status kelengkapan data
                            },
                            success: function(result) {
                                console.log(result);
                                document.location.href = "{{ route('home') }}";
                            }
                        })
                    } else {
                        // 🔴 Kalau username/password tidak terdaftar
                        showToastr('error', 'Login Gagal', result.error ?? 'Username / Password salah!');
                    }
                    stopSpinner();
                },
                error: function(xhr) {
                    // 🔴 Antisipasi error dari server (500 atau 400)
                    let errMsg = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error :
                        'Terjadi kesalahan!';
                    showToastr('error', 'Login Error', errMsg);
                    stopSpinner();
                }
            })
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });
    </script>

</body>

</html>
