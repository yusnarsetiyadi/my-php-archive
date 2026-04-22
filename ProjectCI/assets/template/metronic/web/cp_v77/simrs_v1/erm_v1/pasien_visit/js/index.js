$(document).ready(function () {
    
    const initiateDatatables = () => {
      table = $('#table_absensi').DataTable({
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
            data: "id_dept",
            render: function (data, type, row) {
              return data !== null ? data : "-";
            },
          },
          {
            data: "nama_dept",
            render: function (data, type, row) {
              return data !== null ? data : "-";
            },
          },
          {
            data: "no_visit",
            render: function (data, type, row) {
              return data !== null ? data : "-";
            },
          },
          {
            data: "id_pasien_registrasi",
            render: function (data, type, row) {
              return data !== null ? data : "-";
            },
          },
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
          type: 'GET',
          data: function(data){
            data[`${csrf_token_name}`] = csrf_token_hash;
          }
        },
        drawCallback: function (data) {
          csrf_token_hash = data.json.csrf_token_hash;
          hideOverlay()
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
              [`${csrf_token_name}`]: csrf_token_hash,
              id : id,
            },
            success: data => {
              hideOverlay()
  
              if (data.status == 200) {
                alert(data.message);
                csrf_token_hash = data.csrf_token_hash;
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

    $('#export_pdf').on('click', function () {
      window.open(`${target}/pdf`, '_blank')
    })
  
    $('#export_excel').on('click', function () {
      location.href = `${target}/excel`
    })
  
})