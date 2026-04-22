<div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0"
    id="kt_app_header_menu" data-kt-menu="true">
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
        class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
        <span class="menu-link <?= $this->navbar['nb3_aktif'] == 'CP V64' ? 'active' : ''; ?>">
            <span class="menu-title">
                CP V64
            </span>
            <span class="menu-arrow d-lg-none"></span>
        </span>
        <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-250px">

            <div data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                class="menu-item menu-lg-down-accordion">
                <div class="menu-item">
                    <span class="menu-link <?= $this->navbar['nb2_aktif'] == 'ARSIP RS' ? 'active' : ''; ?>">
                        <span class="menu-custom-icon d-flex flex-center flex-shrink-0 rounded w-40px h-40px me-3">
                            <i class="ki-duotone ki-element-11 text-primary fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                        </span>
                        <span class="menu-title">
                            ARSIP RS
                        </span>
                    </span>
                </div>
                <?php $menu = [
                    [
                        'nb3_aktif' => 'CP V64',
                        'nb2_aktif' => 'ARSIP RS',
                        'nb1_aktif' => 'STATS - JADWAL OPERASI',
                        'route' => '64_9804_stats_jadwal_operasi',
                    ]
                ]; ?>
                <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-250px">
                    <?php foreach ($menu as $k => $v) : ?>
                        <div data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                            class="menu-item menu-lg-down-accordion">
                            <div class="menu-item">
                                <a class="menu-link <?= $this->navbar['nb1_aktif'] == $v['nb1_aktif'] ? 'active' : ''; ?>"
                                    href="<?= base_url($v['route']) ?>">
                                    <span class="menu-title">
                                        <?php echo $v['nb1_aktif']; ?>
                                    </span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

    </div>

</div>