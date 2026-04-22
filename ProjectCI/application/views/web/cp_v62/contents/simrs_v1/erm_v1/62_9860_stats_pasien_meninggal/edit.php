<div class="d-flex flex-column flex-column-fluid">
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Edit Stats Pasien Meninggal</h1>
            </div>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-xxl">
            <form class="form w-100" novalidate="novalidate" id="form_edit" action="#">
                <input type="hidden" id="id" name="id" value="<?= $pasien['id'] ?>">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mt-4">
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="meninggal_tanggal">Tanggal Meninggal <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control flatpickr-input" id="meninggal_tanggal" name="meninggal_tanggal" type="text" value="<?= $pasien['meninggal_tanggal'] ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="no_rm">No. RM <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="no_rm" name="no_rm" type="text" value="<?= $pasien['no_rm'] ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="pasien_nama">Nama Pasien <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="pasien_nama" name="pasien_nama" type="text" value="<?= $pasien['pasien_nama'] ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="pasien_klasifikasi">Klasifikasi Pasien <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <select class="form-control" id="pasien_klasifikasi" name="pasien_klasifikasi">
                                                            <option value="">Pilih Klasifikasi</option>
                                                            <option value="ANAK" <?= $pasien['pasien_klasifikasi'] == 'ANAK' ? 'selected' : '' ?>>ANAK</option>
                                                            <option value="DEWASA" <?= $pasien['pasien_klasifikasi'] == 'DEWASA' ? 'selected' : '' ?>>DEWASA</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="pasien_umur">Umur Pasien <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="pasien_umur" name="pasien_umur" type="number" value="<?= $pasien['pasien_umur'] ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="pasien_gender">Jenis Kelamin <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <select class="form-control" id="pasien_gender" name="pasien_gender">
                                                            <option value="">Pilih Jenis Kelamin</option>
                                                            <option value="1" <?= $pasien['pasien_gender'] == '1' ? 'selected' : '' ?>>Laki-laki</option>
                                                            <option value="2" <?= $pasien['pasien_gender'] == '2' ? 'selected' : '' ?>>Perempuan</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="meninggal_48jam">Meninggal dalam 48 Jam <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <select class="form-control" id="meninggal_48jam" name="meninggal_48jam">
                                                            <option value="">Pilih</option>
                                                            <option value="≤" <?= $pasien['meninggal_48jam'] == '≤' ? 'selected' : '' ?>>≤</option>
                                                            <option value="≥" <?= $pasien['meninggal_48jam'] == '≥' ? 'selected' : '' ?>>≥</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="unit">Unit <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="unit" name="unit" type="text" value="<?= $pasien['unit'] ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="diagnosa">Diagnosa <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <textarea class="form-control" id="diagnosa" name="diagnosa"><?= $pasien['diagnosa'] ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <a href="<?= base_url('62_9860_stats_pasien_meninggal') ?>" class="btn btn-light me-2">Cancel</a>
                                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                        <span class="indicator-label">Submit </span>
                                        <span class="indicator-progress">Please wait...
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>