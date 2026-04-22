<div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0"
    id="kt_app_header_menu" data-kt-menu="true">
    <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
        class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
        <span class="menu-link <?= $this->navbar['nb3_aktif'] == 'CP V24' ? 'active' : ''; ?>">
            <span class="menu-title">
                CP V24
            </span>
            <span class="menu-arrow d-lg-none"></span>
        </span>
        <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-250px">
            <div data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                class="menu-item menu-lg-down-accordion">
                <div class="menu-item">
                    <span class="menu-link <?= $this->navbar['nb2_aktif'] == 'KEU' ? 'active' : ''; ?>">
                        <span class="menu-custom-icon d-flex flex-center flex-shrink-0 rounded w-40px h-40px me-3">
                            <i class="ki-duotone ki-element-11 text-primary fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>                                
                        </span>
                        <span class="menu-title">
                            KEU
                        </span>
                    </span>
                </div>
                <?php $menu = [
                    [
                            'nb3_aktif' => 'CP V24',
                            'nb2_aktif' => 'KEU',
                            'nb1_aktif' => 'Jurnal',
                            'route' => 'cpv24_jurnal',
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
                                    <?= $v['nb1_aktif']; ?>
                                </span>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                class="menu-item menu-lg-down-accordion">
                <div class="menu-item">
                    <span class="menu-link <?= $this->navbar['nb2_aktif'] == 'Client' ? 'active' : ''; ?>">
                        <span class="menu-custom-icon d-flex flex-center flex-shrink-0 rounded w-40px h-40px me-3">
                            <i class="ki-duotone ki-element-11 text-primary fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>                                
                        </span>
                        <span class="menu-title">
                            Client
                        </span>
                    </span>
                </div>
                <?php $menu = [
                    [
                            'nb3_aktif' => 'CP V24',
                            'nb2_aktif' => 'Client',
                            'nb1_aktif' => 'Contracts',
                            'route' => 'cpv24_contracts',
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
                                    <?= $v['nb1_aktif']; ?>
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