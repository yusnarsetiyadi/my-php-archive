
$(document).ready(function () {
  const query = d => {
    d[`${csrf_token_name}`] = `${csrf_token_hash}`
  }

  const initiateDatatables = () => {
    table = $('#table_jurnal').DataTable({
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
        url: `${target}/json`,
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

  $(document).on('click', '.delete', function (e) {
    e.preventDefault()
    let kode_transaksi = $(this).data('kode-transaksi')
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
          url: `${target}/delete_process`,
          method: 'POST',
          dataType: 'json',
          data: {
            kode_transaksi: kode_transaksi,
            [`${csrf_token_name}`]: csrf_token_hash
          },
          success: data => {
            hideOverlay();
            csrf_token_hash = data.csrf_token_hash;
            if (data.status == 200) {
              Swal.fire('Berhasil !', data.message, 'success').then(() => {
                $('#table_jurnal').DataTable().ajax.reload()
              });
            } else {
              Swal.fire('Gagal !', data.message, 'error');
              return false;
            }
          },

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