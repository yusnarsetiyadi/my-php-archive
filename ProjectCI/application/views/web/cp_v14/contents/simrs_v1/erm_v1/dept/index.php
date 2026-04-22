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
                    <?= $title; ?> <?= $dept; ?>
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
                                <div class="col-12">
                                    <div class="btn-group d-flex nav nav-pills mb-3" id="pills-tab" role="tablist" aria-label="Basic example">
                                        <button type="button" class="nav-link active btn btn-primary task-btn" id="tab_1-tab" data-bs-toggle="tab" data-bs-target="#tab_1" role="tab" aria-controls="tab_1" aria-selected="true">Tab 1</button>
                                        <button type="button" class="nav-link btn btn-primary task-btn" id="tab_2-tab" data-bs-toggle="tab" data-bs-target="#tab_2" role="tab" aria-controls="tab_2" aria-selected="false">Tab 2</button>
                                        <button type="button" class="nav-link btn btn-primary task-btn" id="tab_3-tab" data-bs-toggle="tab" data-bs-target="#tab_3" role="tab" aria-controls="tab_3" aria-selected="false">Tab 3</button>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="tab-content" id="pills-tabContent">
                                        <p class="tab-pane fade show active" id="tab_1" role="tabpanel" aria-labelledby="tab_1-tab"><br>Welcome to tab 1</p>
                                        <p class="tab-pane fade" id="tab_2" role="tabpanel" aria-labelledby="tab_2-tab"><br>Welcome to tab 2</p>
                                        <p class="tab-pane fade" id="tab_3" role="tabpanel" aria-labelledby="tab_3-tab"><br>Welcome to tab 3</p>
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