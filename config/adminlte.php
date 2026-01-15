<?php

return [

    'title' => 'SSE',
    'title_prefix' => '',
    'title_postfix' => '',

    'use_ico_only' => false,
    'use_full_favicon' => false,

    'logo' => 'SSE',
    'logo_img' => 'images/logos.png',
    'logo_img_class' => 'brand-image elevation-3 bg-white p-1',
    'logo_img_xclass' => 'bg-white',
    'logo_img_alt' => 'POS SSE',

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => true,
    'usermenu_profile_url' => 'profile',

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => false,
    'layout_dark_mode' => false,

    'auth_classes' => [
        'card' => 'card-outline card-primary',
        'body' => '',
        'icon' => '',
        'btn' => 'btn-flat btn-primary',
    ],

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    'control_sidebar_slide' => true,
    'control_sidebar_scrollbar_theme' => 'os-theme-light',
    'control_sidebar_scrollbar_auto_hide' => 'l',

    'dashboard_url' => 'dashboard',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => null,
    'password_reset_url' => null,
    'password_email_url' => null,
    'profile_url' => 'profile',

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files' => [
                ['type' => 'js', 'asset' => false, 'location' => '//cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js'],
                ['type' => 'css', 'asset' => false, 'location' => '//cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css'],
            ],
        ],
    ],

    'menu' => [
        // Dashboard
        [
            'text' => 'Dashboard',
            'url' => 'dashboard',
            'icon' => 'fas fa-tachometer-alt',
        ],

        // Master Data (dropdown)
        [
            'text' => 'Master Data',
            'icon' => 'fas fa-database',
            'submenu' => [
                [
                    'text' => 'Supplier',
                    'url' => 'supplier',
                    'icon' => 'fas fa-truck',
                ],
                [
                    'text' => 'Pelanggan',
                    'url' => 'pelanggan',
                    'icon' => 'fas fa-users',
                ],
                [
                    'text' => 'Barang',
                    'url' => 'barang',
                    'icon' => 'fas fa-box',
                ],
                [
                    'text' => 'Kategori',
                    'url' => 'kategori',
                    'icon' => 'fas fa-tags',
                ],
                [
                    'text' => 'Unit',
                    'url' => 'unit',
                    'icon' => 'fas fa-ruler',
                ],
            ],
        ],

        // Transaksi (dropdown)
        [
            'text' => 'Transaksi',
            'icon' => 'fas fa-exchange-alt',
            'submenu' => [
                [
                    'text' => 'Pembelian',
                    'url' => 'pembelian',
                    'icon' => 'fas fa-shopping-cart',
                ],
                [
                    'text' => 'Penjualan',
                    'url' => 'penjualan',
                    'icon' => 'fas fa-cash-register',
                ],
                [
                    'text' => 'Retur Penjualan',
                    'url' => 'retur-penjualan',
                    'icon' => 'fas fa-undo',
                ],
                [
                    'text' => 'Retur Pembelian',
                    'url' => 'retur-pembelian',
                    'icon' => 'fas fa-undo',
                ],
            ],
        ],

        [
            'text' => 'Manajemen Pengguna',
            'url' => 'users',
            'icon' => 'fas fa-user-cog',
            'can' => 'manage-users',
        ],

        // Laporan (dropdown)
        [
            'text' => 'Laporan',
            'icon' => 'fas fa-file-alt',
            'submenu' => [
                [
                    'text' => 'Laporan Penjualan',
                    'url' => 'laporan/penjualan',
                    'icon' => 'fas fa-file-invoice-dollar',
                ],
                [
                    'text' => 'Laporan Pembelian',
                    'url' => 'laporan/pembelian',
                    'icon' => 'fas fa-file-invoice',
                ],
                [
                    'text' => 'Laporan Laba Rugi',
                    'url' => 'laporan/laba-rugi',
                    'icon' => 'fas fa-balance-scale',
                ],
                // [
                //     'text' => 'Laporan Nilai Stok',
                //     'url'  => 'laporan/nilai-stok',
                //     'icon' => 'fas fa-warehouse',
                // ],
            ],
        ],
    ],

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    'livewire' => false,
];
