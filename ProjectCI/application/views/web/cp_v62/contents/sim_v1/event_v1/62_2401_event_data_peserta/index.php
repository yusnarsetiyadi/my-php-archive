<div class="d-flex flex-column flex-column-fluid">
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
            <div class="btn-group">
                <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                    <li class="nav-item btn-group">
                        <a class="nav-link active btn btn-primary text-white" data-bs-toggle="tab" href="#kt_tab_pane_1">Data Peserta</a>
                        <a class="nav-link btn btn-primary text-white" data-bs-toggle="tab" href="#kt_tab_pane_2">Master Event</a>
                    </li>
                </ul>
            </div>
            <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Data Peserta</h1>
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <a id="btn_tambah" href="<?= base_url('#') ?>" class="btn btn-sm btn-primary">Tambah</a>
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
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                                            <table class="table table-condensed table-row-bordered nowrap dataTable no-footer" id="table_data_peserta" width="100%">
                                                <thead class="fw-semibold fs-6 text-muted">
                                                    <tr>
                                                        <th class="text-center align-middle" style="width: 10%">Action</th>
                                                        <th class="text-center align-middle" style="width: 5%">No</th>
                                                        <th class="text-center align-middle" style="width: 5%">Nama Event</th>
                                                        <th class="text-center align-middle" style="width: 15%">No KTP</th>
                                                        <th class="text-center align-middle" style="width: 15%">Nama Lengkap</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                        
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                                            <table class="table table-condensed table-row-bordered nowrap dataTable no-footer" id="table_master_event" width="100%">
                                                <thead class="fw-semibold fs-6 text-muted">
                                                    <tr>
                                                        <th class="text-center" style="width: 10%">Action</th>
                                                        <th class="text-center" style="width: 5%">No</th>
                                                        <th class="text-center" style="width: 5%">Nama Event</th>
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
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        function updateTambahButton() {
            var activeTab = $('.nav-link.active').attr('href');
            
            if (activeTab === '#kt_tab_pane_1') {
                $('#btn_tambah').attr('href', '<?= base_url("/62_2401_event_data_peserta/addDataPeserta") ?>');
            } else if (activeTab === '#kt_tab_pane_2') {
                $('#btn_tambah').attr('href', '<?= base_url("62_2401_event_data_peserta/addDataMasterEvent") ?>');
            }
        }
        updateTambahButton();
        
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
            updateTambahButton();
        });
    });
</script>