@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">{{ $title }}</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{ $parent_breadcrumb }}</li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $child_breadcrumb }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Atur komposisi nilai untuk kelas ini</h6>
                </div>
                <div class="box-body">
                    <form id="form_komposisi_nilai">
                        <input class="form-control" type="hidden" name="id_kelas" id="id_kelas"
                            value="{{ $id_kelas }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Kehadiran (%)</label>
                                <input type="number" class="form-control" name="bobot_kehadiran" id="bobot_kehadiran"
                                    value="10" min="0" max="100">
                            </div>
                            <div class="col-md-3">
                                <label>Tugas (%)</label>
                                <input type="number" class="form-control" name="bobot_tugas" id="bobot_tugas"
                                    value="20" min="0" max="100">
                            </div>
                            <div class="col-md-3">
                                <label>UTS (%)</label>
                                <input type="number" class="form-control" name="bobot_uts" id="bobot_uts"
                                    value="30" min="0" max="100">
                            </div>
                            <div class="col-md-3">
                                <label>UAS (%)</label>
                                <input type="number" class="form-control" name="bobot_uas" id="bobot_uas"
                                    value="40" min="0" max="100">
                            </div>
                        </div>
                        <small class="text-muted">Total komposisi harus 100%.</small>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                            <a href="javascript: history.back()" class="btn btn-warning ml-2"><i class="fa fa-arrow-left"></i> Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var id_kelas = $('#id_kelas').val();

            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/komposisi-nilai",
                dataType: "json",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    id_kelas: id_kelas
                },
                success: function(resp) {
                    if (resp) {
                        $('#bobot_kehadiran').val(resp.bobot_kehadiran ?? 10);
                        $('#bobot_tugas').val(resp.bobot_tugas ?? 20);
                        $('#bobot_uts').val(resp.bobot_uts ?? 30);
                        $('#bobot_uas').val(resp.bobot_uas ?? 40);
                    }
                }
            });

            $('#form_komposisi_nilai').on('submit', function(e) {
                e.preventDefault();
                var bobotTugas = parseFloat($('#bobot_tugas').val() || 0);
                var bobotUts = parseFloat($('#bobot_uts').val() || 0);
                var bobotUas = parseFloat($('#bobot_uas').val() || 0);

                var bobotKehadiran = parseFloat($('#bobot_kehadiran').val() || 0);
                if ((bobotKehadiran + bobotTugas + bobotUts + bobotUas) !== 100) {
                    showToastr('error', 'Error!', 'Total komposisi harus 100%.');
                    return;
                }

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-komposisi-nilai",
                    method: "POST",
                    data: $(this).serialize(),
                    dataType: "json",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                        } else if (data.success) {
                            showToastr('success', 'Success!', data.success);
                        }
                    }
                });
            });
        });
    </script>
@endsection
