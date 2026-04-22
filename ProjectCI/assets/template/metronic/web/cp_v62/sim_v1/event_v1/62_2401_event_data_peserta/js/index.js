$(document).ready(function () {
    const query = d => {
        d[`${csrf_token_name}`] = `${csrf_token_hash}`;
    };
    const initiateDatatables = () => {
        table = $('#table_master_event').DataTable({
            columnDefs: [
                {
                    targets: '_all',
                    className: "text-center"
                }
            ],
            language: {
                lengthMenu: 'Tampilkan _MENU_ data',
                zeroRecords: 'Tidak ada data untuk ditampilkan.',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Informasi belum tersedia.',
                infoFiltered: '(difilter dari _MAX_ total data)'
            },
            oLanguage: {
                sSearch: 'Cari:'
            },
            dom:
                "<'row mb-2'" +
                "<'col-sm-6 d-flex align-items-center justify-conten-start dt-toolbar'l>" +
                "<'col-sm-6 d-flex align-items-center justify-content-end dt-toolbar'f>" +
                ">" +
                "<'table-responsive'tr>" +
                "<'row'" +
                "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
                "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
                ">",

            scrollX: true,
            processing: true,
            serverSide: true,
            ordering: true,
            order: [[1, 'asc']],
            width: '100%',
            ajax: {
                url: `${target}/json_master_data`,
                type: 'POST',
                data: query,

            },
            drawCallback: function (res) {
                csrf_token_hash = res?.json?.csrf_token_hash;
                hideOverlay()
            }

        })
    }

    const initiateDatatablesPeserta = () => {
        table = $('#table_data_peserta').DataTable({
            columnDefs: [
                {
                    targets: '_all',
                    className: "text-center"
                }
            ],
            language: {
                lengthMenu: 'Tampilkan _MENU_ data',
                zeroRecords: 'Tidak ada data untuk ditampilkan.',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Informasi belum tersedia.',
                infoFiltered: '(difilter dari _MAX_ total data)'
            },
            oLanguage: {
                sSearch: 'Cari:'
            },
            dom:
                "<'row mb-2'" +
                "<'col-sm-6 d-flex align-items-center justify-conten-start dt-toolbar'l>" +
                "<'col-sm-6 d-flex align-items-center justify-content-end dt-toolbar'f>" +
                ">" +
                "<'table-responsive'tr>" +
                "<'row'" +
                "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
                "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
                ">",

            scrollX: true,
            processing: true,
            serverSide: true,
            ordering: true,
            order: [[1, 'asc']],
            width: '100%',
            ajax: {
                url: `${target}/json_data_peserta`,
                type: 'POST',
                data: query,

            },
            drawCallback: function (res) {
                csrf_token_hash = res?.json?.csrf_token_hash;
                hideOverlay()
            }

        })
    }

    initiateDatatables();
    initiateDatatablesPeserta();

    $(document).on('click', '.delete', function (e) {
        e.preventDefault();
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus data!',
            text: 'Apakah anda yakin akan menghapus data ini?',
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: '#f1416c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Kirim',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                showOverlay('Proses menghapus data . . .');
                $.ajax({
                    url: `${target}/process_delete`,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        id: id,
                        [`${csrf_token_name}`]: csrf_token_hash
                    },
                    success: data => {
                        hideOverlay();
                        csrf_token_hash = data.csrf_token_hash;
                        if (data.status == 200) {
                            alert(data.message);
                            $('#table_data_peserta').DataTable().ajax.reload();
                            $('#table_master_event').DataTable().ajax.reload();
                        } else {
                            alert(data.message);
                        }
                    },
                    error: e => {
                        hideOverlay();
                        alert(e.responseJSON.message);
                    }
                });
            }
        });
    });
});
