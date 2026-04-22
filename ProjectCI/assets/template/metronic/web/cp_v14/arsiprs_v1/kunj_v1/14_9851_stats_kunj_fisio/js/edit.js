$(document).ready(function () {
    $("#periode").flatpickr({
      dateFormat: "Y-m-01",
    });
  
    $("#order_fisio_lama, #order_fisio_baru").on("keyup change", function () {
      let order_fisio_lama = Number($("#order_fisio_lama").val());
      let order_fisio_baru = Number($("#order_fisio_baru").val());
      $("#order_fisio_total").val(order_fisio_lama + order_fisio_baru);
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
        order_fisio_lama: {
          validators: {
            notEmpty: {
              message: "Order Fisio Lama harus diisi",
            },
            numeric: {
              message: "Order Fisio Lama harus berupa angka",
            },
          },
        },
        order_fisio_baru: {
          validators: {
            notEmpty: {
              message: "Order Fisio Baru harus diisi",
            },
            numeric: {
              message: "Order Fisio Baru harus berupa angka",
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
  
    $('#form_edit').on('submit', function (e) {
      e.preventDefault();
  
      if (validator) {
        validator.validate().then(function (status) {
          if (status == "Valid") {
            const data = $('#form_edit').serialize();
            const requestData = {};
            new URLSearchParams(data).forEach((value, key) => {
              if (key === 'order_fisio_lama' || key === 'order_fisio_baru' || key === 'order_fisio_total') {
                requestData[key] = parseInt(value);
              } else {
                requestData[key] = value;
              }
            });
  
            requestData[csrf_token_name] = csrf_token_hash;
            const url = $(this).attr("action") ?? `${target}/update`;
  
            $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
            $("#kt_sign_in_submit").attr("disabled", true);
  
            showOverlay("Proses mengedit data statistik Order Fisio");
  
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
  