$(document).ready(function () {
  $('#periode').flatpickr({
      dateFormat: 'Y-m-01'
  });

  $('#kunj_rad_lama, #kunj_rad_baru').on('keyup change', function(){
      let kunj_rad_lama = parseInt($('#kunj_rad_lama').val()) || 0;
      let kunj_rad_baru = parseInt($('#kunj_rad_baru').val()) || 0;
      let kunj_rad_total = kunj_rad_lama + kunj_rad_baru;
      $('#kunj_rad_total').val(kunj_rad_total);
  })

  $('#order_rad_usg, #order_rad_usg_kebidanan, #order_rad_ct_scan, #order_rad_rontgen').on('keyup change', function(){
      let order_rad_usg = parseInt($('#order_rad_usg').val()) || 0;
      let order_rad_usg_kebidanan = parseInt($('#order_rad_usg_kebidanan').val()) || 0;
      let order_rad_ct_scan = parseInt($('#order_rad_ct_scan').val()) || 0;
      let order_rad_rontgen = parseInt($('#order_rad_rontgen').val()) || 0;
      let order_rad_total = order_rad_usg + order_rad_usg_kebidanan + order_rad_ct_scan + order_rad_rontgen;
      $('#order_rad_total').val(order_rad_total);
  })

  const form = document.getElementById('form_edit');

  var validator = FormValidation.formValidation(
          form,
          {
          fields: {
              'periode': {
                  validators: {
                      notEmpty: {
                          message: 'Periode harus diisi'
                      }
                  }
              },
              'kunj_rad_baru': {
                  validators: {
                      notEmpty: {
                          message: 'Kunjungan Radiologi Baru harus diisi'
                      },
                      numeric: {
                          message: 'Kunjungan Radiologi Baru harus berupa angka'
                      }
                  }
              },
              'kunj_rad_lama': {
                  validators: {
                      notEmpty: {
                          message: 'Kunjungan Radiologi Lama harus diisi'
                      },
                      numeric: {
                          message: 'Kunjungan Radiologi Lama harus berupa angka'
                      }
                  }
              },
              'kunj_rad_total': {
                  validators: {
                      notEmpty: {
                          message: 'Total Kunjungan Radiologi harus diisi'
                      },
                      numeric: {
                          message: 'Total Kunjungan Radiologi harus berupa angka'
                      }
                  }
              },
              'order_rad_usg': {
                  validators: {
                      notEmpty: {
                          message: 'Order Rad USG harus diisi'
                      },
                      numeric: {
                          message: 'Order Rad USG harus berupa angka'
                      }
                  }
              },
              'order_rad_usg_kebidanan': {
                  validators: {
                      notEmpty: {
                          message: 'Order Rad USG Kebidanan harus diisi'
                      },
                      numeric: {
                          message: 'Order Rad USG Kebidanan harus berupa angka'
                      }
                  }
              },
              'order_rad_ct_scan': {
                  validators: {
                      notEmpty: {
                          message: 'Order Rad CT Scan harus diisi'
                      },
                      numeric: {
                          message: 'Order Rad CT Scan harus berupa angka'
                      }
                  }
              },
              'order_rad_rontgen': {
                  validators: {
                      notEmpty: {
                          message: 'Order Rad Rontgen harus diisi'
                      },
                      numeric: {
                          message: 'Order Rad Rontgen harus berupa angka'
                      }
                  }
              },
              'order_rad_total': {
                  validators: {
                      notEmpty: {
                          message: 'Total Order Rad harus diisi'
                      },
                      numeric: {
                          message: 'Total Order Rad harus berupa angka'
                      }
                  }
              }
          },

          plugins: {
              trigger: new FormValidation.plugins.Trigger(),
              bootstrap: new FormValidation.plugins.Bootstrap5({
                  rowSelector: '.fv-row',
                  eleInvalidClass: '',
                  eleValidClass: ''
              })
          }
      }
  );

  $('input').on('keypress', function(event){
      var charCode = (event.which) ? event.which : event.keyCode;
      if (charCode < 48 || charCode > 57) {
          event.preventDefault();
      }
  });

  $("#form_edit").submit(function(e){
      e.preventDefault();

      if (validator) {
          validator.validate().then(function (status) {
              if (status == 'Valid') {

                  let id = $("#id").val();
                  let periode = $("#periode").val();
                  let kunj_rad_baru = $("#kunj_rad_baru").val();
                  let kunj_rad_lama = $("#kunj_rad_lama").val();
                  let kunj_rad_total = $("#kunj_rad_total").val();
                  let order_rad_usg = $("#order_rad_usg").val();
                  let order_rad_usg_kebidanan = $("#order_rad_usg_kebidanan").val();
                  let order_rad_ct_scan = $("#order_rad_ct_scan").val();
                  let order_rad_rontgen = $("#order_rad_rontgen").val();
                  let order_rad_total = $("#order_rad_total").val();
                              

                  let requestData = {
                      id: id,
                      periode: periode,
                      kunj_rad_baru: kunj_rad_baru,
                      kunj_rad_lama: kunj_rad_lama,
                      kunj_rad_total: kunj_rad_total,
                      order_rad_usg: order_rad_usg,
                      order_rad_usg_kebidanan: order_rad_usg_kebidanan,
                      order_rad_ct_scan: order_rad_ct_scan,
                      order_rad_rontgen: order_rad_rontgen,
                      order_rad_total: order_rad_total,
                  }

                  requestData[csrf_token_name] = csrf_token_hash;
                  
                  $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
                  $("#kt_sign_in_submit").attr("disabled", true);

                  showOverlay('Proses mengubah data . . .')

                  $.ajax({
                      url: `${target}/process_edit`,
                      type: "POST",
                      data: requestData,
                      dataType: "json",
                      success: (res) => {
                      $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
                      $("#kt_sign_in_submit").removeAttr("disabled");

                      hideOverlay();
                      if (res.status == 200) {
                          alert(res.message);
                          window.location.replace(`${target}`);
                          } else {
                              alert(res.message);
                          }
                      },
                      error: (e) => {
                          $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
                          $("#kt_sign_in_submit").removeAttr("disabled");
                          
                          hideOverlay();

                          alert(e.responseJSON.message);
                          },
                  })
              }
          });
      }
  });
})