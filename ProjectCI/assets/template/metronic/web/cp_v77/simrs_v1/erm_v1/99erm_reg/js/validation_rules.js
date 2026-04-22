const validation_rules = {
        'form_99_catatan_poliklinik': {
            'subjective': {
                validators: {
                    notEmpty: {
                        message: 'Subjective harus diisi'
                    }
                }
            },
            'objective': {
                validators: {
                    notEmpty: {
                        message: 'Objective harus diisi'
                    }
                }
            },
            'assessment': {
                validators: {
                    notEmpty: {
                        message: 'Assessment harus diisi'
                    }
                }
            },
            'plan': {
                validators: {
                    notEmpty: {
                        message: 'Plan harus diisi'
                    }
                }
            }
        },
        'form_85_surat_keterangan_perserta': {
            'nama': {
                validators: {
                    notEmpty: {
                        message: 'Nama harus diisi'
                    }
                }
            },
            'no_kartu': {
                validators: {
                    notEmpty: {
                        message: 'Nomor Kartu harus diisi'
                    }
                }
            },
            'umur': {
                validators: {
                    notEmpty: {
                        message: 'Umur harus diisi'
                    }
                }
            }
        },
        'form_84_surat_pernyataan_bebas_alergi_obat': {
            'nama_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Nama Pasien harus diisi'
                    }
                }
            },
            'umur_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Umur Pasien harus diisi'
                    }
                }
            },
            'alamat_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Alamat Pasien harus diisi'
                    }
                }
            },
            'pekerjaan_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Pekerjaan Pasien harus diisi'
                    }
                }
            },
            'nama_saksi': {
                validators: {
                    notEmpty: {
                        message: 'Nama Saksi harus diisi'
                    }
                }
            },
            'umur_saksi': {
                validators: {
                    notEmpty: {
                        message: 'Umur Saksi harus diisi'
                    }
                }
            },
            'alamat_saksi': {
                validators: {
                    notEmpty: {
                        message: 'Alamat Saksi harus diisi'
                    }
                }
            },
            'pekerjaan_saksi': {
                validators: {
                    notEmpty: {
                        message: 'Pekerjaan Saksi harus diisi'
                    }
                }
            }
        },
        'form_11_resume_medis':{
            'diagnosa_akhir': {
                validators: {
                    notEmpty: {
                        message: 'Diagnosa Akhir harus diisi'
                    }
                }
            },
        },
        'form_83_surat_permintaan_ruangan_rawat': {
            'nama': {
                validators: {
                    notEmpty: {
                        message: 'Nama harus diisi'
                    }
                }
            },
            'umur_tahun': {
                validators: {
                    notEmpty: {
                        message: 'Umur Tahun harus diisi'
                    },
                    numeric: {
                        message: 'Umur Tahun harus berupa angka'
                    }
                }
            },
            'umur_bulan': {
                validators: {
                    notEmpty: {
                        message: 'Umur Bulan harus diisi'
                    },
                    numeric: {
                        message: 'Umur Bulan harus berupa angka'
                    }
                }
            },
            'umur_hari': {
                validators: {
                    notEmpty: {
                        message: 'Umur Hari harus diisi'
                    },
                    numeric: {
                        message: 'Umur Hari harus berupa angka'
                    }
                }
            },
            'diagnosa_medis': {
                validators: {
                    notEmpty: {
                        message: 'Diagnosa Medis harus diisi'
                    }
                }
            },
            'dokter_dpjp': {
                validators: {
                    notEmpty: {
                        message: 'Dokter DPJP harus diisi'
                    }
                }
            },
            'ruangan': {
                validators: {
                    notEmpty: {
                        message: 'Ruangan harus diisi'
                    }
                }
            },
            'no_tempat_tidur': {
                validators: {
                    notEmpty: {
                        message: 'No Tempat Tidur harus diisi'
                    }
                }
            },
            'alasan': {
                validators: {
                    notEmpty: {
                        message: 'Alasan harus diisi'
                    }
                }
            }
        },
        'form_88_surat_rujukan_keluar': {
            'nama': {
                validators: {
                    notEmpty: {
                        message: 'Nama harus diisi'
                    }
                }
            },
            'umur': {
                validators: {
                    notEmpty: {
                        message: 'Umur harus diisi'
                    },
                    numeric: {
                        message: 'Umur harus berupa angka'
                    }
                }
            },
            'alamat': {
                validators: {
                    notEmpty: {
                        message: 'Alamat harus diisi'
                    }
                }
            },
            'lama_perawatan': {
                validators: {
                    notEmpty: {
                        message: 'Lama Perawatan harus diisi'
                    },
                    numeric: {
                        message: 'Lama Perawatan harus berupa angka'
                    }
                }
            },
            'amnanesa': {
                validators: {
                    notEmpty: {
                        message: 'Amanesa harus diisi'
                    }
                }
            }
        },
        'form_89_persetujuan_penolakan_tindakan': {
            'dokter_pelaksana': {
                validators: {
                    notEmpty: {
                        message: 'Dokter Pelaksana harus diisi'
                    }
                }
            },
            'pemberi_informasi': {
                validators: {
                    notEmpty: {
                        message: 'Pemberi Informasi harus diisi'
                    }
                }
            },
            'penerima_informasi': {
                validators: {
                    notEmpty: {
                        message: 'Penerima Informasi harus diisi'
                    }
                }
            },
            'nama_pemberi_pernyataan': {
                validators: {
                    notEmpty: {
                        message: 'Nama Pemberi Pernyataan harus diisi'
                    }
                }
            },
            'umur_pemberi_pernyataan': {
                validators: {
                    notEmpty: {
                        message: 'Umur Pemberi Pernyataan harus diisi'
                    },
                    numeric: {
                        message: 'Umur Pemberi Pernyataan harus berupa angka'
                    }
                }
            },
            'alamat_pemberi_pernyataan': {
                validators: {
                    notEmpty: {
                        message: 'Alamat Pemberi Pernyataan harus diisi'
                    }
                }
            },
            'tindakan': {
                validators: {
                    notEmpty: {
                        message: 'Tindakan harus diisi'
                    }
                }
            },
            'status_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Status Pasien harus diisi'
                    }
                }
            },
            'nama_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Nama Pasien harus diisi'
                    }
                }
            },
            'umur_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Umur Pasien harus diisi'
                    },
                    numeric: {
                        message: 'Umur Pasien harus berupa angka'
                    }
                }
            },
            'alamat_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Alamat Pasien harus diisi'
                    }
                }
            }
        },
        'form_444_erm_dnr': {
            'nama_pemberi_pernyataan': {
                validators: {
                    notEmpty: {
                        message: 'Nama Pemberi Pernyataan harus diisi'
                    }
                }
            },
            'umur_pemberi_pernyataan': {
                validators: {
                    notEmpty: {
                        message: 'Umur Pemberi Pernyataan harus diisi'
                    },
                    numeric: {
                        message: 'Umur Pemberi Pernyataan harus berupa angka'
                    }
                }
            },
            'alamat_pemberi_pernyataan': {
                validators: {
                    notEmpty: {
                        message: 'Alamat Pemberi Pernyataan harus diisi'
                    }
                }
            },
            'telpon_pemberi_pernyataan': {
                validators: {
                    notEmpty: {
                        message: 'Telepon Pemberi Pernyataan harus diisi'
                    }
                }
            },
            'nama_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Nama Pasien harus diisi'
                    }
                }
            },
            'umur_pasien': {
                validators: {
                    notEmpty: {
                        message: 'Umur Pasien harus diisi'
                    },
                    numeric: {
                        message: 'Umur Pasien harus berupa angka'
                    }
                }
            }
        },
        'form_94_gula_darah': {
            'gds': {
                validators: {
                    notEmpty: {
                        message: 'GDS harus diisi'
                    }
                }
            },
            'gdn': {
                validators: {
                    notEmpty: {
                        message: 'GDN harus diisi'
                    }
                }
            },
            'gdpp': {
                validators: {
                    notEmpty: {
                        message: 'GDPP harus diisi'
                    }
                }
            }
        },
        'form_93_observasi': {
            'gcs': {
                validators: {
                    notEmpty: {
                        message: 'GCS harus diisi'
                    }
                }
            },
            'td': {
                validators: {
                    notEmpty: {
                        message: 'TD harus diisi'
                    }
                }
            },
            'n': {
                validators: {
                    notEmpty: {
                        message: 'N harus diisi'
                    }
                }
            },
            'rr': {
                validators: {
                    notEmpty: {
                        message: 'RR harus diisi'
                    }
                }
            },
            't': {
                validators: {
                    notEmpty: {
                        message: 'T harus diisi'
                    }
                }
            },
            'spo2': {
                validators: {
                    notEmpty: {
                        message: 'SpO2 harus diisi'
                    }
                }
            },
            'urin': {
                validators: {
                    notEmpty: {
                        message: 'Urin harus diisi'
                    }
                }
            }
        }
    }
