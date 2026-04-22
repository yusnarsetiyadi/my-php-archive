$(document).ready(function () {
    const form = document.getElementById('form_edit');
    const icd10_kodeValidators = {
        validators: {
            notEmpty: {
                message: 'Kode ICD10 harus diisi'
            }
        }
    };

    const icd10_namaValidators = {
        validators: {
            notEmpty: {
                message: 'Nama ICD10 harus diisi'
            }
        }
    };

    const icd10_jumlahValidators = {
        validators: {
            notEmpty: {
                message: 'Jumlah harus diisi'
            }
        }
    };
    var validator;
    
    validate = (form) => {
        validator = FormValidation.formValidation(
            form, {
                fields: {
                    'periode': {
                        validators: {
                            notEmpty: {
                                message: 'Periode harus diisi'
                            }
                        }
                    },
                    'tipe': {
                        validators: {
                            notEmpty: {
                                message: 'Tipe harus diisi'
                            }
                        }
                    },
                    'icd10[0][icd10_kode]': icd10_kodeValidators,
                    'icd10[0][icd10_nama]': icd10_namaValidators,
                    'icd10[0][icd10_jumlah]': icd10_jumlahValidators,
                },

                plugins: {
                    trigger: new FormValidation.plugins.Trigger(),
                    bootstrap: new FormValidation.plugins.Bootstrap5({
                        rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
                    })
                }
        });
    }

    $("#icd10").repeater({
        initEmpty: false,

        defaultValues: {
            "text-input": "foo",
        },

        show: function () {
            $(this).slideDown();
            $(this).find('input').each(function () {
                if($(this).hasClass('icd10_kode')){
                    validator.addField($(this).attr('name'), icd10_kodeValidators)
                }
                if($(this).hasClass('icd10_nama')){
                    validator.addField($(this).attr('name'), icd10_namaValidators)
                }
                if($(this).hasClass('icd10_jumlah')){
                    validator.addField($(this).attr('name'), icd10_jumlahValidators)
                }
            });
        },

        hide: function (deleteElement) {
            $(this).slideUp(deleteElement);
            $(this).find('input').each(function () {
                if($(this).hasClass('icd10_kode')){
                    validator.removeField($(this).attr('name'))
                }
                if($(this).hasClass('icd10_nama')){
                    validator.removeField($(this).attr('name'))
                }
                if($(this).hasClass('icd10_jumlah')){
                    validator.removeField($(this).attr('name'))
                }
            });
        },

        ready: function () {
            $("#icd10").find("[data-repeater-delete]").eq(0).css("display", "none");
            validate(form)
        },
    });

    $('#periode').flatpickr({
        dateFormat: 'Y-m-01',
    });

    $('#tipe').select2({
        placeholder: 'Select an option'
    })

    $("#form_edit").submit(function (e) {
        e.preventDefault();

        if (validator) {
            validator.validate().then(function (status) {
                if (status == 'Valid') {
                    
                    let icd10_kode = [];
                    let icd10_nama = [];
                    let icd10_jumlah = [];

                    $('#icd10').find('.icd10_kode').each(function () {
                        if ($(this).closest('[data-repeater-item]').css('display') !== 'none') {
                            icd10_kode.push($(this).val());
                        }
                    });

                    $('#icd10').find('.icd10_nama').each(function () {
                        if ($(this).closest('[data-repeater-item]').css('display') !== 'none') {
                            icd10_nama.push($(this).val());
                        }
                    });

                    $('#icd10').find('.icd10_jumlah').each(function () {
                        if ($(this).closest('[data-repeater-item]').css('display') !== 'none') {
                            icd10_jumlah.push($(this).val());
                        }
                    });


                    var requestData = {
                        [`${csrf_token_name}`]: csrf_token_hash,
                        old_periode: $('#old_periode').val(),
                        old_tipe: $('#old_tipe').val(),
                        periode: $('#periode').val(),
                        tipe: $('#tipe').val(),
                        total: $('#total').val(),
                        icd10_kode: icd10_kode,
                        icd10_nama: icd10_nama,
                        icd10_jumlah: icd10_jumlah
                    }


                    $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
                    $("#kt_sign_in_submit").attr("disabled", true);

                    showOverlay('Proses mengubah data . . .')

                    $.ajax({
                        url: `${target}/process_edit`,
                        type: "POST",
                        data: requestData,
                        dataType: "json",
                        success: (res) => {
                            csrf_token_hash = res.csrf_token_hash
                            $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
                            $("#kt_sign_in_submit").removeAttr("disabled");
                            hideOverlay();
                            if (res.status == 200) {
                                alert(res.message);
                                window.location.replace(`${target}`);
                            } else {
                                $('#csrf_token_hash').val(res.csrf_token_hash);
                                alert(res.message);
                            }
                        },
                        error: (e) => {
                            $("#kt_sign_in_submit").removeAttr("data-kt-indicator");
                            $("#kt_sign_in_submit").removeAttr("disabled");
                            hideOverlay();
                            alert(e.responseJSON.message);
                        },
                    });
                }
            });
        }
    });

    $(document).on('keyup change', '.icd10_jumlah', function () {
        var total = 0;
        $('.icd10_jumlah').each(function () {
            total += parseInt($(this).val() || 0);
        });
        $('#total').val(total);
    });
    $(document).ready(function () {
        $('.icd10_jumlah').trigger('change');
    });
});