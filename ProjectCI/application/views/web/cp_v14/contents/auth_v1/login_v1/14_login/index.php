<!--begin::Content wrapper-->
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-column align-items-center">
            <!--begin::Page title-->
            <div class="page-title d-flex flex-column flex-wrap text-center mb-3">
                <br>
                <!--begin::Title-->
                <h1 class="page-heading text-dark fw-bold fs-3 my-0">
                    <?= $title ?>
                </h1>
                <br>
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
        <div id="kt_app_content_container" class="app-container d-flex justify-content-center align-item-center" style="height: 10vh;">
            <div class="w-100" style="max-width: 350px;">
                <form class="form" id="form_login" action="<?= "$url/login"; ?>" url-dept-list="<?= "$url_dept_list"; ?>">
                    <!-- <input type="hidden" id="csrf_token_hash_14" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>"> -->
                    <!-- Email input -->
                    <div class="form-floating mb-3">
                        <input type="username" class="form-control" id="username" name="username" placeholder="Username" required>
                        <label for="username">Username</label>
                    </div>

                    <!-- Password input -->
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>

                    <br>
                    <br>
                    <!-- Submit button -->
                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary w-100">Log In</button>
                </form>
            </div>
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
</div>
<!--end::Content wrapper-->