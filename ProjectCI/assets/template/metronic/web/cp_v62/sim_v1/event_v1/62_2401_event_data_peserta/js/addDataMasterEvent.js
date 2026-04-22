
$(document).ready(function () {
    const form = document.getElementById('form_add');

    var validator = FormValidation.formValidation(
        form,
        {
            fields: {
                'nama_event': {
                    validators: {
                        notEmpty: {
                            message: 'Nama Event harus diisi'
                        }
                    }
                },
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

    $("#form_add").submit(function (e) {
        e.preventDefault();

        if (validator) {
            validator.validate().then(function (status) {
                if (status == 'Valid') {

                    let id = $("#id").val();
                    let nama_event = $("#nama_event").val();

                    let requestData = {
                        id: id,
                        nama_event: nama_event,
                        [`${csrf_token_name}`]: csrf_token_hash
                    }

                    // requestData[csrf_token_name] = csrf_token_hash;

                    $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
                    $("#kt_sign_in_submit").attr("disabled", true);

                    showOverlay('Proses menambah data . . .')

                    $.ajax({
                        url: `${target}/process_addDataMasterEvent`,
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