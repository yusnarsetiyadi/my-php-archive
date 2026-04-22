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
            
            <div class="row mt-8">

                <div class="col-6 col-md-6 col-lg-6 col-sm-12">
                    <div class="p-2">

                        <div class="row">
                            <div class="card p-0">
                                
                                <div class="card-header">
                                    <!--begin::Title-->
                                    <h3 class="card-title align-items-start flex-column">            
                                        <span class="card-label fw-bold text-gray-900">Detail Data Order</span>
                                    </h3>
                                    <!--end::Title-->
                                </div>
                                
                                <div class="card-body">
                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Periode
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                            <?= $stat_kunj_rad['periode']?>                                       
                                        </div>
                                    </div>

                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Kunjungan Radiologi Baru
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                        <?= $stat_kunj_rad['kunj_rad_baru']?>                                 
                                        </div>
                                    </div>

                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Kunjungan Radiologi Lama
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                        <?= $stat_kunj_rad['kunj_rad_lama']?>                                       
                                        </div>
                                    </div>

                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Total Kunjungan Radiologi
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                            <?= $stat_kunj_rad['kunj_rad_total']?>                                       
                                         </div>
                                    </div>

                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Order Radiologi USG
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                            <?= $stat_kunj_rad['order_rad_usg']?>                                        
                                        </div>
                                    </div>

                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Order Radiologi USG Kebidanan
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                        <?= $stat_kunj_rad['order_rad_usg_kebidanan']?>                                        
                                        </div>
                                    </div>

                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Order Radiologi CT Scan
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                        <?= $stat_kunj_rad['order_rad_ct_scan']?>                                        
                                        </div>
                                    </div>

                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Order Radiologi Rontgen
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                            <?= $stat_kunj_rad['order_rad_rontgen']?>                                      
                                        </div>
                                    </div>

                                    <div class="row pt-1 pb-1">
                                        <div class="col-3">
                                            Total Order Radiologi
                                        </div>
                                        <div class="col-1">
                                            :
                                        </div>
                                        <div class="col-8">
                                        <?= $stat_kunj_rad['order_rad_total']?>                                        
                                        </div>
                                    </div>

                                </div>
                                <div class="card-footer">
                                    <div class="d-flex justify-content-end">
                                        <a href="<?= base_url($this->_class) ?>" class="btn btn-light">Back</a>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
</div>
<!--end::Content wrapper-->