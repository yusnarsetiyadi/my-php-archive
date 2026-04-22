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
                                <?php foreach ($dept_links as $key => $link): ?>
                                    <?php
                                        $icons = [
                                            'fas fa-envelope-open-text',
                                            'fas fa-x-ray',
                                            'fas fa-mail-bulk',
                                            'fas fa-coins',
                                            'fas fa-chart-pie',
                                            'fas fa-percentage',
                                            'fas fa-print'
                                        ];
                                        $random_icon = $icons[array_rand($icons)];
                                    ?>
                                    <div class="col-md-2 m-3">
                                        <a href="<?= $link ?>">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="<?= $random_icon ?>" style="font-size: 40px;color: blue;"></i>
                                                    <p><?= $dept[$key] ?></p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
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