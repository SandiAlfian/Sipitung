<script>
    $(function(e) {
        var calendar = $("#calendar").calendarGC({
            dayBegin: 1,
            prevIcon: '&#x3c;',
            nextIcon: '&#x3e;',
            dayNames: ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"],
            onPrevMonth: function(e) {
                console.log("prev");
                console.log(e);
            },
            onNextMonth: function(e) {
                console.log("next");
                console.log(e);
            },
            events: getAgenda(),
            onclickDate: function(e, data) {
                console.log(e, data);
                console.log(data.datejs);
                var date = new Date(data.datejs);
                var year = date.getFullYear();
                var month = date.getMonth() + 1;
                var day = date.getDate();

                var formattedDate = year + '-' + month + '-' + day;

                $("#modal-daftar").modal('show');
                $('#daftar-content').html(''); // leave this div blank
                $('#modal-loader').show(); // load ajax loader on button click
                $('#modal-content').show(); // load ajax loader on button click

                $.ajax({
                        url: '<?php echo site_url('agenda/kalender/daftarAgenda'); ?>',
                        type: 'POST',
                        data: {
                            tanggal : formattedDate,
                            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                        },
                        dataType: 'html'
                    })
                    .done(function(data) {
                        //console.log(data); 
                        $('#daftar-content').html(''); // blank before load.
                        $('#daftar-content').html(data); // load here
                        $('#tanggal-daftar').html(''); // load here
                        $('#modal-loader').hide(); // hide loader  
                    })
                    .fail(function() {
                        $('#daftar-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                        $('#modal-loader').hide();
                    });

                console.log(formattedDate);
            }
        });
    });




    function getAgenda() {
        var events = [];

        <?php foreach ($agenda as $day) : ?>
            events.push({
                date: new Date("<?= $day->tanggal ?>"),
                eventName: "<div class='truncate-text'><?= $day->agenda ?></div> <br> Jam : <?= date('H:i', strtotime($day->jam)) ?> <br><div class='truncate-text'> lokasi : <?= $day->tempat ?><div>",
                className: "badge badge-event",
                eventColor: "<?= $day->warna ?>",
                onclick(e, data) {
                    // alert('DIBUAT POPUP DETAIL NANTI');

                    $("#modal-detail").modal('show');
                    $('#detail-content').html(''); // leave this div blank
                    $('#modal-loader').show(); // load ajax loader on button click
                    $('#modal-content').show(); // load ajax loader on button click

                    $.ajax({
                            url: '<?php echo site_url('agenda/kalender/detailAgenda'); ?>',
                            type: 'POST',
                            data: {
                                'id': '<?= $day->id ?>',
                                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                            },
                            dataType: 'html'
                        })
                        .done(function(data) {
                            //console.log(data); 
                            $('#detail-content').html(''); // blank before load.
                            $('#detail-content').html(data); // load here
                            $('#modal-loader').hide(); // hide loader  
                        })
                        .fail(function() {
                            $('#detail-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
                            $('#modal-loader').hide();
                        });
                },
                dateColor: "<?= $day->warna ?>",
            });
        <?php endforeach; ?>

        return events;
    }
</script>