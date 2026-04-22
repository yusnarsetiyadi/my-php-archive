$(document).ready(function () {
    $('#id_pasien_registrasi').select2({
        placeholder: 'Select an option'
    });
    $('#id_dept').select2({
        placeholder: 'Select an option'
    });

    const form = document.getElementById('form_edit');
    
    var validator = FormValidation.formValidation(
            form,
            {
            fields: {
                'id': {
                    validators: {
                        notEmpty: {
                            message: 'ID harus diisi'
                        }
                    }
                },
                'id_dept': {
                    validators: {
                        notEmpty: {
                            message: 'ID Departemen harus diisi'
                        }
                    }
                },
                'nama_dept': {
                    validators: {
                        notEmpty: {
                            message: 'Nama Departemen harus diisi'
                        }
                    }
                },
                'no_visit': {
                    validators: {
                        notEmpty: {
                            message: 'Nomor Visit harus diisi'
                        }
                    }
                },
                'id_pasien_registrasi': {
                    validators: {
                        notEmpty: {
                            message: 'Pasien Registrasi harus diisi'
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

    $("#form_edit").submit(function(e){
        e.preventDefault();

        if (validator) {
            validator.validate().then(function (status) {
                if (status == 'Valid') {

                    let id = $("#id").val();
                    let id_dept = $("#id_dept").val();
                    let nama_dept = $("#nama_dept").val();
                    let no_visit = $("#no_visit").val();
                    let id_pasien_registrasi = $("#id_pasien_registrasi").val();
                                
                    let requestData = {
                        id: id,
                        id_dept: id_dept,
                        nama_dept: nama_dept,
                        no_visit: no_visit,
                        id_pasien_registrasi: id_pasien_registrasi
                    }

                    requestData[csrf_token_name] = csrf_token_hash;
                    
                    $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
                    $("#kt_sign_in_submit").attr("disabled", true);

                    showOverlay('Proses mengedit data . . .')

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

    $('#id_dept').on('change', function() {
        let id_dept = $(this).val();
        let nama_dept = $(this).find('option:selected').text();
        $('#nama_dept').val(nama_dept);
    });
})