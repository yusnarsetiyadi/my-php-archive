$(document).ready(function () {
    $("#periode").flatpickr({
      dateFormat: "Y-m-01",
    });
  
    $("#kunj_nicu_lama, #kunj_nicu_baru").on("keyup change", function () {
      let kunj_nicu_lama = Number($("#kunj_nicu_lama").val());
      let kunj_nicu_baru = Number($("#kunj_nicu_baru").val());
      $("#kunj_nicu_total").val(kunj_nicu_lama + kunj_nicu_baru);
    });
  
    const form = document.getElementById("form_edit");
  
    const validator = FormValidation.formValidation(form, {
      fields: {
        periode: {
          validators: {
            notEmpty: {
              message: "Periode harus diisi",
            },
          },
        },
        kunj_nicu_lama: {
          validators: {
            notEmpty: {
              message: "Kunjungan NICU Lama harus diisi",
            },
            numeric: {
              message: "Kunjungan NICU Lama harus berupa angka",
            },
          },
        },
        kunj_nicu_baru: {
          validators: {
            notEmpty: {
              message: "Kunjungan NICU Baru harus diisi",
            },
            numeric: {
              message: "Kunjungan NICU Baru harus berupa angka",
            },
          },
        },
      },
  
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap: new FormValidation.plugins.Bootstrap5({
          rowSelector: ".fv-row",
          eleInvalidClass: "",
          eleValidClass: "",
        }),
      },
    });
  
    $("#form_edit").submit(function (e) {
      e.preventDefault();
  
      if (validator) {
        validator.validate().then(function (status) {
          if (status == "Valid") {
            const id = $("#id").val();
            const periode = $("#periode").val();
            const kunj_nicu_lama = $("#kunj_nicu_lama").val();
            const kunj_nicu_baru = $("#kunj_nicu_baru").val();
            const kunj_nicu_total = $("#kunj_nicu_total").val();
  
            const requestData = {
              id: id,
              periode: periode,
              kunj_nicu_lama: kunj_nicu_lama,
              kunj_nicu_baru: kunj_nicu_baru,
              kunj_nicu_total: kunj_nicu_total,
            };
  
            requestData[csrf_token_name] = csrf_token_hash;
  
            // Ambil URL dari attribute action form dan buat default khusus untuk antisipasi
            const url = $(this).attr("action") ?? `${target}/update`;
  
            $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
            $("#kt_sign_in_submit").attr("disabled", true);
  
            showOverlay("Proses menambah data statistik Kunjungan NICU");
  
            $.ajax({
              url: url,
              type: "POST",
              data: requestData,
              dataType: "json",
              success: (res) => {
                $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
                $("#kt_sign_in_submit").removeAttr("disabled");
  
                hideOverlay();
  
                alert(res.message);
                window.location.href = target;
              },
              error: (err) => {
                $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
                $("#kt_sign_in_submit").removeAttr("disabled");
  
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
      }
    });
  });
  