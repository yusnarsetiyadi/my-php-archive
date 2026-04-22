$(document).ready(function () {
  const query = (d) => {
    d[`${csrf_token_name}`] = `${csrf_token_hash}`;
  };

  const initiateDatatables = () => {
    table = $("#table_stat_perina").DataTable({
      language: {
        lengthMenu: "Tampilkan _MENU_ data",
        zeroRecords: "Tidak ada data untuk ditampilkan.",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        infoEmpty: "Informasi belum tersedia.",
        infoFiltered: "(difilter dari _MAX_ total data)",
      },
      oLanguage: {
        sSearch: "Cari:",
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
      width: "100%",
      ajax: {
        url: `${target}/json`,
        type: "POST",
        data: query,
      },
      drawCallback: function (res) {
        console.log(res);
        // csrf_token_hash = res?.json?.csrf_token_hash;
        hideOverlay();
      },
    });
  };

  initiateDatatables();
});
