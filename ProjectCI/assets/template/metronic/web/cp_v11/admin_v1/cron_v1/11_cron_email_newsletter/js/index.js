$(document).ready(function () {    
    const initiateDatatables = () => {
      table = $('#table_log_newsletter').DataTable({
        columnDefs: [
            {
              targets: "_all",
              className: "text-center",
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
        width: '100%',
        ajax: {
            url: `${target}/get_data`,
            type: 'GET',
            data: function (data) {
                data.company = $('#company_filter').val()                
            },        
        },
        drawCallback: function (res) {
            csrf_token_hash = res?.json?.csrf_token_hash;
            hideOverlay()
        }
      })
    }

    initiateDatatables()

    $('#company').select2()
    $('#newsletter').select2()
    $('#company_filter').select2()
    
    $('#company_filter').on('change', function() {
        $('#table_log_newsletter').DataTable().ajax.reload();        
    })
    
    $('#reset_filter').on('click', function() {
        $('#company_filter').val('').trigger('change')
        $('#table_log_newsletter').DataTable().ajax.reload();        
    })

    $('#export_pdf').on('click', function () {
        window.open(`${target}/pdf`, '_blank')
    })
  
    $('#export_excel').on('click', function () {
        location.href = `${target}/excel`
    })

    $('#form-sent-email').on('submit', function(e) {
        e.preventDefault();            
        $.ajax({
            url: `${target}/sent_newsletter`,
            type: "GET",
            data: {
                company: $('#company').val(),
                newsletter: $('#newsletter').val(),
                limit: $('#limit').val()
            },
            dataType: "JSON",
            beforeSend: function() {
                showOverlay('Proses menambah data . . .')
            },
            complete: function() {
                hideOverlay()
            },
            success: function(data) {
                if (data.status == 200) {                
                    $('#form-edit').trigger("reset");
                    $('#table_log_newsletter').DataTable().ajax.reload();                    
                    alert(data.message);
                } else {
                    alert(data.message);                    
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert("Error");
            }
        })
    })
})
