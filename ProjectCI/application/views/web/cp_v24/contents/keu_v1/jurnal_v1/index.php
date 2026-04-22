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
                                                <th class="text-center align-middle">Kode Transaksi</th>
                                                <th class="text-center align-middle">Tanggal</th>
                                                <th class="text-center align-middle">Jenis Jurnal</th>
                                                <th class="text-center align-middle">Akun Debit</th>
                                                <th class="text-center align-middle">Debit</th>
                                                <th class="text-center align-middle">Akun Kredit</th>
                                                <th class="text-center align-middle">Kredit</th>
                                                <th class="text-center align-middle">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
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