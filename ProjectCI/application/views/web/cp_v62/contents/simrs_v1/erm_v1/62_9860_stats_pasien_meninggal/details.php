<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="row mt-8">
            <div class="col-6 col-md-6 col-lg-6 col-sm-12">
                <div class="p-2">
                    <div class="row">
                        <div class="card p-0">
                            <div class="card-header">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-900">Detail Pasien Meninggal</span>
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        Tanggal Meninggal
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['meninggal_tanggal'] ?>
                                    </div>
                                </div>
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        No. RM
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['no_rm'] ?>
                                    </div>
                                </div>
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        Nama Pasien
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['pasien_nama'] ?>
                                    </div>
                                </div>
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        Klasifikasi Pasien
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['pasien_klasifikasi'] ?>
                                    </div>
                                </div>
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        Umur Pasien
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['pasien_umur'] ?>
                                    </div>
                                </div>
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        Jenis Kelamin
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['pasien_gender'] ?>
                                    </div>
                                </div>
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        Meninggal dalam 48 Jam
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['meninggal_48jam'] ?>
                                    </div>
                                </div>
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        Unit
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['unit'] ?>
                                    </div>
                                </div>
                                <div class="row pt-1 pb-1">
                                    <div class="col-3">
                                        Diagnosa
                                    </div>
                                    <div class="col-1">
                                        :
                                    </div>
                                    <div class="col-8">
                                        <?= $pasien['diagnosa'] ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <a href="<?= base_url('62_9860_stats_pasien_meninggal') ?>" class="btn btn-light">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>