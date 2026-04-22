<!--begin::Content wrapper-->
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
            <!--begin::Page title-->
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <!--begin::Title-->
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                    <?= $title ?>
                </h1>
                <!--end::Title-->
            </div>
            <!--end::Page title-->
            <!--begin::Actions-->
            <div class="d-flex align-items-center gap-2 gap-lg-3">

            </div>
            <!--end::Actions-->
        </div>
        <!--end::Toolbar container-->
    </div>
    <!--end::Toolbar-->
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container container-xxl">
            <form class="form w-100" novalidate="novalidate" id="update_master_jurnal" action="#">
                <input type="hidden" value="<?= $kode_transaksi ?>" id="kode_transaksi" name="kode_transaksi" />
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12">
                                                <div class="fv-row mb-7">
                                                    <label for="nama_jenis_jurnal">Jenis Jurnal <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <select class="form-select" disabled aria-label="Default select example" id="nama_jenis_jurnal" name="nama_jenis_jurnal">
                                                            <option value="Jurnal Umum" selected>Jurnal Umum</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-12">
                                                <div class="fv-row mb-8">
                                                    <label for="tanggal_transaksi">Tanggal Transaksi <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input type="date" class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" value="<?= $tanggal_transaksi ?>"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="form-group row">
                                            <div class="fv-row mb-8">
                                                <label for="ket">Keterangan <span class="text-danger">*</span></label>
                                                <textarea class="form-control" rows="5" name="ket" id="ket" placeholder="Masukkan keterangan"><?= $keterangan ?></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                
                                <div class="mb-12">
                                    <!--begin::Repeater-->
                                    <div id="debit">
                                        <!--begin::Form group-->
                                        <div class="form-group">
                                            <div data-repeater-list="debit">
                                                <?php foreach ($detail['data_debit'] as $index => $debitEntry) : ?>

                                                <div data-repeater-item>
                                                    <div class="form-group row mt-2">
                                                        <div class="col-md-2 mb-3">
                                                            <a href="javascript:;" data-repeater-delete class="btn btn-flex btn-sm btn-danger mt-3 mt-md-9">
                                                                Delete
                                                            </a>
                                                        </div>
                                                        <div class="fv-row col-md-5">
                                                            <label class="form-label">Akun Debit:</label>
                                                            <select class="form-select debit_coa mb-2" data-kt-repeater="select2_debit" data-placeholder="Pilih akun debit" name="akun_debit_kredit" data-default="<?= $debitEntry['no_coa'] ?>">
                                                                <option value="<?= $debitEntry["no_coa"] ?>" selected><?= $debitEntry["no_coa"] . " - ". $debitEntry["nama_akun_coa"] ?></option>
                                                            </select>
                                                        </div>
                                                        <div class="fv-row col-md-5">
                                                            <label class="form-label">Jumlah:</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text">Rp</span>
                                                                <input type="text" class="form-control mb-2 mb-md-0 jumlah_transaksi" data-kt-repeater="jumlah_transaksi_debit" placeholder="Masukkan jumlah transaksi" name="jumlah_transaksi" value="<?= $debitEntry['jumlah_transaksi'] ?>"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <a href="javascript:;" data-repeater-create class="btn btn-primary btn-sm mt-2" id="add-debit-row">
                                            Tambah Debit
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="mb-12">
                                    <!--begin::Repeater-->
                                    <div id="kredit">
                                        <!--begin::Form group-->
                                        <div class="form-group">
                                            <div data-repeater-list="kredit">
                                                <?php foreach ($detail['data_kredit'] as $index => $kreditEntry) : ?>
                                                    
                                                <div data-repeater-item>
                                                    <div class="form-group row mt-2">
                                                        <div class="col-md-2 mb-3">
                                                            <a href="javascript:;" data-repeater-delete class="btn btn-flex btn-sm btn-danger mt-3 mt-md-9">
                                                                Delete
                                                            </a>
                                                        </div>
                                                        <div class="fv-row col-md-5">
                                                            <label class="form-label">Akun Kredit:</label>
                                                            <select class="form-select kredit_coa mb-2" data-kt-repeater="select2_kredit" data-placeholder="Pilih akun kredit" name="akun_debit_kredit" data-default="<?= $kreditEntry['no_coa'] ?>">
                                                                <option value="<?= $kreditEntry["no_coa"] ?>" selected><?= $kreditEntry["no_coa"] . " - ". $kreditEntry["nama_akun_coa"] ?></option>
                                                            </select>
                                                        </div>
                                                        <div class="fv-row col-md-5">
                                                            <label class="form-label">Jumlah:</label>
                                                            <div class="input-group">
                                                                <span class="input-group-text">Rp</span>
                                                                <input type="text" class="form-control mb-2 mb-md-0 jumlah_transaksi" data-kt-repeater="jumlah_transaksi_kredit" placeholder="Masukkan jumlah transaksi" name="jumlah_transaksi" value="<?= $kreditEntry['jumlah_transaksi'] ?>"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <?php endforeach; ?>

                                            </div>
                                        </div>

                                        <a href="javascript:;" data-repeater-create class="btn btn-primary btn-sm mt-2" id="add-kredit-row">
                                            Tambah Kredit
                                        </a>
                                    </div>
                                </div>

                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <a href="<?= base_url($this->_class) ?>" class="btn btn-light me-2">Cancel</a>
                                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                        <span class="indicator-label">Update </span>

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
        <!--end::Content container-->
    </div>
    <!--end::Content-->
</div>
<!--end::Content wrapper-->