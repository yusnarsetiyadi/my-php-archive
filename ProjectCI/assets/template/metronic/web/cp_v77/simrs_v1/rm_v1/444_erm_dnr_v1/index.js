'use strict'

var signaturePadPasien_444 = ''
var validator_444 = ''

let Erm444 = (function () {
  let handleForm444 = () => {
    const form = document.getElementById('form_444')

    validator_444 = FormValidation.formValidation(form, {
      fields: {
        notes_444_status_pemberi_pernyataan: {
          validators: {
            notEmpty: {
              message: 'Mohon pilih status pemberi pernyataan'
            }
          }
        },
        diagnosa_awal: {
          validators: {
            notEmpty: {
              message: 'Mohon isi diagnosa awal'
            }
          }
        },
        diagnosa_akhir: {
          validators: {
            notEmpty: {
              message: 'Mohon isi diagnosa akhir'
            }
          }
        },
        diagnosa_banding: {
          validators: {
            notEmpty: {
              message: 'Mohon isi diagnosa banding'
            }
          }
        },
        terapi_obat: {
          validators: {
            notEmpty: {
              message: 'Mohon isi terapi obat'
            }
          }
        },
        notes_444_ttd_pasien: {
          validators: {
            notEmpty: {
              message: 'Mohon isi tanda tangan pasien'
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
    })

    $('#form_444').on('submit', function (e) {
      e.preventDefault()

      if (!signaturePadPasien_444.isEmpty()) {
        $('input[name=notes_444_ttd_pasien]').val(
          signaturePadPasien_444.toDataURL('image/png')
        )
      }

      if (validator_444) {
        validator_444.validate().then(function (status) {
          if (status == 'Valid') {
            showOverlay('Proses menyimpan data . . .')

            let data = $('#form_444').serialize()
            let url = $('#form_444').attr('href')

            $.ajax({
              url: url,
              type: 'POST',
              dataType: 'JSON',
              data,
              success: data => {
                hideOverlay()

                $('#form_444')
                  .find('#csrf_token_hash_444')
                  .val(data.csrf_token_hash)

                location.reload()
              },
              error: data => {
                hideOverlay()

                if (typeof data.responseJSON == 'undefined') {
                  Swal.fire(
                    'Gagal !',
                    `${data.status} - ${data.statusText}`,
                    'error'
                  )
                } else {
                  Swal.fire('Gagal !', data.responseJSON.message, 'error')

                  $('#form_444')
                    .find('#csrf_token_hash_444')
                    .val(data.responseJSON.csrf_token_hash)
                }
              }
            })
          }
        })
      }
    })
  }

  let handleSignaturePad = () => {
    signaturePadPasien_444 = new SignaturePad(
      document.getElementById('notes_444_ttd_pasien'),
      {
        penColor: '#000000'
      }
    )

    $('#clear_notes_444_ttd_pasien').click(function (e) {
      e.preventDefault()

      signaturePadPasien_444.clear()
      $('input[name=notes_444_ttd_pasien]').val('')
    })

    $('#undo_notes_444_ttd_pasien').click(function (e) {
      e.preventDefault()

      var data_signature_pad = signaturePadPasien_444.toData()
      if (data_signature_pad) {
        data_signature_pad.pop()
        signaturePadPasien_444.fromData(data_signature_pad)
      }
    })

    signaturePadPasien_444.fromDataURL(
      $('input[name=notes_444_ttd_pasien]').val()
    )
  }

  let handlePemberiPertanyaan = () => {
    $('input[name=notes_444_status_pemberi_pernyataan]').change(function (e) {
      e.preventDefault()

      if ($(this).val() == 'Pasien') {
        $('[name=notes_444_telpon_pemberi_pernyataan]').val('')
        $('[name=notes_444_nama_pemberi_pernyataan]').val('')
        $('[name=notes_444_umur_pemberi_pernyataan]').val('')
        $('[name=notes_444_alamat_pemberi_pernyataan]').val('')

        $('[name=notes_444_telpon_pemberi_pernyataan]')
          .closest('.fv-row')
          .hide('fast')
        $('[name=notes_444_nama_pemberi_pernyataan]')
          .closest('.fv-row')
          .hide('fast')
        $('[name=notes_444_umur_pemberi_pernyataan]')
          .closest('.fv-row')
          .hide('fast')
        $('[name=notes_444_alamat_pemberi_pernyataan]')
          .closest('.fv-row')
          .hide('fast')

        let note_fields = [
          'notes_444_telpon_pemberi_pernyataan',
          'notes_444_nama_pemberi_pernyataan',
          'notes_444_umur_pemberi_pernyataan',
          'notes_444_alamat_pemberi_pernyataan'
        ]

        let fv_fields = validator_444.getFields()
        $.each(fv_fields, function (k, v) {
          if (note_fields.includes(k)) {
            validator_444.removeField(k)
          }
        })
      } else {
        $('[name=notes_444_telpon_pemberi_pernyataan]')
          .closest('.fv-row')
          .show('fast')
        $('[name=notes_444_nama_pemberi_pernyataan]')
          .closest('.fv-row')
          .show('fast')
        $('[name=notes_444_umur_pemberi_pernyataan]')
          .closest('.fv-row')
          .show('fast')
        $('[name=notes_444_alamat_pemberi_pernyataan]')
          .closest('.fv-row')
          .show('fast')

        validator_444.addField('notes_444_telpon_pemberi_pernyataan', {
          validators: {
            notEmpty: {
              message: 'Mohon isi no. telp pemberi pernyataan'
            }
          }
        })
        validator_444.addField('notes_444_nama_pemberi_pernyataan', {
          validators: {
            notEmpty: {
              message: 'Mohon isi nama pemberi pernyataan'
            }
          }
        })
        validator_444.addField('notes_444_umur_pemberi_pernyataan', {
          validators: {
            notEmpty: {
              message: 'Mohon isi umur pemberi pernyataan'
            }
          }
        })
        validator_444.addField('notes_444_alamat_pemberi_pernyataan', {
          validators: {
            notEmpty: {
              message: 'Mohon isi alamat pemberi pernyataan'
            }
          }
        })
      }
    })
  }

  let handleDelete444 = () => {
    $('#delete_444').click(function (e) {
      e.preventDefault()

      let url = $(this).attr('href')
      let csrf_name = $('#csrf_token_hash_444').attr('name')
      let csrf_token = $('#csrf_token_hash_444').val()

      Swal.fire({
        title: 'Hapus Berkas!',
        text: 'Apakah anda yakin akan menghapus berkas ini ?',
        icon: 'warning',
        showCancelButton: true,
        reverseButtons: true,
        confirmButtonColor: '#f1416c',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Kirim',
        cancelButtonText: 'Batal'
      }).then(result => {
        if (result.isConfirmed) {
          showOverlay('Proses menghapus berkas . . .')

          $.ajax({
            url: url,
            type: 'POST',
            dataType: 'JSON',
            data: {
              [csrf_name]: csrf_token
            },
            success: data => {
              hideOverlay()
              location.reload()
            },
            error: data => {
              hideOverlay()

              if (typeof data.responseJSON == 'undefined') {
                Swal.fire(
                  'Gagal !',
                  `${data.status} - ${data.statusText}`,
                  'error'
                )
              } else {
                Swal.fire('Gagal !', data.responseJSON.message, 'error')

                $('#form_444')
                  .find('#csrf_token_hash_444')
                  .val(data.responseJSON.csrf_token_hash)
              }
            }
          })
        }
      })
    })
  }

  return {
    init: () => {
      handleForm444(),
        handleSignaturePad(),
        handlePemberiPertanyaan(),
        handleDelete444()
    },
    alert: () => alert('alert from 4444')
    // refresh: () => refresh()
  }
})()

jQuery(document).ready(function () {
  Erm444.init()
  KTApp.init()
  $('#erm_131 .label_id_visit:first').trigger('click')
  $('#erm_131 input[name="id_visit"]:first').trigger('click')
})
