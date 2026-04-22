
$(document).ready(function () {
  const query = d => {
    d[`${csrf_token_name}`] = `${csrf_token_hash}`
  }

  const initiateDatatables = () => {
    table = $('#table_stat_radiologi').DataTable({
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
        type: 'GET',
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
            csrf_token_hash = data.csrf_token_hash;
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

  $('#filter_year').select2({
    placeholder: 'Select an option'
  });

  $('#filter_year').on('change', function () {
      let year = $(this).val();
      if(year.toString().length < 4) return alert('Anda harus memilih year');
      let types = ['total_kunj', 'lama_baru', 'total_order', 'order'];
      $('.year_start').html(year-4);
      $('.year_end').html(year);
      $('.short_year').html(year.toString().substring(2));
      types.forEach(type => {
          $.ajax({
              url: `${target}/get_tables_data`,
              method: 'GET',
              data: {
                  year: year,
                  type: type
              },
              dataType: 'json',
              success: data => {
                  if (data.status == 200) {
                    generateTable(data, type)
                  } else {
                      alert(data.message)
                  }
              },
              error: e => {
                  alert(e.responseJSON.message);
              }
          })
  
          $.ajax({
            url: `${target}/get_charts_data`,
            method: 'GET',
            data: {
              year: year,
              type: type
            },
            dataType: 'json',
            success: data => {
              if (data.status == 200) {
                let chartData = [];
                let categories = data.categories;
    
                for (let i = 0; i < categories.length; i++) {
                  let monthData = data.data[categories[i]];
                  for (let j = 0; j < monthData.length; j++) {
                    if (!chartData[j]) {
                      chartData[j] = { year: monthData[j].year, data: [] };
                    }
                    chartData[j].data.push(monthData[j].value);
                  }
                }
    
                let series = chartData.map(item => ({
                  name: item.year,
                  data: item.data
                }));
                
                _type = type ? `_${type}` : ''

                initiateApexChart(`chart_order_rad${_type}`, series, categories);
                initiateApexChart(`chart_order_rad${_type}_per_year`, [series.pop()], categories);
              } else {
                alert(data.message);
              }
            },
            error: e => {
              alert(e.responseJSON.message);
            }
          });
      });
    })

    $('#export_pdf').on('click', function () {
      let year = $('#filter_year').val();
      window.open(`${target}/pdf?year=${year}`, '_blank')
  })

  $('#export_excel').on('click', function () {
      let year = $('#filter_year').val();
      location.href = `${target}/excel?year=${year}`
  })

  $("#filter_year").children("option:last-child").attr("selected", true).trigger('change');

})