@extends('layout')
@section('css')
    <style>
        table.dataTable th,
        table.dataTable td {
            padding: 3px 6px;
            font-size: 0.8em;
            /* e.g. change 8x to 4px here */
        }

        /* styling kecil untuk tampilan kalender */
        .calendar-item {
            border: 0;
            background: transparent;
            padding-left: 0.25rem;
            padding-right: 0.25rem;
        }

        .calendar-badge {
            width: 36px;
            height: 36px;
            border-radius: 6px;
            flex: 0 0 36px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        }

        /* kalau ingin badge bulat, gunakan:
                                                        .calendar-badge { border-radius: 50%; }
                                                        */
    </style>

@endsection
@section('content')
    <div class="container-full">
        <!-- Main content -->
        <section class="content">
            <div class="row" id="here">
                <div class="col-xl-8 col-12">
                    <input class="form-control" type="hidden" value="{{ $session_tahun }}" name="session_tahun"
                        id="session_tahun">
                    <input class="form-control" type="hidden" value="{{ $session_semester }}" name="session_semester"
                        id="session_semester">

                    {{-- <!-- Tambahkan script kecil untuk menampilkan modal hanya jika tipe = Mahasiswa.
                                                 Hapus atau komentari $('#modalPengumuman').modal('show'); yang ada di script-master. -->
                    <script type="text/javascript">
                        $(function() {
                            var tipe = "{{ Session::get('tipe') }}";
                            if (tipe === 'Mahasiswa') {
                                $('#modalPengumuman').modal('show');
                            }
                        });
                    </script> --}}

                    <div class="box bg-primary-light">
                        <div class="box-body d-flex px-0">
                            <div class="flex-grow-1 p-30 flex-grow-1 bg-img dask-bg bg-none-md"
                                style="background-position: right bottom; background-size: auto 100%; background-image: url(../images/svg-icon/color-svg/custom-1.svg)">
                                <form id="form_tahunakademik" method="GET">
                                    <div class="row">
                                        <div class="col-8 col-xl-6">
                                            <h2>Selamat Datang,</h2>

                                            <p class="text-dark my-10 font-size-16"><strong
                                                    class="text-warning">{{ $session_nama }}</strong>
                                            </p>
                                            @if (Session::get('tipe') == 'Mahasiswa')
                                                @php
                                                    $nowali = Session::get('nowali');
                                                    // pastikan nomor dimulai dengan 62
                                                    if ($nowali && substr($nowali, 0, 1) === '0') {
                                                        $nowali = '62' . substr($nowali, 1);
                                                    }
                                                    $waUrl = $nowali ? 'https://wa.me/' . $nowali : '#';
                                                @endphp
                                                <p class="text-dark my-10 font-size-16"><strong class="text-success">Dosen
                                                        Wali : {{ Session::get('dosenwali') }}</strong>
                                                    @if (Session::get('nowali'))
                                                        <br><a href="{{ $waUrl }}" target="_blank"
                                                            class="text-success ml-1" title="Chat via WhatsApp"><i
                                                                class="fa fa-whatsapp"></i>

                                                            <small>{{ Session::get('nowali') }} (Klik disini)</small>
                                                        </a>
                                                    @endif
                                                </p>
                                            @endif

                                            {{-- @if (Session::get('tipe') == 'Pegawai') 
                                                <p class="text-dark my-10 font-size-16">
                                                    Sesuaikan <strong class="text-warning">Tahun Akademik</strong> pilihanmu!
                                                </p>
                                                <p class="mb-2 text-dark my-10 font-size-16">
                                                    <select class="form-control selecttahunakademik" style="width: 100%;" name="tahunakademik" id="tahunakademik"></select>
                                                </p>
                                                <p>
                                                    <button type="submit" class="btn btn-sm btn-rounded btn-primary btn-outline"><i class="ti-reload"></i> Pilih
                                                    </button>
                                                </p>
                                            @endif --}}





                                        </div>
                                        <div class="col-8 col-xl-6"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- <p>Session akses_lengkap: {{ Session::get('akses_lengkap') ? 'true' : 'false' }}</p> -->

                    @if (Session::get('tipe') == 'Dosen' && Session::get('data_complete') === false)
                        <div class="alert alert-warning">
                            <strong>Perhatian!</strong> Anda tidak memiliki akses ke menu lainnya sebelum melengkapi data
                            diri Anda.<br>
                            Silakan lengkapi data Anda melalui menu <b><a class=""
                                    href="{{ route('dsneditprofil') }}">Edit Profil</a></b>.
                        </div>
                    @endif
                    <div class="box bg-transparent no-shadow mb-0">
                        <div class="box-header no-border">
                            <h4 class="box-title">Kalender Akademik</h4>
                            <div class="box-controls pull-right d-md-flex d-none">
                                <a href="#" id="nama_tahun_akademik">{{ $session_nama_tahunakademik }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="box">
                        <div class="box-body py-0" id="calendar">

                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-12">

                    <h4 class="box-title">Informasi Kontak</h4>
                    <div class="box">
                        <div class="box-body bg-info-light">
                            <h5 class="text-primary">Admin Bagian Akademik</h5>
                            <a href="https://wa.me/+6288216108940" class="text-dark my-10 font-size-11"
                                target="_blank"><strong class="text-warning"><i class="fa fa-phone"></i>
                                    0882-1610-8940</strong>
                            </a><br><br>
                            <h5 class="text-primary">Admin Bagian Keuangan</h5>
                            <a href="https://wa.me/+6288805389075" class="text-dark my-10 font-size-11"
                                target="_blank"><strong class="text-warning"><i class="fa fa-phone"></i>
                                    0888-0538-9075</strong>
                            </a>

                        </div>
                    </div>
                    <h4 class="box-title">Keterangan</h4>
                    <div class="box">
                        <div class="box-body bg-primary-light">
                            <div class="box no-shadow mb-0">
                                <div class="box-body px-0 py-0 pt-0" id="tabel_kalenderakademik">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="box mt-4">
                        <div class="box-header bg-danger-light">
                            <h4 class="box-title text-danger">Tagihan Belum Lunas</h4>
                        </div>
                        <div class="box-body" id="tagihan-beranda">
                            <p class="text-muted">Memuat tagihan...</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- /.content -->
    </div>

    <!-- Modal Pengumuman -->
    <div class="modal fade" id="modalPengumuman" tabindex="-1" role="dialog" aria-labelledby="modalPengumumanLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPengumumanLabel">Pengumuman</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('imageup45/pengumumanmhs.png') }}" class="img-fluid" alt="Pengumuman"
                        style="max-width:420px; height:auto;">
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            // Show modal when page loads
            // $('#modalPengumuman').modal('show');
            var tipe = "{{ Session::get('tipe') }}";
            if (tipe === 'Mahasiswa') {
                $('#modalPengumuman').modal('show');
            }

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var tipe = "{{ Session::get('tipe') }}";
            var session_tahun = $('#session_tahun').val();
            var session_semester = $('#session_semester').val();

            function formatRupiah(angka, prefix) {
                let number_string = angka.replace(/[^\d]/g, '').toString();
                let split = number_string.split(',');
                let sisa = split[0].length % 3;
                let rupiah = split[0].substr(0, sisa);
                let ribuan = split[0].substr(sisa).match(/\d{3}/g);

                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
                return prefix ? prefix + ' ' + rupiah : rupiah;
            }


            if (tipe === 'Mahasiswa') {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}mahasiswa/tampilstatuspembayaran",
                    headers: {
                        Authorization: 'Bearer ' + token,
                        username: userlogin
                    },
                    data: {
                        nim: userlogin
                    },
                    success: function(result) {
                        let s = '';
                        let count = 0;

                        result.forEach((item, i) => {
                            if (item.status == '0') { // hanya tagihan belum lunas
                                count++;
                                const smthrf = item.semester == '1' ? 'Ganjil' : 'Genap';
                                const jumlahTagihan = formatRupiah(item.biaya.toString(),
                                    'Rp.');
                                const jatuhTempo = item.jatuh_tempo || '-';

                                s += `
                        <div class="mb-2 p-2 border rounded bg-light">
                            <div><b>${item.nama_biaya}</b> (${item.tahun} ${smthrf})</div>
                            <div>Jumlah: ${jumlahTagihan}</div>
                        </div>
                    `;
                            }
                        });

                        if (count === 0) {
                            s = '<p class="text-muted">Tidak ada tagihan yang belum lunas.</p>';
                        }

                        $('#tagihan-beranda').html(s);
                    }
                });
            }


            function home_kalenderakademik() {
                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        tahun: session_tahun,
                        semester: session_semester
                    },
                    url: "{{ config('setting.second_url') }}akademik/home-kalenderakademik",
                    success: function(result) {
                        // helper untuk aman output
                        function escapeHtml(text) {
                            if (text === null || text === undefined) return '';
                            return String(text)
                                .replace(/&/g, '&amp;')
                                .replace(/</g, '&lt;')
                                .replace(/>/g, '&gt;')
                                .replace(/"/g, '&quot;')
                                .replace(/'/g, '&#039;');
                        }

                        // jika result bukan array, kosongkan
                        if (!Array.isArray(result) || result.length === 0) {
                            $('#tabel_kalenderakademik').html(
                                '<div class="text-muted small">Tidak ada kegiatan.</div>');
                            return;
                        }

                        // bangun HTML sebagai satu kontainer list-group
                        var html = '<div class="list-group">';
                        for (var i = 0; i < result.length; i++) {
                            var item = result[i];

                            // filter sesuai kondisi Anda
                            if (item.kode_kegiatan_akademik == '22' && tipe == 'Mahasiswa') {
                                continue;
                            }

                            var warna = escapeHtml(item.background) || '#6c757d';
                            var nama = escapeHtml(item.nm_kegiatan);
                            var tglMulai = escapeHtml(item.tanggal_mulailook);
                            var tglAkhir = escapeHtml(item.tanggal_akhirlook);

                            html +=
                                '<div class="list-group-item py-2 d-flex align-items-start calendar-item">' +
                                '<div class="calendar-badge mr-3" title="' + nama +
                                '" style="background:' + warna + '"></div>' +
                                '<div class="flex-fill">' +
                                '<div class="font-weight-bold small mb-1" style="line-height:1.1;">' +
                                nama + '</div>' +
                                '<div class="small text-warning" style="line-height:1;">(' + tglMulai +
                                ' s/d ' + tglAkhir + ')</div>' +
                                '</div>' +
                                '</div>';
                        }
                        html += '</div>';

                        $('#tabel_kalenderakademik').html(html);
                    },
                    error: function(xhr, status, err) {
                        console.error('home_kalenderakademik error:', status, err);
                        $('#tabel_kalenderakademik').html(
                            '<div class="text-danger small">Gagal memuat data kalender.</div>');
                    }
                });
            }

            home_kalenderakademik();



            // function make_session_depan(a) {
            //     $.ajax({
            //         url:"{{ route('make_session') }}",
            //         method:"GET",
            //         data:a,
            //         dataType:"json",
            //         success: function(result) {
            //             location.reload();
            //         }
            //     })
            // }

            // $('#form_tahunakademik').on('submit', function(event){
            //       event.preventDefault();
            //       var form_data = $(this).serialize();
            //       $.ajax({
            //           url:"{{ config('setting.second_url') }}akademik/change-session-tahunakademik",
            //           method:"GET",
            //           data:form_data,
            //           dataType:"json",
            //           beforeSend: function() {
            //             $("#btsubmit").prop('disabled', true);
            //           },
            //           success:function(data)
            //           {
            //               if(data.error){
            //                 showToastr('error', 'Error!', data.error);  
            //                   $("#btsubmit").prop('disabled', false);                                         
            //               }
            //               else if(data.success){ 
            //                 showToastr('success', 'Success!', data.success);   
            //                 $("#btsubmit").prop('disabled', false);
            //                 make_session_depan(form_data);

            //             }                                   
            //           }              
            //       })                     
            //   });

            var clg = [];
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    tahun: session_tahun,
                    semester: session_semester
                },
                url: "{{ config('setting.second_url') }}akademik/home-kalenderakademikbase",
                success: function(result) {
                    var s = '';
                    var jml = result.length;

                    for (i = 0; i < jml; i++) {
                        // s = s +
                        //     '{title:' +
                        //     result[i].nama_kegiatan +
                        //     ',start' +
                        //     result[i].tanggal_mulai +
                        //     ',end' +
                        //     result[i].tanggal_selesai + ',backgroundColor' + result[i].background +
                        //     '},'
                        if (result[i].kode_kegiatan_akademik == '22' && tipe == 'Mahasiswa') {
                            // kosongan koyo bakso
                        } else {
                            clg.push({
                                title: result[i].nama_kegiatan,
                                start: result[i].tanggal_mulai,
                                end: result[i].tanggal_akhir,
                                backgroundColor: result[i].background
                            });
                        }
                    }
                    var CalendarApp = function() {
                        this.$body = $("body")
                        this.$calendar = $('#calendar'),
                            this.$event = ('#external-events div.external-event'),
                            this.$categoryForm = $('#add-new-events form'),
                            this.$extEvents = $('#external-events'),
                            this.$modal = $('#my-event'),
                            this.$saveCategoryBtn = $('.save-category'),
                            this.$calendarObj = null
                    };


                    /* on drop */
                    CalendarApp.prototype.onDrop = function(eventObj, date) {
                            var $this = this;
                            // retrieve the dropped element's stored Event Object
                            var originalEventObject = eventObj.data('eventObject');
                            var $categoryClass = eventObj.attr('data-class');
                            // we need to copy it, so that multiple events don't have a reference to the same object
                            var copiedEventObject = $.extend({}, originalEventObject);
                            // assign it the date that was reported
                            copiedEventObject.start = date;
                            if ($categoryClass)
                                copiedEventObject['className'] = [$categoryClass];
                            // render the event on the calendar
                            $this.$calendar.fullCalendar('renderEvent', copiedEventObject, true);
                            // is the "remove after drop" checkbox checked?
                            if ($('#drop-remove').is(':checked')) {
                                // if so, remove the element from the "Draggable Events" list
                                eventObj.remove();
                            }
                        },
                        /* on click on event */
                        CalendarApp.prototype.onEventClick = function(calEvent, jsEvent, view) {
                            var $this = this;
                            var form = $("<form></form>");
                            form.append("<label>Change event name</label>");
                            form.append(
                                "<div class='input-group'><input class='form-control' type=text value='" +
                                calEvent
                                .title +
                                "' /><span class='input-group-btn'><button type='submit' class='btn btn-success waves-effect waves-light'><i class='fa fa-check'></i> Save</button></span></div>"
                            );
                            $this.$modal.modal({
                                backdrop: 'static'
                            });
                            $this.$modal.find('.delete-event').show().end().find('.save-event').hide()
                                .end().find(
                                    '.modal-body')
                                .empty().prepend(form).end().find('.delete-event').unbind('click')
                                .click(function() {
                                    $this.$calendarObj.fullCalendar('removeEvents', function(ev) {
                                        return (ev._id == calEvent._id);
                                    });
                                    $this.$modal.modal('hide');
                                });
                            $this.$modal.find('form').on('submit', function() {
                                calEvent.title = form.find("input[type=text]").val();
                                $this.$calendarObj.fullCalendar('updateEvent', calEvent);
                                $this.$modal.modal('hide');
                                return false;
                            });
                        },
                        /* on select */
                        CalendarApp.prototype.onSelect = function(start, end, allDay) {
                            var $this = this;
                            $this.$modal.modal({
                                backdrop: 'static'
                            });
                            var form = $("<form></form>");
                            form.append("<div class='row'></div>");
                            form.find(".row")
                                .append(
                                    "<div class='col-md-6'><div class='form-group'><label class='control-label'>Event Name</label><input class='form-control' placeholder='Insert Event Name' type='text' name='title'/></div></div>"
                                )
                                .append(
                                    "<div class='col-md-6'><div class='form-group'><label class='control-label'>Category</label><select class='form-control' name='category'></select></div></div>"
                                )
                                .find("select[name='category']")
                                .append("<option value='bg-danger'>Danger</option>")
                                .append("<option value='bg-success'>Success</option>")
                                .append("<option value='bg-purple'>Purple</option>")
                                .append("<option value='bg-primary'>Primary</option>")
                                .append("<option value='bg-pink'>Pink</option>")
                                .append("<option value='bg-info'>Info</option>")
                                .append("<option value='bg-primary'>Warning</option></div></div>");
                            $this.$modal.find('.delete-event').hide().end().find('.save-event').show()
                                .end().find(
                                    '.modal-body')
                                .empty().prepend(form).end().find('.save-event').unbind('click').click(
                                    function() {
                                        form.submit();
                                    });
                            $this.$modal.find('form').on('submit', function() {
                                var title = form.find("input[name='title']").val();
                                var beginning = form.find("input[name='beginning']").val();
                                var ending = form.find("input[name='ending']").val();
                                var categoryClass = form.find(
                                    "select[name='category'] option:checked").val();
                                if (title !== null && title.length != 0) {
                                    $this.$calendarObj.fullCalendar('renderEvent', {
                                        title: title,
                                        start: start,
                                        end: end,
                                        allDay: false,
                                        className: categoryClass
                                    }, true);
                                    $this.$modal.modal('hide');
                                } else {
                                    alert('You have to give a title to your event');
                                }
                                return false;

                            });
                            $this.$calendarObj.fullCalendar('unselect');
                        },
                        CalendarApp.prototype.enableDrag = function() {
                            //init events
                            $(this.$event).each(function() {
                                // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
                                // it doesn't need to have a start or end
                                var eventObject = {
                                    title: $.trim($(this)
                                        .text()
                                    ) // use the element's text as the event title
                                };
                                // store the Event Object in the DOM element so we can get to it later
                                $(this).data('eventObject', eventObject);
                                // make the event draggable using jQuery UI
                                $(this).draggable({
                                    zIndex: 999999,
                                    revert: true, // will cause the event to go back to its
                                    revertDuration: 0 //  original position after the drag
                                });
                            });
                        }
                    /* Initializing */
                    CalendarApp.prototype.init = function() {
                            this.enableDrag();
                            /*  Initialize the calendar  */
                            var date = new Date();
                            var d = date.getDate();
                            var m = date.getMonth();
                            var y = date.getFullYear();
                            var form = '';
                            var today = new Date($.now());

                            var defaultEvents = clg;

                            // {
                            //     title: 'This is your birthday',
                            //     start: '2022-03-08',
                            //     end: '2022-03-15',
                            //     // style: '#0786e9',
                            //     backgroundColor: "#0786e9",
                            // },

                            var $this = this;
                            $this.$calendarObj = $this.$calendar.fullCalendar({
                                slotDuration: '00:15:00',
                                /* If we want to split day time each 15minutes */
                                minTime: '08:00:00',
                                maxTime: '19:00:00',
                                defaultView: 'month',
                                handleWindowResize: true,

                                header: {
                                    left: 'prev,next today',
                                    center: 'title',
                                    right: 'month,agendaWeek,agendaDay'
                                },
                                events: defaultEvents,
                                editable: true,
                                droppable: true, // this allows things to be dropped onto the calendar !!!
                                eventLimit: true, // allow "more" link when too many events
                                selectable: true,
                                drop: function(date) {
                                    $this.onDrop($(this), date);
                                },
                                select: function(start, end, allDay) {
                                    $this.onSelect(start, end, allDay);
                                },
                                eventClick: function(calEvent, jsEvent, view) {
                                    $this.onEventClick(calEvent, jsEvent, view);
                                }

                            });

                            //on new event
                            this.$saveCategoryBtn.on('click', function() {
                                var categoryName = $this.$categoryForm.find(
                                    "input[name='category-name']").val();
                                var categoryColor = $this.$categoryForm.find(
                                    "select[name='category-color']").val();
                                if (categoryName !== null && categoryName.length != 0) {
                                    $this.$extEvents.append(
                                        '<div class="m-15 external-event bg-' +
                                        categoryColor +
                                        '" data-class="bg-' + categoryColor +
                                        '" style="position: relative;"><i class="fa fa-hand-o-right"></i>' +
                                        categoryName + '</div>')
                                    $this.enableDrag();
                                }

                            });
                        },

                        //init CalendarApp
                        $.CalendarApp = new CalendarApp, $.CalendarApp.Constructor = CalendarApp
                    $.CalendarApp.init()


                }
            })




        });
    </script>


@stop
