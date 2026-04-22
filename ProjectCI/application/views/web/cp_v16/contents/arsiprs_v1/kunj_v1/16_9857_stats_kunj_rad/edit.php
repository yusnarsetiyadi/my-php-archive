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
            <form class="form w-100 fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate" id="form_edit" action="#">
                <input type="hidden" value="<?= $stat_kunj_rad['id']?>" id="id">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <div class="row mt-4">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="periode">Periode <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control flatpickr-input" id="periode" name="periode" type="text" value="<?= $stat_kunj_rad['periode']?>" readonly="readonly" style="background-color: #e9ecef;pointer-events: none;">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="kunj_rad_baru">Kunjungan Radiologi Baru <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="kunj_rad_baru" name="kunj_rad_baru" type="number" min="0" value="<?= $stat_kunj_rad['kunj_rad_baru']?>">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="kunj_rad_lama">Kunjungan Radiologi Lama <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="kunj_rad_lama" name="kunj_rad_lama" type="number" min="0" value="<?= $stat_kunj_rad['kunj_rad_lama']?>">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="kunj_rad_total">Total Kunjungan Radiologi <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="kunj_rad_total" name="kunj_rad_total" type="number" min="0" value="<?= $stat_kunj_rad['kunj_rad_total']?>" readonly="" style="background: rgba(189, 185, 185, 0.1);">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="order_rad_usg">Order Radiologi USG <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="order_rad_usg" name="order_rad_usg" type="number" min="0" value="<?= $stat_kunj_rad['order_rad_usg']?>">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="order_rad_usg_kebidanan">Order Radiologi USG Kebidanan <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="order_rad_usg_kebidanan" name="order_rad_usg_kebidanan" type="number" min="0" value="<?= $stat_kunj_rad['order_rad_usg_kebidanan']?>">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="order_rad_ct_scan">Order Radiologi CT Scan <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="order_rad_ct_scan" name="order_rad_ct_scan" type="number" min="0" value="<?= $stat_kunj_rad['order_rad_ct_scan']?>">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="order_rad_rontgen">Order Radiologi Rontgen <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="order_rad_rontgen" name="order_rad_rontgen" type="number" min="0" value="<?= $stat_kunj_rad['order_rad_rontgen']?>">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-6 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="order_rad_total">Total Order Radiologi <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="order_rad_total" name="order_rad_total" type="number" min="0" value="<?= $stat_kunj_rad['order_rad_total']?>" readonly="" style="background: rgba(189, 185, 185, 0.1);">
                                                    </div>
                                                <div class="fv-plugins-message-container invalid-feedback"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <a href="<?= base_url($this->_class) ?>" class="btn btn-light me-2">Cancel</a>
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
        <!--end::Content container-->
    </div>
    <!--end::Content-->
</div>
<!--end::Content wrapper-->