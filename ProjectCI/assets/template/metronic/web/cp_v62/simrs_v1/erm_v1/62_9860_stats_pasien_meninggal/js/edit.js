$(document).ready(function () {
    $('#meninggal_tanggal').flatpickr();
    $('#pasien_klasifikasi').select2({
        placeholder: 'Select an option'
    });
    $('#pasien_gender').select2({
        placeholder: 'Select an option'
    });
    $('#meninggal_48jam').select2({
        placeholder: 'Select an option'
    });

    const form = document.getElementById('form_edit');

    var validator = FormValidation.formValidation(
        form,
        {
            fields: {
                'meninggal_tanggal': {
                    validators: {
                        notEmpty: {
                            message: 'Tanggal Meninggal harus diisi'
                        }
                    }
                },
                'no_rm': {
                    validators: {
                        notEmpty: {
                            message: 'No RM harus diisi'
                        }
                    }
                },
                'pasien_nama': {
                    validators: {
                        notEmpty: {
                            message: 'Nama Pasien harus diisi'
                        }
                    }
                },
                'pasien_klasifikasi': {
                    validators: {
                        notEmpty: {
                            message: 'Klasifikasi Pasien harus diisi'
                        }
                    }
                },
                'pasien_umur': {
                    validators: {
                        notEmpty: {
                            message: 'Umur Pasien harus diisi'
                        }
                    }
                },
                'pasien_gender': {
                    validators: {
                        notEmpty: {
                            message: 'Jenis Kelamin Pasien harus diisi'
                        }
                    }
                },
                'meninggal_48jam': {
                    validators: {
                        notEmpty: {
                            message: 'Meninggal dalam 48 jam harus diisi'
                        }
                    }
                },
                'unit': {
                    validators: {
                        notEmpty: {
                            message: 'Unit harus diisi'
                        }
                    }
                },
                'diagnosa': {
                    validators: {
                        notEmpty: {
                            message: 'Diagnosa harus diisi'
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

    $("#form_edit").submit(function (e) {
        e.preventDefault();

        if (validator) {
            validator.validate().then(function (status) {
                if (status == 'Valid') {

                    let id = $("#id").val();
                    let meninggal_tanggal = $("#meninggal_tanggal").val();
                    let no_rm = $("#no_rm").val();
                    let pasien_nama = $("#pasien_nama").val();
                    let pasien_klasifikasi = $("#pasien_klasifikasi").val();
                    let pasien_umur = $("#pasien_umur").val();
                    let pasien_gender = $("#pasien_gender").val();
                    let meninggal_48jam = $("#meninggal_48jam").val();
                    let unit = $("#unit").val();
                    let diagnosa = $("#diagnosa").val();

                    let requestData = {
                        id: id,
                        meninggal_tanggal: meninggal_tanggal,
                        no_rm: no_rm,
                        pasien_nama: pasien_nama,
                        pasien_klasifikasi: pasien_klasifikasi,
                        pasien_umur: pasien_umur,
                        pasien_gender: pasien_gender,
                        meninggal_48jam: meninggal_48jam,
                        unit: unit,
                        diagnosa: diagnosa,
                        [`${csrf_token_name}`]: csrf_token_hash
                    }

                    // requestData[csrf_token_name] = csrf_token_hash;

                    $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
                    $("#kt_sign_in_submit").attr("disabled", true);

                    showOverlay('Proses memperbarui data . . .')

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
});
