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
                                    <form id="form-sent-email">
                                        <div class="row">
                                            <div class="col-3">
                                                <label for="company" class="required form-label">Company</label>
                                                <div class="form">
                                                    <select name="company" class="form-select" aria-label="Default select example" id="company" required>
                                                        <option value="" disabled selected>Pilih Company</option>
                                                        <?php foreach ($company as $c) : ?>
                                                            <option value="<?= $c['id'] ?>"><?= $c['companyName'] . " - " . $c['companyEmail'] ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <label for="newsletter" class="required form-label">Newsletter</label>
                                                <div class="form">
                                                    <select name="newsletter" class="form-select" aria-label="Default select example" id="newsletter" required>
                                                        <option value="" disabled selected>Pilih Newsletter</option>
                                                        <?php foreach ($newsletter as $en) : ?>
                                                            <option value="<?= $en['id'] ?>"><?= $en['email_subject'] ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <label for="limit" class="required form-label">Limit Sent</label>
                                                <div class="form">
                                                    <input name="limit" class="form-control" id="limit" min="1" placeholder="Limit..." required>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <button type="submit" class="btn btn-primary mt-8">Kirim</button>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="mt-5">
                                        <p class="mb-0">Untuk Cron Job bisa menggunakan:</p>
                                        <p><b><?= $url ?>/(IdCompany)/(IdEmailNewsletter)/(LimitSent)</b></p>
                                    </div>
                                </div>
                                <div class="col-12 mt-7">
                                    <h4>Data Email Terkirim</h4>
                                    <div class="row justify-content-end">
                                        <div class="col-4">
                                            <select name="company" class="form-select" aria-label="Default select example" id="company_filter" required>
                                                <option value="" disabled selected>Pilih Company</option>
                                                <?php foreach ($company as $c) : ?>
                                                    <option value="<?= $c['id'] ?>"><?= $c['companyName'] . " - " . $c['companyEmail'] ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                        <div class="col-1">
                                            <button type="button" class="btn btn-sm btn-danger mt-1" id="reset_filter">Reset</button>
                                        </div>
                                    </div>
                                    <table class="table table-condensed table-row-bordered nowrap" id="table_log_newsletter" width="100%">
                                        <thead class="fw-semibold fs-6 text-muted">
                                            <tr>
                                                <th class="text-center align-middle">No.</th>
                                                <th class="text-center align-middle">Nama Company</th>
                                                <th class="text-center align-middle">Email Pengirim</th>
                                                <th class="text-center align-middle">Email</th>
                                                <th class="text-center align-middle">Newsletter</th>
                                                <th class="text-center align-middle">Tipe</th>
                                                <th class="text-center align-middle">Tanggal</th>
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