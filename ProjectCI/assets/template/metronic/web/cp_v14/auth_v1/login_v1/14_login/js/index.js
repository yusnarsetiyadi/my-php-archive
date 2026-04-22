$(document).ready(function () {
  $('#form_login').on('submit', function (e) {
    e.preventDefault();
      const data = $('#form_login').serialize();
      const requestData = {};
      new URLSearchParams(data).forEach((value, key) => {
        requestData[key] = value;
      });
      requestData[csrf_token_name] = csrf_token_hash;
      const url = $(this).attr("action") ?? `${target}/login`;
      const url_dept_list = $(this).attr("url-dept-list")
      $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
      $("#kt_sign_in_submit").attr("disabled", true);
      showOverlay("Proses Log In");
      $.ajax({
        url: url,
        type: "POST",
        data: requestData,
        dataType: "json",
        success: (res) => {
          $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
          $("#kt_sign_in_submit").removeAttr("disabled");
          hideOverlay();
          csrf_token_hash;
          window.location.href = `${url_dept_list}/index`;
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
          csrf_token_hash;
          window.location.reload();
        },
      });
    });
  });
  