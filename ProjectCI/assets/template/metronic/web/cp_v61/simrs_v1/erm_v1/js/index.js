$(document).ready(function () {

    const initiateDatatables = () => {
        // const target = 'get_data';

        if ($.fn.DataTable.isDataTable('#table_stats_icd')) {
            $('#table_stats_icd').DataTable().destroy();
        }

        table = $('#table_stats_icd').DataTable({
            columnDefs: [
                {
                    targets: '_all',
                    className: "text-center"
                }
            ],
            columns: [
                {
                    data: "no",
                    orderable: false,
                    searchable: false,
                },
                {
                    data: "action",
                    orderable: false,
                    searchable: false,
                },
                {
                    data: "periode",
                    render: function (data, type, row) {
                        return data !== null ? data : "-";
                    },
                },
                {
                    data: "tipe",
                    render: function (data, type, row) {
                        return data !== null ? data : "-";
                    },
                },
                {
                    data: "icd10_kode",
                    render: function (data, type, row) {
                        return data !== null ? data : "-";
                    },
                },
                {
                    data: "icd10_nama",
                    render: function (data, type, row) {
                        return data !== null ? data : "-";
                    },
                },
                {
                    data: "icd10_jumlah",
                    render: function (data, type, row) {
                        return data !== null ? data : "-";
                    },
                },
                {
                    data: "icd10_presentase",
                    render: function (data, type, row) {
                        return data !== null ? data : "-";
                    },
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
            ordering: false,
            width: '100%',
            ajax: {
                url: `${target}/get_data`,
                type: 'POST',
                dataSrc: function (json) {
                    debugger;
                    console.log('Data received:', json);
                    return json.data;
                },
                error: function (xhr, error, thrown) {
                    debugger;
                    console.log('Error :', error);
                    console.error('AJAX error:', error);
                }
            },
            drawCallback: function (settings) {
                hideOverlay();
                console.log('DataTables drawCallback', settings);
            }
            
        })
    }

    initiateDatatables()

    $(document).on('click', '.delete', function (e) {
        e.preventDefault()
    
        let id = $(this).data('id')
    
        Swal.fire({
          title: 'Hapus data!',
          text: 'Apakah anda yakin akan menghapus data ini ?',
          icon: 'warning',
          showCancelButton: true,
          reverseButtons: true,
          confirmButtonColor: '#f1416c',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Kirim',
          cancelButtonText: 'Batal'
        }).then(result => {
          if (result.isConfirmed) {
            showOverlay('Proses menghapus data . . .')
    
            $.ajax({
              url: `${target}/process_delete`,
              method: 'POST',
              dataType: 'json',
              data: {
                id : id
              },
              success: data => {
                hideOverlay()
                if (data.status == 200) {
                  alert(data.message);
                  table.ajax.reload()
                } else {
                  alert(data.message);
                }
              },
              error: e => {
                hideOverlay();
                alert(e.responseJSON.message);
              }
            })
          }
        })
    })

})