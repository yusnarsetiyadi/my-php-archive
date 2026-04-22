$(document).ready(function () {
    $('#no_rm').select2({
        placeholder: 'Pilih opsi'
    });
    
    const form = document.getElementById('form_erm_reg');
    
    var validator = FormValidation.formValidation(
        form,
            {
            fields: {},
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

    $('#form_erm_reg').find('input, select').each(function () {
        let name = $(this).attr('name');
        validator.addField(name, validation_rules[name]);
    });

    $("#form_erm_reg").submit(function(e){
        e.preventDefault();

        if (validator) {
            validator.validate().then(function (status) {
                if (status == 'Valid') {

                    let id = $("#id").val();
                    let no_rm = $("#no_rm").val();
                    let no_reg = $("#no_reg").val();
                    let umur = $("#umur").val();
                                
                    let requestData = {
                        id: id,
                        no_rm: no_rm,
                        no_reg: no_reg,
                        umur: umur
                    }

                    requestData[csrf_token_name] = csrf_token_hash;
                    
                    $("#kt_sign_in_submit").attr("data-kt-indicator", "on");
                    $("#kt_sign_in_submit").attr("disabled", true);

                    showOverlay('Proses menambah data . . .')

                    $.ajax({
                        url: `${target}/process_add`,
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