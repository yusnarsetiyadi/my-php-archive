$(document).ready(function () {
  $("#periode").flatpickr({
    dateFormat: "Y-m-01",
  });

  $("#jadwal_operasi_lama, #jadwal_operasi_baru").on("keyup change", function () {
    let jadwal_operasi_lama = Number($("#jadwal_operasi_lama").val());
    let jadwal_operasi_baru = Number($("#jadwal_operasi_baru").val());
    $("#jadwal_operasi_total").val(jadwal_operasi_lama + jadwal_operasi_baru);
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
      jadwal_operasi_lama: {
        validators: {
          notEmpty: {
            message: "Jadwal Operasi Lama harus diisi",
          },
          numeric: {
            message: "Jadwal Operasi Lama harus berupa angka",
          },
        },
      },
      jadwal_operasi_baru: {
        validators: {
          notEmpty: {
            message: "Jadwal Operasi Baru harus diisi",
          },
          numeric: {
            message: "Jadwal Operasi Baru harus berupa angka",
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
          const jadwal_operasi_lama = $("#jadwal_operasi_lama").val();
          const jadwal_operasi_baru = $("#jadwal_operasi_baru").val();
          const jadwal_operasi_total = $("#jadwal_operasi_total").val();

          const requestData = {
            id: id,
            periode: periode,
            jadwal_operasi_lama: jadwal_operasi_lama,
            jadwal_operasi_baru: jadwal_operasi_baru,
            jadwal_operasi_total: jadwal_operasi_total,
          };

          requestData[csrf_token_name] = csrf_token_hash;

          // Ambil URL dari attribute action form dan buat default khusus untuk antisipasi
          const url = $(this).attr("action") ?? `${target}/update`;

          $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
          $("#kt_sign_in_submit").attr("disabled", true);

          showOverlay("Proses menambah data statistik Jadwal Operasi");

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
