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
                <button id="export_pdf" class="btn btn-sm btn-success">PDF</button>
                <button id="export_excel" class="btn btn-sm btn-success">Excel</button>
                <a href="<?= base_url($this->_class . '/add') ?>" class="btn btn-sm btn-primary">Tambah</a>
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

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="row mt-3 justify-content-center" id="table_container">
                                <div class="col-12">
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_stat_radiologi"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle">No.</th>
                                                <th class="text-center align-middle">Actions</th>
                                                <th class="text-center align-middle">Periode</th>
                                                <th class="text-center align-middle">Kunjungan Radiologi Baru</th>
                                                <th class="text-center align-middle">Kunjungan Radiologi Lama</th>
                                                <th class="text-center align-middle">Total Kunjungan Radiologi</th>
                                                <th class="text-center align-middle">Order Radiologi USG</th>
                                                <th class="text-center align-middle">Order Radiologi USG Kebidanan</th>
                                                <th class="text-center align-middle">Order Radiologi CT Scan</th>
                                                <th class="text-center align-middle">Order Radiologi Rontgen</th>
                                                <th class="text-center align-middle">Total Order Radiologi</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row mt-3" >
                                <div class="col-md-3">
                                    <select id="filter_year" name="filter_year" class="form-select">
                                        <?php
                                        foreach ($list_tahun as $key => $data):
                                        ?>
                                            <option value="<?php echo $data->tahun; ?>"><?php echo $data->tahun; ?></option>
                                        <?php
                                        endforeach;
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mt-3 justify-content-center" >
                                <div class="col-12">
                                    <h4 id="table_order_rad_total_kunj_title">Kunjungan Radiologi Tahun <span class="year_start"></span>-<span class="year_end">2019</span></h4>
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_order_rad_total_kunj"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle">JAN</th>
                                                <th class="text-center align-middle">FEB</th>
                                                <th class="text-center align-middle">MAR</th>
                                                <th class="text-center align-middle">APR</th>
                                                <th class="text-center align-middle">MAY</th>
                                                <th class="text-center align-middle">JUN</th>
                                                <th class="text-center align-middle">JUL</th>
                                                <th class="text-center align-middle">AUG</th>
                                                <th class="text-center align-middle">SEP</th>
                                                <th class="text-center align-middle">OCT</th>
                                                <th class="text-center align-middle">NOV</th>
                                                <th class="text-center align-middle">DEC</th>
                                                <th class="text-center align-middle"><b>TOTAL</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center" >
                                <div class="chart" id="chart_order_rad_total_kunj" style="height: 350px; min-height: 365px;"></div>
                            </div>
                            <div class="row mt-3 justify-content-center">
                                <div class="chart" id="chart_order_rad_total_kunj_per_year" style="height: 350px; min-height: 365px;"></div>
                            </div>

                            <div class="row mt-3 justify-content-center" >
                                <div class="col-12 table-responsive">
                                    <h4 id="table_order_rad_lama_baru_title">Kunjungan Radiologi Lama & Baru Tahun <span class="year_start"></span>-<span class="year_end">2019</span></h4>
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_order_rad_lama_baru"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th rowspan="2" class="text-center align-middle"></th>
                                                <th colspan="3" class="text-center align-middle">JAN-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">FEB-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">MAR-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">APR-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">MAY-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">JUN-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">JUL-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">AUG-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">SEP-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">OCT-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">NOV-<span class="short_year">24</span></th>
                                                <th colspan="3" class="text-center align-middle">DEC-<span class="short_year">24</span></th>
                                                <th rowspan="2" class="text-center align-middle">TOTAL</th>
                                            </tr>
                                            <tr>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                                <th>Baru</th>
                                                <th>Lama</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center" >
                                <div class="chart" id="chart_order_rad_lama_baru" style="height: 350px; min-height: 365px;"></div>
                            </div>
                            <div class="row mt-3 justify-content-center">
                                <div class="chart" id="chart_order_rad_lama_baru_per_year" style="height: 350px; min-height: 365px;"></div>
                            </div>

                            <div class="row mt-3 justify-content-center" >
                                <div class="col-12">
                                    <h4 id="table_order_rad_total_order_title">ORDER Radiologi Tahun <span class="year_start"></span>-<span class="year_end">2019</span></h4>
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_order_rad_total_order"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle">JAN</th>
                                                <th class="text-center align-middle">FEB</th>
                                                <th class="text-center align-middle">MAR</th>
                                                <th class="text-center align-middle">APR</th>
                                                <th class="text-center align-middle">MAY</th>
                                                <th class="text-center align-middle">JUN</th>
                                                <th class="text-center align-middle">JUL</th>
                                                <th class="text-center align-middle">AUG</th>
                                                <th class="text-center align-middle">SEP</th>
                                                <th class="text-center align-middle">OCT</th>
                                                <th class="text-center align-middle">NOV</th>
                                                <th class="text-center align-middle">DEC</th>
                                                <th class="text-center align-middle"><b>TOTAL</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center" >
                                <div class="chart" id="chart_order_rad_total_order" style="height: 350px; min-height: 365px;"></div>
                            </div>
                            <div class="row mt-3 justify-content-center">
                                <div class="chart" id="chart_order_rad_total_order_per_year" style="height: 350px; min-height: 365px;"></div>
                            </div>

                            <div class="row mt-3 justify-content-center" >
                                <div class="col-12 table-responsive">
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_order_rad_order"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th rowspan="2" class="text-center align-middle"></th>
                                                <th colspan="5" class="text-center align-middle">JAN-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">FEB-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">MAR-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">APR-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">MAY-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">JUN-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">JUL-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">AUG-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">SEP-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">OCT-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">NOV-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">DEC-<span class="short_year"></span></th>
                                                <th rowspan="2" class="text-center align-middle">TOTAL</th>
                                            </tr>
                                            <tr>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center" >
                                <div class="chart" id="chart_order_rad_order" style="height: 350px; min-height: 365px;"></div>
                            </div>
                            <div class="row mt-3 justify-content-center" >
                                <div class="col-12 table-responsive">
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_order_rad_order_per_year"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th rowspan="2" class="text-center align-middle"></th>
                                                <th colspan="5" class="text-center align-middle">JAN-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">FEB-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">MAR-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">APR-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">MAY-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">JUN-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">JUL-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">AUG-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">SEP-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">OCT-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">NOV-<span class="short_year"></span></th>
                                                <th colspan="5" class="text-center align-middle">DEC-<span class="short_year"></span></th>
                                                <th rowspan="2" class="text-center align-middle">TOTAL</th>
                                            </tr>
                                            <tr>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                                <th>USG</th>
                                                <th>USG Kebidanan</th>
                                                <th>CT Scan</th>
                                                <th>Rontgen</th>
                                                <th>Total</th>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center">
                                <div class="chart" id="chart_order_rad_order_per_year" style="height: 350px; min-height: 365px;"></div>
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