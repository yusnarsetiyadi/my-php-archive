let year = $('#filter_year').val();

$(document).ready(function () {
  const query = d => {
    d['`${year}'] = `${year}`;
    d[`${csrf_token_name}`] = `${csrf_token_hash}`
  }

  $("#filter_year").select2({
    placeholder: "Pilih Tahun",
  });
  var updateHeaderColumn = function () {
    let tahun = $("option:selected", $("#filter_year")).val();
    let th = tahun.slice(-2);
    $(".short_year").text("-" + th);
  }

  $("#filter_year").children("option:last-child").attr("selected", true).trigger('change');

    var table;
    table = $('#table_stat_kunjungan_icu').DataTable({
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
      ordering: false,
      width: '100%',
      ajax: {
        url: `${target}/get_data`,
        type: 'GET'
      },
      drawCallback: function (settings) {
        hideOverlay()
      }
    });

    var xtable;
    xtable = $('#table_stat_kunjungan_icu_total').DataTable({
      columnDefs: [
        {
          targets: "_all",
          className: "text-center",
        }
      ],
      columns: [
        {
          data: "tahun",
          orderable: false,
          searchable: false,
        },
        {
          data: "jan",
          orderable: false,
          searchable: false,
        },
        {
          data: "feb",
          orderable: false,
          searchable: false,
        },
        {
          data: "mar",
          orderable: false,
          searchable: false,
        },
        {
          data: "apr",
          orderable: false,
          searchable: false,
        },
        {
          data: "may",
          orderable: false,
          searchable: false,
        },
        {
          data: "jun",
          orderable: false,
          searchable: false,
        },
        {
          data: "jul",
          orderable: false,
          searchable: false,
        },
        {
          data: "aug",
          orderable: false,
          searchable: false,
        },
        {
          data: "sep",
          orderable: false,
          searchable: false,
        },
        {
          data: "oct",
          orderable: false,
          searchable: false,
        },
        {
          data: "nov",
          orderable: false,
          searchable: false,
        },
        {
          data: "des",
          orderable: false,
          searchable: false,
        },
        {
          data: "total_month",
          orderable: false,
          searchable: false,
        }
  
      ],
      language: {
        lengthMenu: 'Tampilkan _MENU_ data',
        zeroRecords: 'Tidak ada data untuk ditampilkan.',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
        infoEmpty: 'Informasi belum tersedia.',
        infoFiltered: '(difilter dari _MAX_ total data)'
      },
      dom:
        "<'row mb-2'" +
        ">" +
        "<'table-responsive'tr>" +
        "<'row'" +
        ">",
  
      scrollX: true,
      processing: true,
      serverSide: true,
      ordering: false,
      width: '100%',
      ajax: {
        url: `${target}/get_data_stats_total`,
        type: 'GET',
        data: query
      },
      drawCallback: function (settings) {
        hideOverlay()
      },
      footerCallback: function () {
        let api = this.api();
        let intVal = function (i) {
          return typeof i === 'string'
            ? i.replace(/[\$,]/g, '') * 1
            : typeof i === 'number'
              ? i
              : 0;
        };
        let sumEachColumn = function (i) {
          total = api.column(i).data().reduce((a, b) => intVal(a) + intVal(b), 0);
          api.column(i).footer().innerHTML = total;
        }
        colInx = 1;
        while (colInx < 14) {
          sumEachColumn(colInx);
          colInx++;
        }
      }
    });

    var ytable;
  ytable = $('#table_stat_kunjungan_icu_per_year').DataTable({
    columnDefs: [
      {
        targets: "_all",
        className: "text-center",
      }
    ],
    columns: [
      {
        data: "tahun",
        orderable: false,
        searchable: false,
      },
      {
        data: "jan",
        orderable: false,
        searchable: false,
      },
      {
        data: "feb",
        orderable: false,
        searchable: false,
      },
      {
        data: "mar",
        orderable: false,
        searchable: false,
      },
      {
        data: "apr",
        orderable: false,
        searchable: false,
      },
      {
        data: "may",
        orderable: false,
        searchable: false,
      },
      {
        data: "jun",
        orderable: false,
        searchable: false,
      },
      {
        data: "jul",
        orderable: false,
        searchable: false,
      },
      {
        data: "aug",
        orderable: false,
        searchable: false,
      },
      {
        data: "sep",
        orderable: false,
        searchable: false,
      },
      {
        data: "oct",
        orderable: false,
        searchable: false,
      },
      {
        data: "nov",
        orderable: false,
        searchable: false,
      },
      {
        data: "des",
        orderable: false,
        searchable: false,
      },
      {
        data: "total_month",
        orderable: false,
        searchable: false,
      }

    ],
    language: {
      lengthMenu: 'Tampilkan _MENU_ data',
      zeroRecords: 'Tidak ada data untuk ditampilkan.',
      info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
      infoEmpty: 'Informasi belum tersedia.',
      infoFiltered: '(difilter dari _MAX_ total data)'
    },
    dom:
      "<'row mb-2'" +
      ">" +
      "<'table-responsive'tr>" +
      "<'row'" +
      ">",

    scrollX: true,
    processing: true,
    serverSide: true,
    ordering: false,
    width: '100%',
    ajax: {
      url: `${target}/get_data_stats_total_per_year`,
      type: 'GET',
      data: query
    },
    drawCallback: function (settings) {
      hideOverlay();
      updateHeaderColumn();
    }
  });

  var btable;
  btable = $('#table_stat_kunjungan_icu_total_all').DataTable({
    columnDefs: [
      {
        targets: "_all",
        className: "text-center",
      }
    ],
    columns: [
      {
        data: "tahun",
        orderable: false,
        searchable: false,
      },
      {
        data: "jan_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "jan_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "jan_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "feb_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "feb_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "feb_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "mar_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "mar_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "mar_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "apr_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "apr_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "apr_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "may_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "may_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "may_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "jun_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "jun_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "jun_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "jul_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "jul_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "jul_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "aug_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "aug_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "aug_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "sep_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "sep_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "sep_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "oct_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "oct_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "oct_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "nov_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "nov_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "nov_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "dec_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "dec_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "dec_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "baru_month",
        orderable: false,
        searchable: false,
      },
      {
        data: "lama_month",
        orderable: false,
        searchable: false,
      },
      {
        data: "total_month",
        orderable: false,
        searchable: false,
      }

    ],
    scrollX: true,
    language: {
      lengthMenu: 'Tampilkan _MENU_ data',
      zeroRecords: 'Tidak ada data untuk ditampilkan.',
      info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
      infoEmpty: 'Informasi belum tersedia.',
      infoFiltered: '(difilter dari _MAX_ total data)'
    },
    dom:
      "<'row mb-2'" +
      ">" +
      "<'table-responsive'tr>" +
      "<'row'" +
      ">",

    scrollX: true,
    processing: true,
    serverSide: true,
    ordering: false,
    width: '100%',
    ajax: {
      url: `${target}/get_data_stats_total_all`,
      type: 'POST',
      data: query
    },
    drawCallback: function (settings) {
      hideOverlay();
      updateHeaderColumn();
    },
    footerCallback: function () {
      let api = this.api();
      let intVal = function (i) {
        return typeof i === 'string'
          ? i.replace(/[\$,]/g, '') * 1
          : typeof i === 'number'
            ? i
            : 0;
      };
      let sumEachColumn = function (i) {
        total = api.column(i).data().reduce((a, b) => intVal(a) + intVal(b), 0);
        api.column(i).footer().innerHTML = total;
      }
      colInx = 1;
      while (colInx < 40) {
        sumEachColumn(colInx);
        colInx++;
      }
    }
  });

  var ctable;
  ctable = $('#table_stat_kunjungan_icu_total_all_per_year').DataTable({
    columnDefs: [
      {
        targets: "_all",
        className: "text-center",
      }
    ],
    columns: [
      {
        data: "tahun",
        orderable: false,
        searchable: false,
      },
      {
        data: "jan_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "jan_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "jan_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "feb_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "feb_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "feb_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "mar_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "mar_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "mar_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "apr_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "apr_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "apr_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "may_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "may_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "may_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "jun_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "jun_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "jun_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "jul_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "jul_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "jul_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "aug_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "aug_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "aug_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "sep_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "sep_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "sep_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "oct_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "oct_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "oct_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "nov_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "nov_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "nov_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "dec_baru",
        orderable: false,
        searchable: false,
      },
      {
        data: "dec_lama",
        orderable: false,
        searchable: false,
      },
      {
        data: "dec_total",
        orderable: false,
        searchable: false,
      },
      {
        data: "baru_month",
        orderable: false,
        searchable: false,
      },
      {
        data: "lama_month",
        orderable: false,
        searchable: false,
      },
      {
        data: "total_month",
        orderable: false,
        searchable: false,
      }

    ],
    scrollX: true,
    language: {
      lengthMenu: 'Tampilkan _MENU_ data',
      zeroRecords: 'Tidak ada data untuk ditampilkan.',
      info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
      infoEmpty: 'Informasi belum tersedia.',
      infoFiltered: '(difilter dari _MAX_ total data)'
    },
    dom:
      "<'row mb-2'" +
      ">" +
      "<'table-responsive'tr>" +
      "<'row'" +
      ">",

    scrollX: true,
    processing: true,
    serverSide: true,
    ordering: false,
    width: '100%',
    ajax: {
      url: `${target}/get_data_stats_total_all_per_year`,
      type: 'POST',
      data: query
    },
    drawCallback: function (settings) {
      hideOverlay();
      updateHeaderColumn();
    }
  });



  table.draw();
  xtable.draw();
  ytable.draw();
  btable.draw();
  ctable.draw();

  var updateChart = function () {
    $.ajax({
      url: `${target}/get_charts_data`,
      method: 'GET',
      data: {
        year
      },
      dataType: 'json',
      success: data => {
        //console.log(data);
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
        //_type = type ? `_${type}` : ''
        initiateApexChart('chart_kunjungan_icu', series, categories);
      },
      error: e => {
        alert(e.responseJSON.message);
      }
    });
  }

  var updateChartPerYear = function (year) {
    $.ajax({
      url: `${target}/get_charts_data_per_year`,
      method: 'GET',
      data: {
        year: year
      },
      dataType: 'json',
      success: data => {
        //console.log(data);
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



        initiateApexChart('chart_kunjungan_icu_per_year', series, categories);


      },
      error: e => {
        alert(e.responseJSON.message);
      }
    });
  }

  var updateChartAll = function (year) {
    $.ajax({
      url: `${target}/get_charts_data_all`,
      method: 'GET',
      data: {
        year: year
      },
      dataType: 'json',
      success: data => {
        //console.log(data);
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

        initiateApexChart('chart_kunjungan_icu_all', series, categories);

      },
      error: e => {
        alert(e.responseJSON.message);
      }
    });
  }

  var updateChartAllPerYear = function (year) {
    $.ajax({
      url: `${target}/get_charts_data_all_per_year`,
      method: 'GET',
      data: {
        year: year
      },
      dataType: 'json',
      success: data => {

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

        initiateApexChart('chart_kunjungan_icu_all_per_year', series, categories);

      },
      error: e => {
        alert(e.responseJSON.message);
      }
    });
  }

  var createTitle = function (tahun) {
    $("#table_stat_kunjungan_icu_total_title").html("Kunjugan ICU Tahun " + (tahun - 4) + "-" + tahun);
    $("#table_stat_kunjungan_icu_total_title_per_year").html("Kunjugan ICU  Tahun " + tahun);
    $("#table_stat_kunjungan_icu_total_all_title").html("Kunjugan ICU Lama & Baru Tahun " + (tahun - 4) + "-" + tahun);
    $("#table_stat_kunjungan_icu_total_all_per_year_title").html("Kunjugan ICU  Lama & Baru Per Tahun " + tahun);
  }

  var tahun = $("option:selected", $("#filter_year")).val();
  updateChart(tahun);
  updateChartPerYear(tahun);
  updateChartAll(tahun);
  updateChartAllPerYear(tahun);

  createTitle(tahun);

  $("#filter_year").on('change', function () {
    table.draw();
    xtable.draw();
    ytable.draw();
    btable.draw();
    ctable.draw();

    year = $("option:selected", $("#filter_year")).val();
    updateChart(tahun);
    updateChartPerYear(tahun);
    updateChartAll(tahun);
    updateChartAllPerYear(tahun);

    createTitle(tahun);
  });


  $(document).on("click", ".delete", function (e) {
    e.preventDefault();

    const id = $(this).data("id");

    Swal.fire({
      title: "Hapus data!",
      text: "Apakah anda yakin akan menghapus data ini?",
      icon: "warning",
      showCancelButton: true,
      reverseButtons: true,
      confirmButtonColor: "#f1416c",
      cancelButtonColor: "#6c757d",
      confirmButtonText: "Hapus",
      cancelButtonText: "Batal",
    }).then((result) => {
      if (result.isConfirmed) {
        showOverlay("Proses menghapus data statistik Kunjungan ICU");

        $.ajax({
          url: `${target}/delete`,
          method: "POST",
          dataType: "json",
          data: {
            id: id,
            [`${csrf_token_name}`]: csrf_token_hash
          },
          success: (data) => {
            hideOverlay();
            alert(data.message);
            table.ajax.reload();
          },
          error: (e) => {
            hideOverlay();
            const errorMessage = err.responseJSON
              ? err.responseJSON.message
                ? err.responseJSON.message
                : "Terjadi kesalahan pada server"
              : "Terjadi kesalahan pada server";
            alert(errorMessage);
          },
        });
      }
    });
  });

  $("#export_pdf").on("click", function () {
     const year = $("#filter_year").val();
    window.open(`${target}/pdf?year=${year}`, "_blank");
  });

  $("#export_excel").on("click", function () {
    const year = $("#filter_year").val();
    location.href = `${target}/excel?year=${year}`;

  });

})