<div class="d-flex flex-column flex-column-fluid">
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Stats Pasien Meninggal</h1>
            </div>
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <button id="export_pdf" class="btn btn-sm btn-success">PDF</button>
                <button id="export_excel" class="btn btn-sm btn-success">Excel</button>
                <a href="<?= base_url('/62_9860_stats_pasien_meninggal/add/') ?>" class="btn btn-sm btn-primary">Tambah</a>
            </div>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-xxl">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mt-3 justify-content-center" id="table_container">
                                <div class="col-12">
                                    <table class="table table-condensed table-row-bordered nowrap dataTable no-footer" id="table_arsiprs" width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle" style="width: 5%">No</th>
                                                <th class="text-center align-middle" style="width: 5%">Action</th>
                                                <th class="text-center align-middle" style="width: 15%">Tanggal Meninggal</th>
                                                <th class="text-center align-middle" style="width: 15%">No. RM</th>
                                                <th class="text-center align-middle" style="width: 15%">Nama Pasien</th>
                                                <th class="text-center align-middle" style="width: 15%">Klasifikasi Pasien</th>
                                                <th class="text-center align-middle" style="width: 15%">Umur Pasien</th>
                                                <th class="text-center align-middle" style="width: 15%">Gender Pasien</th>
                                                <th class="text-center align-middle" style="width: 15%">Meninggal dalam 48 Jam</th>
                                                <th class="text-center align-middle" style="width: 20%">Unit</th>
                                                <th class="text-center align-middle" style="width: 20%">Diagnosa</th>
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
    </div>
</div>