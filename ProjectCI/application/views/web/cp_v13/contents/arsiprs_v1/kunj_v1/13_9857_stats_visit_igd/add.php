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
            <form class="form w-100 mt-8" novalidate="novalidate" id="form_add" action="<?= "$url/store"; ?>">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mt-4">
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="periode">Periode <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="periode" name="periode" type="date">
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
                                                    <label for="igd_trauma_baru">IGD Trauma Baru <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_trauma_baru" name="igd_trauma_baru" type="number" min="0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="igd_trauma_lama">IGD Trauma Lama <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_trauma_lama" name="igd_trauma_lama" type="number" min="0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="igd_trauma_total">IGD Trauma Total <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_trauma_total" name="igd_trauma_total" type="number" min="0" readonly style="background: rgba(189, 185, 185, 0.1);">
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
                                                    <label for="igd_nontrauma_baru">IGD Nontrauma Baru <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_nontrauma_baru" name="igd_nontrauma_baru" type="number" min="0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="igd_nontrauma_lama">IGD Nontrauma Lama <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_nontrauma_lama" name="igd_nontrauma_lama" type="number" min="0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="igd_nontrauma_total">IGD Nontrauma Total <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_nontrauma_total" name="igd_nontrauma_total" type="number" min="0" readonly style="background: rgba(189, 185, 185, 0.1);">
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
                                                    <label for="igd_baru">IGD Baru <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_baru" name="igd_baru" type="number" min="0" readonly style="background: rgba(189, 185, 185, 0.1);">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="igd_lama">IGD Lama <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_lama" name="igd_lama" type="number" min="0" readonly style="background: rgba(189, 185, 185, 0.1);">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12">
                                        <div class="form-group col">
                                            <div class="col-12 col-lg-12 col-sm-12">
                                                <div class="fv-row">
                                                    <label for="igd_total">IGD Total <span class="text-danger">*</span></label>
                                                    <div class="form">
                                                        <input class="form-control" id="igd_total" name="igd_total" type="number" min="0" readonly style="background: rgba(189, 185, 185, 0.1);">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <a href="<?= $url; ?>" class="btn btn-light me-2">Cancel</a>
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