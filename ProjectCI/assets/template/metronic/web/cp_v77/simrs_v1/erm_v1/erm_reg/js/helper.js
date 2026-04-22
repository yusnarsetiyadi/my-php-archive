var validator = [], signaturePad = [];

newPanel = (route) => {
    const formId = `form_${route}`;

    validationInit(formId);

    getNotesData(route, formId);
    
    singnaturePadHandler(formId);

    actionHandler(route, formId);
}

validationInit = (formId) => {
    const form = document.getElementById(formId);

    validator[formId] = FormValidation.formValidation(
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
    validateForm(formId, validator);
}

validateForm = (formId, validator) => {
    $(`#${formId}`).find('input, select, textarea').each(function () {
        let name = $(this).attr('name');
        if(validation_rules[formId][name]){
            validator[formId].addField(name, validation_rules[formId][name]);
        }
    });
}

actionHandler = (route, formId) => {
    submitFormHandler(route, formId);
    deleteDataHandler(route, formId);
    editDataHandler(route, formId);
    resetFormHandler(formId);
}

submitFormHandler = (route, formId) => {
    $(`#${formId}`).submit(function(e){
        e.preventDefault();

        const ttd_pasien = signaturePad[formId] ? (signaturePad[formId].isEmpty() ? '' : signaturePad[formId].toDataURL('image/png')) : '';
        $(this).find('#ttd_pasien').val(ttd_pasien);

        let btn_submit = $(this).find("#kt_sign_in_submit");

        if (validator[formId]) {
            validator[formId].validate().then(function (status) {
                if (status == 'Valid') {
                    let formParent = $(`#${formId}`).parent();
                    let isSinglePanel = formParent.hasClass('singlepanel');
                    
                    let requestData = getFormData(formId);

                    requestData[csrf_token_name] = csrf_token_hash;
                    
                    btn_submit.attr("data-kt-indicator", "on");
                    btn_submit.attr("disabled", true);

                    showOverlay('Proses menyimpan data . . .')

                    $.ajax({
                        url: `${base_url}/${route}/process_save`,
                        method: "POST",
                        data: requestData,
                        dataType: "json",
                        success: (res) => {
                        btn_submit.removeAttr("data-kt-indicator");
                        btn_submit.removeAttr("disabled");

                        csrf_token_hash = res.csrf_token_hash;

                        hideOverlay();
                        if (res.status == 200) {
                                alert(res.message);
                                resumeFieldSyncHandler(formId);
                                if(isSinglePanel){
                                    btn_submit.toggleClass('btn-primary btn-info');
                                    btn_submit.find('.indicator-label').text('Update');
                                } else {
                                    $(`#${formId}`).trigger('reset');
                                    getNotesData(route, formId);
                                }
                            } else {
                                alert(res.message);
                                window.location.replace(`${target}`);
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
}

editDataHandler = (route, formId) => {
    $(`#panel_${route}`).on('click', '.edit', function (e) {
        e.preventDefault()
    
        let id = $(this).data('id')

        $.ajax({
            url: `${base_url}/${route}/edit/${id}`,
            method: 'POST',
            dataType: 'json',
            data: {
                [`${csrf_token_name}`]: csrf_token_hash,
            },
            success: data => {
                hideOverlay()
                csrf_token_hash = data.csrf_token_hash;

                if (data.status == 200) {
                    loadNotesData(formId, data.data);
                } else {
                    alert(data.message);
                    window.location.replace(`${target}`);
                }
            },
            error: e => {
                hideOverlay();
                alert(e.responseJSON.message);
            }
        })
    });
}

deleteDataHandler = (route, formId) => {
    let formParent = $(`#${formId}`).parent();
    let isSinglePanel = formParent.hasClass('singlepanel');
    let elementId = isSinglePanel ? `#form_${route}` : `#panel_${route}`;
    let btn_submit = formParent.find("#kt_sign_in_submit");

    $(elementId).on('click', '.delete', function (e) {
        e.preventDefault()
    
        let id = $(this).data('id')
    
        Swal.fire({
          title: 'Hapus data!',
          text: 'Apakah anda yakin akan menghapus data ini ?',
          icon: 'warning',
          showCancelButton: true,
          reverseButtons: true,
          confirmButtonColor: '#f1416c',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Kirim',
          cancelButtonText: 'Batal'
        }).then(result => {
          if (result.isConfirmed) {
            showOverlay('Proses menghapus data . . .')
    
            $.ajax({
              url: `${base_url}/${route}/process_delete`,
              method: 'POST',
              dataType: 'json',
              data: {
                [`${csrf_token_name}`]: csrf_token_hash,
                id : id,
              },
              success: data => {
                hideOverlay()
                csrf_token_hash = data.csrf_token_hash;
    
                if (data.status == 200) {
                  alert(data.message);
                  if(isSinglePanel){
                      $(`#${formId}`).trigger('reset');
                      btn_submit.find('.indicator-label').text('Submit');
                      btn_submit.removeClass('btn-info').addClass('btn-primary');
                  } else {
                    getNotesData(route, formId);
                  }
                } else {
                  alert(data.message);
                  window.location.replace(`${target}`);
                }
              },
              error: e => {
                hideOverlay();
                alert(e.responseJSON.message);
              }
            })
          }
        })
    })
}

resetFormHandler = (formId) => {
    $(`#${formId}`).on('reset', function (e) {
        $(this).find('input, select, textarea, .fv-plugins-message-container').empty();
    });
}

resumeFieldSyncHandler = (formId) => {
    const fields = [
        "diagnosa_akhir",
        "diagnosa_awal",
        "diagnosa_banding",
        "diagnosa_kerja",
        "diagnosis_hispatologi",
        "differensial_diagnosis",
        "discharge_planning",
        "gangguan_medis",
        "hasil_dibawa_pulang",
        "informasi_medis",
        "informasi_tambahan",
        "instruksi_pulang",
        "keluhan",
        "keluhan_utama",
        "kontrol_alasan",
        "kontrol_rencana",
        "kontrol_terapi",
        "kontrol_tgl",
        "kontrol_tindak_lanjut_konsul_spesialis_lain",
        "kontrol_tindak_lanjut_lain_lain",
        "kontrol_tindak_lanjut_tgl",
        "kronologis",
        "obat_pulang",
        "obat_terapi_pulang",
        "pemeriksaan_fisik",
        "pemeriksaan_penunjang",
        "pemeriksaan_penunjang_dahulu",
        "pengkajian_fungsi",
        "pengobatan_dan_tindakan",
        "prognosa",
        "rekomendasi_lanjutan",
        "rekonsiliasi_obat",
        "ringkasan_pengobatan",
        "ringkasan_riwayat_penyakit",
        "ringkasan_riwayat_penyakit_dahulu",
        "riwayat_operasi",
        "riwayat_penyakit_keluarga",
        "sebab_dirawat",
        "sejarah_imunisasi",
        "terapi",
        "terapi_non_obat",
        "terapi_obat",
        "terapi_tindakan"
    ];

    fields.forEach(field => {
        let $field = $(`#${formId}`).find(`#${field}`);
        let $field2 = $(`.${field}`);
        if($field.length > 0){
            $(`[name="${field}"]`).val($field.val());
        }
        if($field2.length > 0){
            $field2.text($field.val());
        }
    });
}

getFormData = (formId) => {
    let _data = $(`#${formId}`).serializeArray();
    let data = {};

    $.map(_data, function(n, i) {
        data[n['name']] = n['value'];
    });

    return data;
}

getNotesData = (route, formId) => {
    $.get(`${base_url}/${route}/get_data`, function(html){
        $(`#${formId}`).closest('.panel').find('#result').html(html);
    });
}

loadNotesData = (formId, data) => {
    for(let id in data) {
        let field = $(`#${formId}`).find(`#${id}`);
        if(field.attr('type') == 'checkbox' || field.attr('type') == 'radio'){
            field.prop('checked', data[id]);
        } else {
            field.val(data[id]);
        }
    }
}

pluginInit = () => {
    $('.flatpickr').each(function () {
        let flatpickrOptions = {
            dateFormat: $(this).data('format'),
        }
        if($(this).data('time')){
            flatpickrOptions['enableTime'] = true;
            flatpickrOptions['time_24hr'] = true;
        }
        $(this).flatpickr(flatpickrOptions);
    });

    $('.select2s').select2({
        placeholder: 'Select an option',
    });
}

formCustomization = () => {
    $('textarea').css({ 'resize': 'none', 'overflow': 'hidden' }).on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });    
    $('.resume').css({'color': '#007aff'});
    $('.panel').css({ 'margin-bottom': '50px' });
}

eventsHandler = () => {
    $(document).on('click', '.export_pdf', function () {
        let uri;
        let singlePanel = $(this).closest('.singlepanel');
        let param = $(this).data('param');
            param = param ? `?param=${param}` : '';
        if(singlePanel.length > 0){
            uri = singlePanel.find('form').attr('id').replace('form_', '');
        } else {
            uri = $(this).closest('.row').attr('id').replace('panel_', '');
        }
        showOverlay('Proses mencetak data . . .');
        $.ajax({
            url: `${base_url}${uri}/log_pdf`,
            method: 'POST',
            dataType: 'json',
            data: {
                [`${csrf_token_name}`]: csrf_token_hash
            },
            success: (res) => {
                hideOverlay();
                csrf_token_hash = res.csrf_token_hash;
                if(res.status == 200){
                    window.open(`${base_url}${uri}/pdf${param}`, '_blank')
                } else {
                    alert(res.message);
                }
            },
            error: (xhr, status, error) => {
                console.error('Error logging PDF:', error);
            }
        });
    })
    $(document).on('click', '.interactive-button', function () {
        let val = $(this).data('value');
        let parent = $(this).parent();
        parent.find('.active').removeClass('active');
        $(this).addClass('active');
        // begin 444_erm_dnr
        if(parent.hasClass('444_erm_dnr')){
            let form = parent.closest('form');
            if(val == 'Pasien'){
                showOverlay();
                $.getJSON(`${base_url}/444_erm_dnr/get_data_pasien`, function (res) {
                    hideOverlay();
                    if(res.status == 200){
                        let data = res.data;
                        form.find('#nama_pemberi_pernyataan').val(data.nama_pasien).attr('readonly', true).css('background-color', '#f1f1f1');
                        form.find('#umur_pemberi_pernyataan').val(data.umur).attr('readonly', true).css('background-color', '#f1f1f1');
                        form.find('#alamat_pemberi_pernyataan').val(`${data.alamat}, ${data.alamat2}`).attr('readonly', true).css('background-color', '#f1f1f1');
                        form.find('#telpon_pemberi_pernyataan').val(data.mobile_phone).attr('readonly', true).css('background-color', '#f1f1f1');
                        form.find('.fv-plugins-message-container').empty();
                    }
                });        
            } else {
                form.find('#nama_pemberi_pernyataan').val('').removeAttr('readonly').css('background-color', '');
                form.find('#umur_pemberi_pernyataan').val('').removeAttr('readonly').css('background-color', '');
                form.find('#alamat_pemberi_pernyataan').val('').removeAttr('readonly').css('background-color', '');
                form.find('#telpon_pemberi_pernyataan').val('').removeAttr('readonly').css('background-color', '');
                form.find('.fv-plugins-message-container').empty();
            }
        } 
        // end 444_erm_dnr
        parent.next().val(val);
    });
}

singnaturePadHandler = (formId) => {
    if($(`#${formId}`).find('#signature_pad').length > 0){
        signaturePad[formId] = new SignaturePad(
            document.getElementById(`signature_pad_${formId}`),
            {
              penColor: '#000000'
            }
          )
    
          $(`#clear_signature_${formId}`).click(function (e) {
            e.preventDefault()
            
            signaturePad[formId].clear()
          })
          
          $(`#undo_signature_${formId}`).click(function (e) {
            e.preventDefault()
            
            var data_signature_pad = signaturePad[formId].toData()
            if (data_signature_pad) {
              data_signature_pad.pop();
              signaturePad[formId].fromData(data_signature_pad)
            }
        });
    }
}