$(document).ready(function () {
    $("#periode").flatpickr({
      dateFormat: "Y-m-01",
    });
  
    $("#kunjungan_icu_lama, #kunjungan_icu_baru").on("keyup change", function () {
      let kunjungan_icu_lama = Number($("#kunjungan_icu_lama").val());
      let kunjungan_icu_baru = Number($("#kunjungan_icu_baru").val());
      $("#kunjungan_icu_total").val(kunjungan_icu_lama + kunjungan_icu_baru);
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
        kunjungan_icu_lama: {
          validators: {
            notEmpty: {
              message: "Kunjungan ICU  Lama harus diisi",
            },
            numeric: {
              message: "Kunjungan ICU Lama harus berupa angka",
            },
          },
        },
        kunjungan_icu_baru: {
          validators: {
            notEmpty: {
              message: "Kunjungan ICU Baru harus diisi",
            },
            numeric: {
              message: "KUnjungan ICU Baru harus berupa angka",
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
            const kunjungan_icu_lama = $("#kunjungan_icu_lama").val();
            const kunjungan_icu_baru = $("#kunjungan_icu_baru").val();
            const kunjungan_icu_total = $("#kunjungan_icu_total").val();
  
            const requestData = {
              id: id,
              periode: periode,
              kunjungan_icu_lama: kunjungan_icu_lama,
              kunjungan_icu_baru: kunjungan_icu_baru,
              kunjungan_icu_total: kunjungan_icu_total,
            };
  
            requestData[csrf_token_name] = csrf_token_hash;
  
            // Ambil URL dari attribute action form dan buat default khusus untuk antisipasi
            const url = $(this).attr("action") ?? `${target}/update`;
  
            $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
            $("#kt_sign_in_submit").attr("disabled", true);
  
            showOverlay("Proses menambah data statistik Kunjungan ICU");
  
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
  