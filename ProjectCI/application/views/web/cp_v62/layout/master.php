<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= !empty($title) ? $title : 'LokalPro'; ?></title>
    <meta name="description" content="LokalPro" />
    <meta name="keywords" content="LokalPro" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="LokalPro" />
    <meta property="og:site_name" content="Lokalpro" />
    <link rel="shortcut icon" href="<?= $this->_assets; ?>template/metronic/media/logos/favicon.ico" />
    <link href="<?= $this->_assets; ?>template/metronic/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?= $this->_assets; ?>template/metronic/plugins/custom/sweetalert2/css/sweetalert2.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= $this->_assets; ?>template/metronic/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?= $this->_assets; ?>template/metronic/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <script src="<?= $this->_assets; ?>template/metronic/plugins/global/plugins.bundle.js"></script>
    <script src="<?= $this->_assets; ?>template/metronic/plugins/custom/formrepeater/formrepeater.bundle.js"></script>
    <script src="<?= $this->_assets; ?>template/metronic/plugins/custom/ckeditor/ckeditor-classic.bundle.js"></script>
</head>

<style>
    .btn.btn-secondary {
        color: #ffffff !important;
        border-color: #bdbec1 !important;
        background-color: #bdbec1 !important;
    }
</style>

<body id="kt_app_body" data-kt-app-layout="light-header" data-kt-app-header-fixed="true" data-kt-app-toolbar-enabled="true" class="app-default">
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if (localStorage.getItem("data-bs-theme") !== null) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <!-- Begin Header -->
            <?php $this->load->view('web/cp_v62/layout/header/header'); ?>
            <!-- End Header -->

            <!-- Begin Main -->
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <?php $this->load->view($contents); ?>
                    <!-- End Main -->
                    <!-- Begin Footer -->
                    <?php $this->load->view('web/cp_v62/layout/footer/footer'); ?>
                    <!-- End Footer -->
                </div>
            </div>
        </div>
    </div>
    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-duotone ki-arrow-up">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
    </div>

    <script>
        const target = "<?= base_url($this->uri->segments[1]); ?>";
        const page_url = "<?= base_url($this->_class); ?>";
        const base_url = "<?= base_url(); ?>";
        const csrf_token_name = "<?= $this->security->get_csrf_token_name(); ?>"
        let csrf_token_hash = "<?= $this->security->get_csrf_hash(); ?>"
        $(document).ajaxError(function(event, jqXHR, settings, thrownError) {
            hideOverlay();
            if (typeof jqXHR.responseJSON.csrf_token_hash !== undefined) {
                csrf_token_hash = jqXHR.responseJSON.csrf_token_hash;
            }

            let msg = jqXHR.statusText;
            if (jqXHR.responseJSON) {
                msg = jqXHR.responseJSON.message;
            } else if (jqXHR.responseText && !jqXHR.responseText.includes('DOCTYPE')) {
                msg = jqXHR.responseText;
            }
            Swal.fire('Gagal !', `${jqXHR.status} - ${msg}`, 'error')
        });
    </script>

    <script src="<?= $this->_assets; ?>template/metronic/js/scripts.bundle.js"></script>
    <script src="<?= $this->_assets; ?>template/metronic/plugins/custom/datatables/datatables.bundle.js"></script>
    <script src="<?= $this->_assets; ?>template/metronic/plugins/custom/loadingoverlay/js/loading-overlay.js"></script>
    <script src="<?= $this->_assets; ?>template/metronic/plugins/custom/sweetalert2/js/sweetalert2.all.min.js"></script>
    <script src="<?= $this->_assets; ?>template/metronic/js/mvc/custom.js"></script>

    <?php if (isset($js)): ?>
        <?php foreach ($js as $k => $v): ?>
            <script src="<?= $v; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>

</html>