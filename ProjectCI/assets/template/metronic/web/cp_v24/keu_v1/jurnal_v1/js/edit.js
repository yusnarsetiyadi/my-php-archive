$(document).ready(function () {

  $("[data-kt-repeater=jumlah_transaksi_debit]").each(function (index, element) {
    $(element).val(formatRupiah($(element).val()));
  });

  $("[data-kt-repeater=jumlah_transaksi_kredit]").each(function (index, element) {
    $(element).val(formatRupiah($(element).val()));
  });

  $("#debit").repeater({
    initEmpty: false,

    defaultValues: {
      "text-input": "foo",
    },

    show: function () {
      if (!isFormFilled("#debit")) {
        $(this).slideUp();
        alert("Please fill in all required fields before add row debit");
        return;
      }

      $(this).slideDown();

      // Re-init select2
      $(this)
        .find('[data-kt-repeater="select2_debit"]')
        .select2({
          ajax: {
            url: `${target}/master_coa`,
            dataType: "json",
            data: function (params) {
              let query = {
                search: params.term,
                page: params.page || 1,
                type: 'public'
              }
              return query;

            },
            processResults: function (res) {
              if (res.data.length) {
                var options = [];
                res.data.forEach(item => {
                  let itemData = {
                    id: item.no_coa,
                    text: item.no_coa + " - " + item.nama_akun_coa
                  }

                  options.push(itemData);
                })

                return {
                  results: options,
                };

              } else {

                return {
                  results: [
                    {
                      id: this.$element.data("term"),
                      text: this.$element.data("term"),
                    },
                  ],
                };

              }
            },
          },
          width: "element",
        });

      $(this)
        .find("[data-kt-repeater=jumlah_transaksi_debit]")
        .keyup(function () {
          $(this).val(formatRupiah($(this).val()));
        });

    },

    hide: function (deleteElement) {
      $(this).slideUp(deleteElement);
    },

    ready: function () {
      $("#debit").find("[data-repeater-delete]").eq(0).css("display", "none");

      // Init select2
      $('[data-kt-repeater="select2_debit"]').select2({
        ajax: {
          url: `${target}/master_coa`,
          dataType: "json",
          data: function (params) {
            let query = {
              search: params.term,
              page: params.page || 1,
              type: 'public'
            }

            return query;

          },
          processResults: function (res) {
            if (res.data.length) {
              var options = [];
              res.data.forEach(item => {
                let itemData = {
                  id: item.no_coa,
                  text: item.no_coa + " - " + item.nama_akun_coa
                }

                options.push(itemData);
              })


              return {
                results: options,
              };

            } else {

              return {
                results: [
                  {
                    id: this.$element.data("term"),
                    text: this.$element.data("term"),
                  },
                ],
              };

            }
          },

        },
        width: "element",
      });


      $("[data-kt-repeater=jumlah_transaksi_debit]").keyup(function () {
        $(this).val(formatRupiah($(this).val()));
      });

    },

  });

  $("#kredit").repeater({
    initEmpty: false,

    defaultValues: {
      "text-input": "foo",
    },

    show: function () {
      if (!isFormFilled("#kredit")) {
        $(this).slideUp();
        alert("Please fill in all required fields before add row kredit");
        return;
      }

      $(this).slideDown();

      // Re-init select2
      $(this)
        .find('[data-kt-repeater="select2_kredit"]')
        .select2({
          ajax: {
            url: `${target}/master_coa`,
            dataType: "json",
            data: function (params) {
              let query = {
                search: params.term,
                page: params.page || 1,
                type: 'public'
              }
              return query;

            },
            processResults: function (res) {
              if (res.data.length) {
                var options = [];
                res.data.forEach(item => {
                  options.push({
                    id: item.no_coa,
                    text: item.no_coa + " - " + item.nama_akun_coa
                  })
                })

                return {
                  results: options,
                };

              } else {

                return {
                  results: [
                    {
                      id: this.$element.data("term"),
                      text: this.$element.data("term"),
                    },
                  ],
                };

              }
            },
          },
          width: "element",
        });

      $(this)
        .find("[data-kt-repeater=jumlah_transaksi_kredit]")
        .keyup(function () {
          $(this).val(formatRupiah($(this).val()));
        });
    },

    hide: function (deleteElement) {
      $(this).slideUp(deleteElement);
    },

    ready: function () {
      $("#kredit").find("[data-repeater-delete]").eq(0).css("display", "none");

      // Init select2
      $('[data-kt-repeater="select2_kredit"]').select2({
        ajax: {
          url: `${target}/master_coa`,
          dataType: "json",
          data: function (params) {
            let query = {
              search: params.term,
              page: params.page || 1,
              type: 'public'
            }
            return query;

          },
          processResults: function (res) {
            if (res.data.length) {
              var options = [];
              res.data.forEach(item => {
                options.push({
                  id: item.no_coa,
                  text: item.no_coa + " - " + item.nama_akun_coa
                })
              })

              return {
                results: options,
              };

            } else {

              return {
                results: [
                  {
                    id: this.$element.data("term"),
                    text: this.$element.data("term"),
                  },
                ],
              };

            }
          },
        },
        width: "element",
      });

      $("[data-kt-repeater=jumlah_transaksi_kredit]").keyup(function () {
        $(this).val(formatRupiah($(this).val()));
      });

    },
  });

  // Submit form
  $("#update_master_jurnal").submit(function (event) {
    event.preventDefault(); // prevent form submission
    if (isFormFilled("#update_master_jurnal")) {

      var debit_kredit = [];
      var akun_debit_kredit = [];
      var jumlah_transaksi = [];

      $('#debit').find('select.debit_coa').each(function () {
        if ($(this).closest('[data-repeater-item]').css('display') !== 'none') {
          akun_debit_kredit.push($(this).val());
          debit_kredit.push('DEBIT');
        }
      });

      $('#kredit').find('select.kredit_coa').each(function () {
        if ($(this).closest('[data-repeater-item]').css('display') !== 'none') {
          akun_debit_kredit.push($(this).val());
          debit_kredit.push('KREDIT');
        }
      });

      $('#debit').find('input.jumlah_transaksi').each(function () {
        if ($(this).closest('[data-repeater-item]').css('display') !== 'none') {
          jumlah_transaksi.push($(this).val().replaceAll(".", "").replaceAll(",", "."));
        }
      });

      $('#kredit').find('input.jumlah_transaksi').each(function () {
        if ($(this).closest('[data-repeater-item]').css('display') !== 'none') {
          jumlah_transaksi.push($(this).val().replaceAll(".", "").replaceAll(",", "."));
        }
      });

      var requestData = {
        kode_transaksi: $('#kode_transaksi').val(),
        tanggal_transaksi: $('#tanggal_transaksi').val(),
        ket: $('#ket').val(),
        debit_kredit: debit_kredit,
        akun_debit_kredit: akun_debit_kredit,
        jumlah_transaksi: jumlah_transaksi,
        [`${csrf_token_name}`]: csrf_token_hash
      }

      $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
      $("#kt_sign_in_submit").attr("disabled", true);

      showOverlay('Proses mengedit data . . .')

      $.ajax({
        url: `${target}/edit_process`,
        type: "POST",
        data: requestData,
        dataType: "json",
        success: (res) => {
          $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
          $("#kt_sign_in_submit").removeAttr("disabled");
          hideOverlay();
          alert(res.message);
          if (res.status == 200) {
            window.location.replace(`${target}`);
          } else {
            csrf_token_hash = res.csrf_token_hash
          }
        },
        error: (e) => {
          $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
          $("#kt_sign_in_submit").removeAttr("disabled");

          hideOverlay();

          alert(e.responseJSON.message);
        },
      });
    } else {
      alert("Please fill in all required fields, and field in debit and kredit section");
    }
  });
});
