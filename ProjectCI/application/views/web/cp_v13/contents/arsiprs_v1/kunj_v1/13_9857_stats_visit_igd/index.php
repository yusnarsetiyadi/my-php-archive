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
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_jurnal"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle">No.</th>
                                                <th class="text-center align-middle">Actions</th>
                                                <th class="text-center align-middle">Periode</th>
                                                <th class="text-center align-middle">IGD Trauma Baru</th>
                                                <th class="text-center align-middle">IGD Trauma Lama</th>
                                                <th class="text-center align-middle">IGD Trauma Total</th>
                                                <th class="text-center align-middle">IGD Nontrauma Baru</th>
                                                <th class="text-center align-middle">IGD Nontrauma Lama</th>
                                                <th class="text-center align-middle">IGD Nontrauma Total</th>
                                                <th class="text-center align-middle">IGD Baru</th>
                                                <th class="text-center align-middle">IGD Lama</th>
                                                <th class="text-center align-middle">IGD Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                        </tbody>
                                    </table>
                                    <div class="row mt-3" id="table_container_tahun">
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

                            <div class="row mt-3 justify-content-center" id="table_container_stat">
                                <div class="col-12">
                                    <h4 id="table_stat_jadwal_operasi_total_title">Jadwal Operasi Tahun</h4>
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_stat_jadwal_operasi_total"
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
                                        <tfoot>
                                            <tr>
                                                <th class="text-center align-middle"><b>TOTAL</b></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center" id="table_container_chart">
                                <div class="chart" id="chart_jadwal_operasi" style="height: 350px; min-height: 365px;"></div>
                            </div>

                            <div class="row mt-3 justify-content-center" id="table_container_stat_per_year">
                                <div class="col-12">
                                    <h4 id="table_stat_jadwal_operasi_total_title_per_year">Jadwal Operasi Per Tahun</h4>
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_stat_jadwal_operasi_total_per_year"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle">JAN<span class="short_year"></span></th>
                                                <th class="text-center align-middle">FEB<span class="short_year"></span></th>
                                                <th class="text-center align-middle">MAR<span class="short_year"></span></th>
                                                <th class="text-center align-middle">APR<span class="short_year"></span></th>
                                                <th class="text-center align-middle">MAY<span class="short_year"></span></th>
                                                <th class="text-center align-middle">JUN<span class="short_year"></span></th>
                                                <th class="text-center align-middle">JUL<span class="short_year"></span></th>
                                                <th class="text-center align-middle">AUG<span class="short_year"></span></th>
                                                <th class="text-center align-middle">SEP<span class="short_year"></span></th>
                                                <th class="text-center align-middle">OCT<span class="short_year"></span></th>
                                                <th class="text-center align-middle">NOV<span class="short_year"></span></th>
                                                <th class="text-center align-middle">DEC<span class="short_year"></span></th>
                                                <th class="text-center align-middle"><b>TOTAL</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center" id="table_container_chart_per_year">
                                <div class="chart" id="chart_jadwal_operasi_per_year" style="height: 150px; min-height: 180px;"></div>
                            </div>


                            <div class="row mt-3 justify-content-center" id="table_container_stat_all">
                                <div class="col-12">
                                    <h4 id="table_stat_jadwal_operasi_total_all_title">Jadwal Operasi Lama & Baru Tahun</h4>
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_stat_jadwal_operasi_total_all"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle" colspan="3">JAN<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">FEB<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">MAR<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">APR<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">MAY<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">JUN<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">JUL<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">AUG<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">SEP<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">OCT<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">NOV<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">DEC<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">TOTAL</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="text-center align-middle">TOTAL</th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center" id="table_container_all_chart">
                                <div class="chart" id="chart_jadwal_operasi_all" style="height: 350px; min-height: 365px;"></div>
                            </div>

                            <div class="row mt-3 justify-content-center" id="table_container_stat_all_per_year">
                                <div class="col-12">
                                    <h4 id="table_stat_jadwal_operasi_total_all_per_year_title">Jadwal Operasi Lama & Baru Per Tahun</h4>
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_stat_jadwal_operasi_total_all_per_year"
                                        width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle" colspan="3">JAN<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">FEB<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">MAR<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">APR<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">MAY<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">JUN<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">JUL<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">AUG<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">SEP<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">OCT<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">NOV<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">DEC<span class="short_year"></th>
                                                <th class="text-center align-middle" colspan="3">TOTAL</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center align-middle"></th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                                <th class="text-center align-middle">Baru</th>
                                                <th class="text-center align-middle">Lama</th>
                                                <th class="text-center align-middle">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3 justify-content-center" id="table_container_stat_all_chart_per_year">
                                <div class="chart" id="chart_jadwal_operasi_all_per_year" style="height: 150px; min-height: 180px;"></div>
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