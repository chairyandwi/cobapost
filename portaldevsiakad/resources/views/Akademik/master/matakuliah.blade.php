@extends('layout')

@section('css')
    <style>
        th,
        td {
            white-space: nowrap;
        }
    </style>
@endsection

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Mata Kuliah</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                {{-- <li class="breadcrumb-item" aria-current="page">{{ $parent_breadcrumb }}</li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $child_breadcrumb }}</li> --}}
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    {{-- <h3 class="box-title">Tahun Ajaran</h3> --}}
                    <h6 class="box-subtitle">Melihat Mata Kuliah</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">Informasi</div>
                            <p class="mb-0">Data Mata kuliah</p>
                        </div> <!-- end box-body-->

                    </div>
                    <div class="table-responsive">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <select class="form-control" name="programstudi" id="programstudi">
                                </select>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="btn-group mb-5">
                                <button class="btn btn-rounded btn-dark dropdown-toggle" type="button"
                                    data-toggle="dropdown"><i class="ti-plus"></i> Tambah</button>
                                <div class="dropdown-menu dataprodi">
                                </div>
                            </div>
                        </div>
                        <table id="tbkurikulum" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kurikulum</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>SKS</th>
                                    <th>Semester</th>
                                    <th>Nilai Minimum</th>
                                    <th>Program Studi</th>
                                    <th>Proses</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
                <!-- /.box-body -->
            </div>

            {{-- modal add --}}
            <div class="modal fade" id="modal_add">
                <div class="modal-dialog modal-xl" role="document" style="width:1080px;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Mata Kuliah</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label id="nama_prodi"></label><br>
                                    <label id="nama_fakultas"></label>
                                    <!-- <input class="form-control" type="text" name="name_created[]" id="name_created" value="{{ $session_nama }}"> -->
                                    <input class="form-control" type="hidden" id="global_kode_prodi"
                                        placeholder="ex: 2021">
                                    <input class="form-control" type="hidden" id="global_kode_fakultas"
                                        placeholder="ex: 2021">

                                </div>
                                <div class="pull-right">
                                    <button type="button" class="btn btn-sm btn-primary" id="addrow"><i
                                            class="ti-plus"></i></button>
                                </div>
                                <div class="form-group table-responsive">
                                    <table id="blanktable" class="table table-hover table-sm text-nowrap" width="100%">
                                        <thead>
                                            <tr>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">No
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">
                                                    Kurikulum
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">Kode
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">Nama
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">Nama
                                                    Inggris
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">Min
                                                    SKS
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">SKS
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">
                                                    Semester
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">
                                                    Minimum Nilai
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">Sifat
                                                    Makul
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;"
                                                    class="penyelenggara-col">
                                                    Prodi Penyelenggara
                                                </th>
                                                <th style="background-color: rgba(214, 162, 19, 0.836); color:white;">Aksi
                                                </th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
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

            {{-- modal edit --}}

            <div class="modal fade" id="modal_edit">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Tahun Akademik</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="row">
                            <div class="col-sm-7">
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th>Kode Matakuliah</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="ekode_matakuliah1"></label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Nama Program Studi</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="enama_program_studi1"></label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Program Studi Penyelenggara</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="enama_program_studi_penyelenggara1">-</label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Tahun Kurikulum</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="ekurikulum1"></label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Nama Matakuliah</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="enama_matakuliah1"></label>
                                                </th>
                                                <th><b>Min SKS</b></th>
                                                <th>:</th>
                                                <th>
                                                    <label id="emin_sks1"></label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Nama Matakuliah Inggris</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="enama_matakuliah_inggris1"></label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>SKS</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="esks_matakuliah1"></label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Semester</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="esemester1"></label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Bobot Nilai</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="ebobot_nilai1"></label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Sifat</th>
                                                <th>:</th>
                                                <th>
                                                    <label id="ekode_sifat_matakuliah1"></label>
                                                </th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <form id="form_edit" method="POST">
                                    <div class="modal-body1">
                                        <div class="form-group">
                                            <label>Tahun</label>
                                            <input class="form-control" type="text" name="ekurikulum"
                                                id="ekurikulum">
                                        </div>
                                        <div class="form-group">
                                            <label>Kode</label>
                                            <input class="form-control" type="hidden" name="ename_created"
                                                id="ename_created" value="{{ $session_nama }}">
                                            <input class="form-control" type="text" name="ekode_matakuliah"
                                                id="ekode_matakuliah" readonly>
                                            <input class="form-control" type="hidden" name="eid_matakuliah"
                                                id="eid_matakuliah" readonly>
                                            <input class="form-control" type="hidden" name="ekode_sifat_matakuliah"
                                                id="ekode_sifat_matakuliah" readonly>
                                            <input class="form-control" type="hidden" name="ekode_fakultas"
                                                id="ekode_fakultas" readonly>
                                            <input class="form-control" type="hidden" name="ekode_program_studi"
                                                id="ekode_program_studi">
                                        </div>
                                        <div class="form-group">
                                            <label>Nama Matakuliah</label>
                                            <input class="form-control" type="text" name="enama_matakuliah"
                                                id="enama_matakuliah">
                                        </div>
                                        <div class="form-group">
                                            <label>Nama Matakuliah Inggris</label>
                                            <input class="form-control" type="text" name="enama_matakuliah_inggris"
                                                id="enama_matakuliah_inggris">
                                        </div>
                                        <div class="form-group">
                                            <label>Min SKS</label>
                                            <input class="form-control" type="number" name="emin_sks" id="emin_sks">
                                        </div>
                                        <div class="form-group">
                                            <label>SKS</label>
                                            <select class="form-control" name="esks_matakuliah" id="esks_matakuliah">
                                                <option value="">SKS</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                                <option value="7">7</option>
                                                <option value="8">8</option>
                                                <option value="9">9</option>
                                                <option value="10">10</option>
                                                <option value="20">20</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Semester</label>
                                            <select class="form-control" name="esemester" id="esemester">
                                                <option value="">Semester</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                                <option value="7">7</option>
                                                <option value="8">8</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Bobot Nilai</label>
                                            <select class="form-control eselectnilaimatakuliah" name="ebobot_nilai"
                                                id="ebobot_nilai">
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Sifat Matakuliah</label>
                                            <select class="form-control eselectsifatmatakuliah" name="esifatmatakuliah"
                                                id="esifatmatakuliah">
                                            </select>
                                        </div>
                                        <div class="form-group" id="program_studi_penyelenggara_group"
                                            style="display: none;">
                                            <label>Program Studi Penyelenggara</label>
                                            <select class="form-control" name="ekode_program_studi_penyelenggara"
                                                id="ekode_program_studi_penyelenggara">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer float-right">
                                        <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                            data-dismiss="modal">
                                            <i class="fa fa-times"></i> Close
                                        </button>
                                        <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                            id="btsubmit">
                                            <i class="ti-save-alt"></i> Save
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-sm-1">
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

            {{-- modal show data nilai Transkrip --}}
            <div class="modal fade" id="modal_show_list_rps" tabindex="-1">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input List RPS Matakuliah</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_show_list_rps" method="POST">
                            <div class="modal-body">
                                <div class="modal-body-show-list-rps">
                                    <div class="box box-solid bg-info">
                                        <div class="box-header">
                                            <b><label id="list_matakuliah"></label></b>
                                            <hr>
                                            <h4>*Silahkan tambahkan LIST RPS Matakuliah yang akan ditambahkan</h4>
                                        </div>

                                        <div class="box-body">
                                            <div class="form-group">
                                                <input class="form-control" type="hidden" name="kode_prodi"
                                                    id="kode_prodi">
                                                <input class="form-control" type="hidden" name="kode_matakuliah" id="kode_matakuliah">
                                                <input class="form-control" type="hidden" name="id_matakuliah" id="id_matakuliah">

                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label>Pertemuan Ke-</label>
                                                        <select class="form-control" style="width: 100%;" name="pertemuan"
                                                            id="pertemuan">
                                                        <option value="Pertemuan 1">Pertemuan 1</option>
                                                        <option value="Pertemuan 2">Pertemuan 2</option>
                                                        <option value="Pertemuan 3">Pertemuan 3</option>
                                                        <option value="Pertemuan 4">Pertemuan 4</option>
                                                        <option value="Pertemuan 5">Pertemuan 5</option>
                                                        <option value="Pertemuan 6">Pertemuan 6</option>
                                                        <option value="Pertemuan 7">Pertemuan 7</option>
                                                        <option value="Pertemuan 8">Pertemuan 8</option>
                                                        <option value="Pertemuan 9">Pertemuan 9</option>
                                                        <option value="Pertemuan 10">Pertemuan 10</option>
                                                        <option value="Pertemuan 11">Pertemuan 11</option>
                                                        <option value="Pertemuan 12">Pertemuan 12</option>
                                                        <option value="Pertemuan 13">Pertemuan 13</option>
                                                        <option value="Pertemuan 14">Pertemuan 14</option>
                                                        <option value="Pertemuan 15">Pertemuan 15</option>
                                                        <option value="Pertemuan 16">Pertemuan 16</option>
                                                        <option value="Pertemuan 17">Pertemuan 17</option>
                                                        <option value="Pertemuan 18">Pertemuan 18</option>
                                                        <option value="Pertemuan 19">Pertemuan 19</option>
                                                        <option value="Pertemuan 20">Pertemuan 20</option>
                                                        <option value="Pertemuan 21">Pertemuan 21</option>
                                                        <option value="Pertemuan 22">Pertemuan 22</option>
                                                        <option value="Pertemuan 23">Pertemuan 23</option>
                                                        <option value="Pertemuan 24">Pertemuan 24</option>
                                                        <option value="Pertemuan 25">Pertemuan 25</option>
                                                        <option value="Pertemuan 26">Pertemuan 26</option>
                                                        <option value="Pertemuan 27">Pertemuan 27</option>
                                                        <option value="Pertemuan 28">Pertemuan 28</option>
                                                        <option value="Pertemuan 29">Pertemuan 29</option>
                                                        <option value="Pertemuan 30">Pertemuan 30</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label>Deskripsi Materi Kuliah</label>
                                                        <textarea class="form-control" name="deskripsi" id="deskripsi"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                                <div class="form-group">
                                                    <center>
                                                        <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                                            id="btsubmit">
                                                            <i class="ti-save-alt"></i> Save
                                                        </button>
                                                    </center>
                                                </div>
                                            <div class="box bt-3 border-info">
                                                <div class="box-header">
                                                    <h4 class="box-title">List <strong>RPS</strong></h4>
                                                </div>

                                                <div class="box-body">
                                                    <div class="form-group table-responsive">
                                                        <table id="tblistrps" class="table table-striped table-bordered display"
                                                            width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th><center>Pertemuan</center></th>
                                                                    <th><center>Deskripsi Materi</center></th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
    {{-- modal edit data nilai Transkrip --}}
    <div class="modal fade" id="modal_edit_rps_pertemuan" tabindex="-1" role="dialog"
        aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit Pertemuan Mata Kuliah</h5>
                    <button type="button" class="close" id="btn_close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="form_edit_pertemuan" method="POST">

                    <div class="modal-body">

                        <div class="form-group">
                                <div class="modal-body-show-matkul">
                                            <b><label id="field_mata_kuliah"></label></b>
                                        </div>
                            <!-- <input type="text" class="form-control" id="id_transkrip" name="id_transkrip"> -->
                            <input type="text" class="form-control" id="eid_rps" name="eid_rps">
                            <input class="form-control" type="text" name="eid_matakuliah_rps" id="eid_matakuliah_rps">
                        </div>
                        <div class="form-group">
                            <label>Pertemuan Ke-</label>
                            <select class="form-control" style="width: 100%;" name="epertemuan" id="epertemuan">
                                                        <option value="Pertemuan 1">Pertemuan 1</option>
                                                        <option value="Pertemuan 2">Pertemuan 2</option>
                                                        <option value="Pertemuan 3">Pertemuan 3</option>
                                                        <option value="Pertemuan 4">Pertemuan 4</option>
                                                        <option value="Pertemuan 5">Pertemuan 5</option>
                                                        <option value="Pertemuan 6">Pertemuan 6</option>
                                                        <option value="Pertemuan 7">Pertemuan 7</option>
                                                        <option value="Pertemuan 8">Pertemuan 8</option>
                                                        <option value="Pertemuan 9">Pertemuan 9</option>
                                                        <option value="Pertemuan 10">Pertemuan 10</option>
                                                        <option value="Pertemuan 11">Pertemuan 11</option>
                                                        <option value="Pertemuan 12">Pertemuan 12</option>
                                                        <option value="Pertemuan 13">Pertemuan 13</option>
                                                        <option value="Pertemuan 14">Pertemuan 14</option>
                                                        <option value="Pertemuan 15">Pertemuan 15</option>
                                                        <option value="Pertemuan 16">Pertemuan 16</option>
                                                        <option value="Pertemuan 17">Pertemuan 17</option>
                                                        <option value="Pertemuan 18">Pertemuan 18</option>
                                                        <option value="Pertemuan 19">Pertemuan 19</option>
                                                        <option value="Pertemuan 20">Pertemuan 20</option>
                                                        <option value="Pertemuan 21">Pertemuan 21</option>
                                                        <option value="Pertemuan 22">Pertemuan 22</option>
                                                        <option value="Pertemuan 23">Pertemuan 23</option>
                                                        <option value="Pertemuan 24">Pertemuan 24</option>
                                                        <option value="Pertemuan 25">Pertemuan 25</option>
                                                        <option value="Pertemuan 26">Pertemuan 26</option>
                                                        <option value="Pertemuan 27">Pertemuan 27</option>
                                                        <option value="Pertemuan 28">Pertemuan 28</option>
                                                        <option value="Pertemuan 29">Pertemuan 29</option>
                                                        <option value="Pertemuan 30">Pertemuan 30</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi Materi Kuliah</label>
                            <textarea class="form-control" name="edeskripsi" id="edeskripsi"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="btn_cancel_nilai"
                            data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btn_save_nilai">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
        </section>
        <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var programStudiMaster = [];
            var programStudiUniversitasKode = '';
            var isUniversitasAdd = false;
            // Cache modal (biar rapi)
            const $modalRPL = $('#modal_show_list_rps');
            const $modalEdit = $('#modal_edit_rps_pertemuan');

            var kd_prodi = $('#kode_prodi').val();
            var kd_fakultas = $('#kode_fakultas').val();

            programstudi();

            function buildProgramStudiOptions(selectedKode, includeUniversitas) {
                var options = '<option value="">-Pilih Program Studi-</option>';
                for (var i = 0; i < programStudiMaster.length; i++) {
                    var item = programStudiMaster[i];
                    var nama = (item.nama_program_studi || '').toLowerCase();
                    if (!includeUniversitas && nama === 'universitas') {
                        continue;
                    }
                    var selected = item.kode_program_studi == selectedKode ? ' selected' : '';
                    options += '<option value="' + item.kode_program_studi + '"' + selected + '>' +
                        item.nama_program_studi + '</option>';
                }
                return options;
            }

            function resolveProgramStudiUniversitasKode() {
                programStudiUniversitasKode = '';
                for (var i = 0; i < programStudiMaster.length; i++) {
                    var item = programStudiMaster[i];
                    var nama = (item.nama_program_studi || '').toLowerCase();
                    if (nama === 'universitas') {
                        programStudiUniversitasKode = item.kode_program_studi || '';
                        break;
                    }
                }
            }

            function findProgramStudiByKode(kode) {
                for (var i = 0; i < programStudiMaster.length; i++) {
                    if (programStudiMaster[i].kode_program_studi == kode) {
                        return programStudiMaster[i];
                    }
                }
                return null;
            }

            function programstudi() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        programStudiMaster = result || [];
                        resolveProgramStudiUniversitasKode();
                        var jml = result.length;
                        var s = '<option value="">Program Studi</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].nama_program_studi +
                                '"> ' + result[i]
                                .nama_program_studi + '</option>';
                        }
                        // console.log(result);
                        $('#programstudi').html(s);
                        var nama_program_studi = $('#programstudi').val();
                        tbkurikulum(nama_program_studi);
                    }
                })
            }

            function ensureProgramStudiMaster(callback) {
                if (programStudiMaster.length) {
                    callback();
                    return;
                }
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        programStudiMaster = result || [];
                        resolveProgramStudiUniversitasKode();
                        callback();
                    }
                });
            }

            $('#programstudi').on('change', function(event) {
                var nama_program_studi = $('#programstudi').val();
                tbkurikulum(nama_program_studi);

            });

            function dropdown_prodifakultas() {
                $.ajax({
                    type: "POST",
                    url: "{{ config('setting.second_url') }}akademik/dropdown-prodifakultas",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    dataType: "json",
                    success: function(data) {
                        let target = $(".dataprodi");
                        target.empty(); // bersihkan dulu

                        $.each(data, function(index, el) {
                            target.append(
                                '<a href="#" class="dropdown-item" id="btmodal_add" ' +
                                'data-id="' + el.kode_program_studi + '" ' +
                                'data-id_fakultas="' + el.kode_fakultas + '" ' +
                                'data-prodi="' + el.nama_program_studi + '" ' +
                                'data-fakultas="' + el.nama_fakultas + '" ' +
                                'data-toggle="modal" data-target="#modal_add">' +
                                el.nama_program_studi + '</a>'
                            );
                        });
                    },
                    error: function(error) {
                        alert(error);
                    }
                });
            }

            dropdown_prodifakultas();


            $(document).on("click", "#btmodal_add", function() {
                var kode_prodi = $(this).data('id');
                var nama_prodi = $(this).data('prodi');
                var kode_fakultas = $(this).data('id_fakultas');
                var nama_fakultas = $(this).data('fakultas');
                isUniversitasAdd = (nama_prodi || '').toString().trim().toLowerCase() === 'universitas';
                $(".modal-body #kode_prodi").val(kode_prodi);
                $(".modal-body #kode_fakultas").val(kode_fakultas);
                $(".modal-body #nama_prodi").text('Program Studi: ' + nama_prodi);
                $(".modal-body #nama_fakultas").text('Fakultas : ' + nama_fakultas);
                // Simpan juga ke hidden input global
                $("#global_kode_prodi").val(kode_prodi);
                $("#global_kode_fakultas").val(kode_fakultas);
                if (isUniversitasAdd) {
                    $('.penyelenggara-col').show();
                } else {
                    $('.penyelenggara-col').hide();
                }
                // $('#addBookDialog').modal('show');
            });

            // var nim = $('#nim').val();
            // var ta = $('#ta').val();
            // var smt = $('#smt').val();
            // var token = $('#token').val();

            var table;

            function tbkurikulum(nama_program_studi) {
                table = $("#tbkurikulum").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel'
                    ],
                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, "All"]
                    ],
                    processing: true,
                    lengthChange: true,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/matakuliah",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nama_program_studi: nama_program_studi,
                        },
                        dataSrc: function(json) {
                            return json;
                        }
                    },
                    columns: [{
                            data: null,
                            orderable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: 'tahun_kurikulum',
                            orderable: true
                        },
                        {
                            data: 'kode_matakuliah',
                            orderable: true
                        },
                        {
                            data: null,
                            orderable: true,
                            render: function(data, type, row) {
                                if (row.min_sks && row.min_sks != 0) {
                                    return row.nama_matakuliah + ' <b>(Min SKS: ' + row.min_sks +
                                        ')</b>';
                                } else {
                                    return row.nama_matakuliah;
                                }
                            }
                        },

                        {
                            data: 'sks_matakuliah',
                            orderable: true
                        },
                        {
                            data: 'smt_matakuliah',
                            orderable: true
                        },
                        {
                            data: 'nilai_huruf_akhir',
                            orderable: true
                        },
                        {
                            data: 'nama_program_studi',
                            orderable: true
                        },
                        {
                            data: null,
                            className: 'text-center',
                            orderable: false,
                            render: function(data, type, full, meta) {
                                return '<a href="javascript:void(0)" class="btn btn-info btn-edit"  data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-list"></i> RPS</a> | <a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id_matakuliah +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            }
                        },

                    ],
                    order: []
                });

                $('#tbkurikulum tbody').on('click', '.btn-edit', function() {
                    var table = $("#tbkurikulum").DataTable();
                    var row = table.row($(this).closest('tr'));
                    var data = row.data();

                    if (!data) {
                        console.error("Data row tidak ditemukan");
                        return;
                    }

                    var kode_prodi = data.kode_program_studi;
                    var id_matakuliah = data.id_matakuliah;
                    var nama_matakuliah = data.nama_matakuliah;
                    var kode_matakuliah = data.kode_matakuliah;
                    var sks_matakuliah = data.sks_matakuliah;

                    console.log("Row diklik:", data);

                    $('#kode_prodi').val(kode_prodi);
                    $('#kode_matakuliah').val(kode_matakuliah);
                    $('#id_matakuliah').val(id_matakuliah);
                    $('#nama_matakuliah').val(nama_matakuliah);
                    $('#sks_matakuliah').val(sks_matakuliah);
                    $('#modal_show_list_rps').modal('show');
                    $(".modal-body-show-list-rps #list_matakuliah").text(
                        'Matakuliah : ' + kode_matakuliah + ' - ' + nama_matakuliah + ' - ' + sks_matakuliah + ' SKS'
                    );

                    tblistrps(id_matakuliah);
                });
                
                $(document).off('submit', '#form_show_list_rps').on('submit', '#form_show_list_rps', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    form_data += '&session_nama=' + "{{ session('nama') }}";

                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/insert_rps_matakuliah",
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
                                showToastr('error', 'Error!', data.error);
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                $('#tblistrps').DataTable().ajax.reload(null, false);
                                // $('#emakul').val('').trigger('change');
                                // $('#nilai').val('').trigger('change');
                            }
                            $("#btsubmit").prop('disabled', false);
                        }
                    });
                });

                // edit
                $(document).off('submit', '#form_edit_pertemuan').on('submit', '#form_edit_pertemuan', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-rps-matkul",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            // $("#btsubmit").prop('disabled', true);
                        },
                        success: function(data) {
                            $("#btn_save_nilai").prop('disabled', false);
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                tableRPL = $("#tblistrps").DataTable()
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                $('#tblistrps').DataTable().ajax.reload(null, false); // refresh tabel RPL
                                $modalEdit.modal('hide');
                                $('#modal_edit_rps_pertemuan').on('hidden.bs.modal', function () {
                                $('body').removeClass('modal-open');
                                $('.modal-backdrop').remove();
                            });

                            }
                        }
                    })
                });
                // show data edit
                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    // setelah modal ditampilkan
                    $('#modal_edit').modal('show');
                    $('#ekode_program_studi').val(data['kode_prodi']);
                    $('#eid_matakuliah').val(data['id_matakuliah']);
                    $('#ekode_program_studi1').html(data['kode_prodi']);
                    $('#ekurikulum').val(data['tahun_kurikulum']);
                    $('#ekurikulum1').html(data['tahun_kurikulum']);
                    $('#ekode_matakuliah').val(data['kode_matakuliah']);
                    $('#ekode_fakultas').val(data['kode_fakultas']);
                    $('#ekode_matakuliah1').html(data['kode_matakuliah']);
                    $('#enama_program_studi').html(data['nama_program_studi']);
                    $('#enama_program_studi1').html(data['nama_program_studi']);
                    var namaProdi = (data['nama_program_studi'] || '').toString().trim().toLowerCase();
                    var penyelenggaraKode = data['kode_program_studi_penyelenggara'] || '';
                    var penyelenggaraNama = data['nama_program_studi_penyelenggara'] || '-';
                    var isUniversitas = namaProdi === 'universitas' || !!penyelenggaraKode ||
                        (programStudiUniversitasKode && data['kode_prodi'] == programStudiUniversitasKode);
                    ensureProgramStudiMaster(function() {
                        if (programStudiUniversitasKode && data['kode_prodi'] == programStudiUniversitasKode) {
                            isUniversitas = true;
                        }
                        if (isUniversitas && penyelenggaraKode && !data['kode_fakultas']) {
                            var prodiInfo = findProgramStudiByKode(penyelenggaraKode);
                            if (prodiInfo && prodiInfo.kode_fakultas) {
                                $('#ekode_fakultas').val(prodiInfo.kode_fakultas);
                            }
                        }
                        if (isUniversitas) {
                            $('#program_studi_penyelenggara_group').show();
                            $('#ekode_program_studi_penyelenggara').html(
                                buildProgramStudiOptions(penyelenggaraKode, false)
                            );
                            $('#enama_program_studi_penyelenggara1').html(penyelenggaraNama || '-');
                        } else {
                            $('#program_studi_penyelenggara_group').hide();
                            $('#ekode_program_studi_penyelenggara').html(
                                buildProgramStudiOptions('', false)
                            );
                            $('#ekode_program_studi_penyelenggara').val('');
                            $('#enama_program_studi_penyelenggara1').html('-');
                        }
                    });
                    $('#enama_matakuliah').val(data['nama_matakuliah']);
                    $('#enama_matakuliah1').html(data['nama_matakuliah']);
                    $('#enama_matakuliah_inggris').val(data['nama_matakuliah_inggris']);
                    $('#enama_matakuliah_inggris1').html(data['nama_matakuliah_inggris']);
                    $('#emin_sks').val(data['min_sks']);
                    $('#emin_sks1').html(data['min_sks']);
                    $('#esks_matakuliah').val(data['sks_matakuliah']);
                    $('#esks_matakuliah1').html(data['sks_matakuliah']);
                    $('#esemester').val(data['smt_matakuliah']);
                    $('#esemester1').html(data['smt_matakuliah']);
                    $('#ebobot_nilai').val(data['bobot_nilai']);
                    $('#ebobot_nilai1').html(data['bobot_nilai']);
                    $('#ekode_sifat_matakuliah').val(data['kode_sifat_matakuliah']);
                    $('#ekode_bayar').val(data['kode_bayar']);
                    $('#ekode_sifat_matakuliah').val(data['kode_sifat_matakuliah']);
                    $('#ekode_bayar1').html(data['kode_bayar']);
                    $(".modal-body #ekode_prodi").val(data['kode_prodi']);
                    $("#ekurikulum").empty().append('<option value="' + data['tahun_kurikulum'] + '">' +
                        data[
                            'tahun_kurikulum'] + '</option>').val(data['tahun_kurikulum']).trigger(
                        'change');
                    // handle bobot_nilai & nilai_huruf_akhir
                    if (data['bobot_nilai'] && data['nilai_huruf_akhir']) {
                        var option = new Option(data['nilai_huruf_akhir'], data['bobot_nilai'], true, true);
                        $('#ebobot_nilai').append(option).trigger('change');
                    }

                    if (data['kode_sifat_matakuliah'] == '1') {
                        $('#ekode_sifat_matakuliah1').html('Wajib');
                    } else if (data['kode_sifat_matakuliah'] == '2') {
                        $('#ekode_sifat_matakuliah1').html('Pilihan');
                    }
                    if (data['kode_sifat_matakuliah']) {
                        var sifatText = data['kode_sifat_matakuliah'] == '1' ? 'Wajib' : 'Pilihan';
                        var sifatOption = new Option(sifatText, data['kode_sifat_matakuliah'], true, true);
                        $("#esifatmatakuliah").empty().append(sifatOption).trigger('change');
                    }
                });

                // edit
                $('#form_edit').off('submit').on('submit', function(event) {
                    event.preventDefault();
                    if (!$('#program_studi_penyelenggara_group').is(':visible')) {
                        $('#ekode_program_studi_penyelenggara').val('');
                    }
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-matakuliah",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmit").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload(null, false);
                                $("#btsubmit").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_edit').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload(null, false);
                                $('#form_edit')[0].reset();
                                $("#btsubmit").prop('disabled', false);
                            }
                        }
                    })
                });

                $('#ekode_program_studi_penyelenggara').off('change').on('change', function() {
                    var selectedText = $('#ekode_program_studi_penyelenggara option:selected').text();
                    if (selectedText && selectedText !== '-Pilih Program Studi-') {
                        $('#enama_program_studi_penyelenggara1').html(selectedText);
                    } else {
                        $('#enama_program_studi_penyelenggara1').html('-');
                    }
                    var selectedKode = $('#ekode_program_studi_penyelenggara').val();
                    var prodiInfo = findProgramStudiByKode(selectedKode);
                    if (prodiInfo && prodiInfo.kode_fakultas) {
                        $('#ekode_fakultas').val(prodiInfo.kode_fakultas);
                    }
                });

                // hapus
                table.on('click', '.del[data-id]', function(e) {
                    e.preventDefault();
                    var id = $(this).data('id');
                    swal({
                        title: "Apa anda yakin?",
                        text: "Kamu tidak akan bisa mengembalikan data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Ya, hapus !",
                        cancelButtonText: "Tidak, batal !",
                        closeOnCancel: false
                    }, function(isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                url: "{{ config('setting.second_url') }}akademik/hapus-matakuliah",
                                type: 'GET',
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id_matakuliah: id
                                },
                                dataType: 'json',
                                success: function(data) {
                                    if (data.gagal) {
                                        showToastr('error', 'Error!', data.gagal);
                                    } else if (data.berhasil) {
                                        showToastr('success', 'Success!', data
                                        .berhasil);
                                        table.ajax.reload(null, false);
                                    }
                                }
                            })
                        } else {
                            swal("Cancelled", "Data kamu aman! :)", "error");
                        }
                    });
                });
            }

            var tdetail = $('#blanktable').DataTable({
                bInfo: false,
                bPaginate: false,
                bLengthChange: false,
                bFilter: false,
                //   select: true,      
                order: false,
                columns: [{
                        name: "no",
                        width: '1px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_parent",
                        width: '120px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '150px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '150px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '130px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '120px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '130px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '130px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '130px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '130px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '170px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '1px',
                        "sClass": "text-center",
                        orderable: false,
                        render: (data, type, row) => {
                            return '<a href="#" id="delrow"><i class="ti-trash"></i></a>';
                        }
                    }
                ],
                drawCallback: function() {
                    $('.selectkurikulum1').select2({
                        allowClear: true,
                        placeholder: '-Tahun-',
                        ajax: {
                            dataType: 'json',
                            url: "{{ config('setting.second_url') }}akademik/select-kurikulum",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            delay: 100,
                            data: function(params) {
                                var kd_prodi = $('#kode_prodi').val();
                                return {
                                    kode_prodi: kd_prodi,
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
                    }).on('selectkurikulum:select', function(evt) {
                        $(".selectkurikulum option:selected").val();
                    });

                    $('.selectsifatmatakuliah').select2({
                        allowClear: true,
                        placeholder: '-Sifat-',
                        ajax: {
                            dataType: 'json',
                            url: "{{ config('setting.second_url') }}akademik/select-sifatmatakuliah",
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
                    }).on('selectsifatmatakuliah:select', function(evt) {
                        $(".selectsifatmatakuliah option:selected").val();
                    });

                    $('.selectnilaimatakuliah').select2({
                        allowClear: true,
                        placeholder: '-Bobot Nilai-',
                        ajax: {
                            dataType: 'json',
                            url: "{{ config('setting.second_url') }}akademik/select-nilaimatakuliah",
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
                    }).on('selectnilaimatakuliah:select', function(evt) {
                        $(".selectnilaimatakuliah option:selected").val();
                    });
                }
            });

            $('#addrow').on('click', function() {
            var kode_prodi = $("#global_kode_prodi").val();
            var kode_fakultas = $("#global_kode_fakultas").val();
            var prodiOptions = buildProgramStudiOptions('', false);
            var penyelenggaraCell = '';
            if (isUniversitasAdd) {
                penyelenggaraCell = '<select class="form-control selectprodi_penyelenggara" style="width: 170px;" ' +
                    'name="kode_program_studi_penyelenggara[]">' + prodiOptions + '</select>';
            } else {
                penyelenggaraCell = '<input type="hidden" name="kode_program_studi_penyelenggara[]" value="">' +
                    '<span class="text-muted">-</span>';
            }

                tdetail.row.add([
                    '',
                    '<input type="hidden" name="kode_prodi" id="kode_prodi" value="'+ kode_prodi +'"><input type="hidden" name="kode_fakultas" id="kode_fakultas" value="'+ kode_fakultas +'"><select class="form-control selectkurikulum1" style="width: 120px;" name="tahun_kurikulum[]" id="tahun_kurikulum"></select>',
                    '<input class="form-control" type="text" style="width: 100px;" name="kode_matakuliah[]" id="kode_matakuliah">',
                    '<input class="form-control" type="text" style="width: 200px;" name="nama_matakuliah[]" id="nama_matakuliah">',
                    '<input class="form-control" type="text" style="width: 200px;" name="nama_matakuliah_inggris[]" id="nama_matakuliah_inggris">',
                    '<input class="form-control" type="number" style="width: 200px;" name="min_sks[]" id="min_sks">',
                    '<select class="form-control" style="width: 90px;" name="sks_matakuliah[]" id="sks_matakuliah"><option>SKS</option><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option><option value="9">9</option><option value="10">10</option><option value="20">20</option></select>',
                    '<select class="form-control" style="width: 90px;" name="smt_matakuliah[]" id="smt_matakuliah"><option>Semester</option><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option></select>',
                    '<select class="form-control selectnilaimatakuliah" style="width: 90px;" name="bobot_nilai[]" id="bobot_nilai"></select>',
                    '<select class="form-control selectsifatmatakuliah" style="width: 150px;" name="kode_sifat_matakuliah[]" id="kode_sifat_matakuliah"></select>',
                    '<div class="penyelenggara-col">' + penyelenggaraCell + '</div>'
                ]);
                // auto inc datatable
                tdetail.on('order.dt search.dt', function() {
                    tdetail.column(0, {
                        search: 'applied',
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }).draw();
            });

            tdetail.on('click', '#delrow', function() {
                tdetail.row($(this).parents('tr'))
                    .remove()
                    .draw();
            });


            $('#modal_add').on('hidden.bs.modal', function(e) {
                tdetail.clear().draw();
                $(".selectkurikulum1").val([]).trigger("change");
            });

            $('#modal_add').on('hidden.bs.modal', function(e) {
                tdetail.clear().draw();
                $(".selectsifatmatakuliah").val([]).trigger("change");
                $(".selectnilaimatakuliah").val([]).trigger("change");
            });
            $('#modal_add').on('shown.bs.modal', function(e) {
                if (isUniversitasAdd) {
                    $('.penyelenggara-col').show();
                } else {
                    $('.penyelenggara-col').hide();
                }
            });

            $('.eselectkurikulum').select2({
                allowClear: true,
                placeholder: '-Select Tahun-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/select-kurikulum",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    delay: 100,
                    data: function(params) {
                        var kd_prodi = $('#ekode_prodi').val();
                        return {
                            kode_prodi: kd_prodi,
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
            }).on('eselectkurikulum:select', function(evt) {
                $(".eselectkurikulum option:selected").val();
            });

            $('.eselectsifatmatakuliah').select2({
                allowClear: true,
                placeholder: '-Sifat-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/select-sifatmatakuliah",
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
            }).on('eselectsifatmatakuliah:select', function(evt) {
                $(".eselectsifatmatakuliah option:selected").val();
            });

            $('.eselectnilaimatakuliah').select2({
                allowClear: true,
                placeholder: '-Bobot Nilai-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/select-nilaimatakuliah",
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
            }).on('eselectnilaimatakuliah:select', function(evt) {
                $(".eselectnilaimatakuliah option:selected").val();
            });
            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-matakuliah",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json",
                    beforeSend: function() {
                        $("#btsubmit").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmit").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_add').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_add')[0].reset();
                            $("#btsubmit").prop('disabled', false);
                        }
                    }
                })
            });

            let tableRPS;

            function tblistrps(id_matakuliah) {
                tableRPS = $("#tblistrps").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel'
                    ],
                    processing: true,
                    lengthChange: true,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/list-RPS-matakuliah",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            id_matakuliah: id_matakuliah,
                        },
                        dataSrc: function(json) {
                            console.log("AJAX response:", json);
                            return json;
                        }
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'pertemuan'
                        },
                        {
                            data: 'deskripsi'
                        },

                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                return `
                                <a href="javascript:void(0)" class="text-info mr-10 bt_edit" data-dismiss="modal" data-row="${meta.row}" data-toggle="tooltip" data-original-title="Edit">
                                    <i class="ti-marker-alt"></i>
                                </a>
                                <a href="javascript:void(0)" class="text-danger del" data-id="${full.id_rps}" data-toggle="tooltip" title="Hapus">
                                    <i class="ti-trash"></i>
                                </a>
                                `;
                            }
                        },


                    ],
                    order: []

                });

                // hapus
                tableRPS.on('click', '.del[data-id]', function(e) {
                    e.preventDefault();
                    var id = $(this).data('id');
                    swal({
                        title: "Apa anda yakin?",
                        text: "Kamu tidak akan bisa mengembalikan data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Ya, hapus !",
                        cancelButtonText: "Tidak, batal !",
                        closeOnCancel: false
                    }, function(isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                url: "{{ config('setting.second_url') }}akademik/hapus-rps-matakuliah",
                                type: 'GET',
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id: id
                                },
                                dataType: 'json',
                                success: function(data) {
                                    if (data.gagal) {
                                        showToastr('error', 'Error!', data.gagal);
                                    } else if (data.berhasil) {
                                        showToastr('success', 'Success!', data
                                            .berhasil);
                                        tableRPS.ajax.reload();
                                    }
                                }
                            })
                        } else {
                            swal("Cancelled", "Data kamu aman! :)", "error");
                        }
                    });
                });

                $('#tblistrps tbody').on('click', '.bt_edit', function() {
                    var rowIndex = $(this).data('row');
                    var row = tableRPS.row(rowIndex).node();
                    var data = $("#tblistrps").DataTable().row(row).data();
                    var kodeMataKuliah = data.kode_matakuliah;
                    var id_matakuliah = data.id_matakuliah;
                    var pertemuan = data.pertemuan;
                    var deskripsi = data.deskripsi;
                    var mataKuliah = data.nama_matakuliah;
                    var id_rps = data.id_rps;
                    var id_matakuliah = data.id_matakuliah;
                    $('#eid_rps').val(id_rps);
                    $('#ekode_matakuliah').val(id_matakuliah);
                    $('#eid_matakuliah_rps').val(id_matakuliah);
                    $('#epertemuan').val(pertemuan);
                    $('#edeskripsi').val(deskripsi);
                    // $('#field_mata_kuliah').val(kodeMataKuliah + "-" + mataKuliah);
                    $(".modal-body-show-matkul #field_mata_kuliah").text(
                        'Matakuliah : ' + kodeMataKuliah + ' - ' + mataKuliah
                    );


                    // Enable input jika perlu
                    $(row).find('.nilai-input').prop('disabled', false).focus();
                    // ✅ Buka modal baru (misalnya #modal_edit)
                    $('#modal_edit_rps_pertemuan').modal('show');
                });
                // Pastikan modal edit tidak tumpang tindih dengan modal utama
                $('#btn_close, #btn_cancel_nilai, #btn_save_nilai').on('click', function() {
                    $('#modal_edit_rps_pertemuan').modal('hide');
                    setTimeout(function () {
                        $('#modal_show_list_rps').modal('show');
                    }, 300);
                });

            }


        });
    </script>
@stop
