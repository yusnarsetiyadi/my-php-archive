<div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0"
    id="kt_app_header_menu" data-kt-menu="true">
    <?php
        $menus = [];
        $CI =& get_instance();
        $CI->load->model('cp_v99/temp_v1/setting_v1/M_setting_navbar', 'm_setting_navbar');
        $_menus = $CI->m_setting_navbar->get_menus();
        foreach($_menus as $_menu) {
            if($_menu['level'] == 1 && !isset($menus[$_menu['menu']])) {
                $menus[$_menu['menu']] = [];
            }elseif($_menu['level'] == 2 && !isset($menus[$_menu['parent_name']][$_menu['menu']])) {
                $menus[$_menu['parent_name']][$_menu['menu']] = [];
            }elseif($_menu['level'] == 3) {
                foreach($menus as $parent => $menu) {
                    foreach($menu as $key => $value) {
                        if($key == $_menu['parent_name']) {
                            $menus[$parent][$key][$_menu['menu']] = $_menu['routes'];
                        }
                    }
                }
            }
        }
        foreach($menus as $nama3 => $menu3) { ?>
            <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
                class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                <span class="menu-link <?= $this->navbar['nb3_aktif'] == 'CP V99' ? 'active' : ''; ?>">
                    <span class="menu-title">
                        <?= $nama3; ?>
                    </span>
                    <span class="menu-arrow d-lg-none"></span>
                </span>
                <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-250px">
                    <?php foreach($menu3 as $nama2 => $menu2) { ?>
                    <div data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                        class="menu-item menu-lg-down-accordion">
                        <div class="menu-item">
                            <span class="menu-link <?= $this->navbar['nb2_aktif'] == 'nama2' ? 'active' : ''; ?>">
                                <span class="menu-custom-icon d-flex flex-center flex-shrink-0 rounded w-40px h-40px me-3">
                                    <i class="ki-duotone ki-element-11 text-primary fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>                                
                                </span>
                                <span class="menu-title">
                                    <?= $nama2; ?>
                                </span>
                            </span>
                        </div>
                        <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-250px">
                            <div data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                                    class="menu-item menu-lg-down-accordion">
                                    <div class="menu-item">
                                        <?php foreach($menu2 as $nama => $route) { ?>
                                            <a class="menu-link <?= $this->navbar['nb1_aktif'] == $nama ? 'active' : ''; ?>"
                                                href="<?= base_url($route) ?>">
                                                <span class="menu-title">
                                                    <?= $nama; ?>
                                                </span>
                                            </a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
    <?php } ?>
</div>