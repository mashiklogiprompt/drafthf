<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> data-mobile-nav-style="classic">

<style>
/* ===========================
   SITE HEADER
   NOTE: position:sticky and hide-on-scroll removed intentionally.
   The theme manages stickiness via class="sticky sticky-active".
   Our duplicate scroll JS was fighting the theme's, causing choppiness
   and the white-space gap on mobile.
=========================== */
#site-header {
    width: 100%;
    background: #fff;
    box-shadow: 0 2px 12px rgba(37,40,64,0.07);
}

/* --- Top Bar --- */
#header-topbar {
    border-bottom: 1px solid #e9ecef;
    padding: 14px 0;
}
#header-topbar .inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 0 50px;
}

/* Logo */
.hf-logo-wrap {
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
    flex-shrink: 0;
}
.hf-logo-wrap img { max-height: 75px; width: auto; }
.hf-logo-text {
    border-left: 2px solid #e0e0e0;
    padding-left: 14px;
    line-height: 1;
}
.hf-logo-text .name-main {
    display: block;
    font-family: var(--alt-font);
    font-size: 19px;
    font-weight: 800;
    color: #252840;
    letter-spacing: 0.5px;
}
.hf-logo-text .name-sub {
    display: block;
    font-family: var(--alt-font);
    font-size: 15px;
    font-weight: 700;
    color: #252840;
    margin-top: 3px;
}
.hf-logo-text .name-motto {
    display: block;
    font-family: var(--alt-font);
    font-size: 10px;
    font-weight: 600;
    color: #db3571;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-top: 5px;
}

/* Right: contact + buttons */
.hf-right { display: flex; align-items: center; gap: 24px; flex-shrink: 0; }
.hf-contact-group { display: flex; align-items: center; gap: 24px; }
.hf-contact-item { display: flex; align-items: center; gap: 10px; }
.hf-contact-item i { font-size: 26px; color: #0BAEF8; flex-shrink: 0; }
.hf-contact-item .ci-label {
    display: block; font-size: 11px; font-weight: 500;
    color: #868d98; line-height: 1; margin-bottom: 4px;
}
.hf-contact-item .ci-value {
    display: block; font-size: 14px; font-weight: 700;
    color: #252840; line-height: 1; text-decoration: none;
}
.hf-contact-item .ci-value:hover { color: #0BAEF8; }
.hf-divider { width: 1px; height: 40px; background: #e0e0e0; flex-shrink: 0; }

/* Buttons */
.hf-btn-group { display: flex; align-items: center; gap: 10px; }
.hf-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 20px; border-radius: 50px;
    font-family: var(--alt-font); font-size: 13px; font-weight: 700;
    cursor: pointer; text-decoration: none;
    transition: all 0.25s ease; white-space: nowrap; line-height: 1;
}
.hf-btn-outline { border: 2px solid #0BAEF8; color: #0BAEF8; background: transparent; }
.hf-btn-outline:hover { background: #0BAEF8; color: #fff; }
.hf-btn-filled {
    border: 2px solid transparent;
    background: linear-gradient(135deg, #0BAEF8, #0BAEF8);
    color: #fff;
}
.hf-btn-filled:hover {
    background: linear-gradient(24deg, #287CBB, #51BFE1);
    color: #fff; transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(11,174,248,0.35);
}

/* --- Navbar --- */
#header-navbar { background: #fff; position: relative; z-index: 1000; overflow: visible !important; }
#header-navbar .inner {
    padding: 0 50px;
    display: flex; align-items: center; justify-content: space-between;
    min-height: 60px; overflow: visible !important;
}

/* Hamburger */
.hf-toggler {
    display: none; flex-direction: column; justify-content: center; align-items: center;
    gap: 5px; cursor: pointer; padding: 10px;
    background: #f8f9fa; border: none; outline: none; border-radius: 6px;
    width: 40px; height: 40px; transition: all 0.3s ease;
}
.hf-toggler span {
    display: block; width: 22px; height: 2px;
    background: #252840; border-radius: 2px;
    transition: all 0.3s cubic-bezier(0.68, -0.6, 0.32, 1.6);
    position: relative;
}
.hf-toggler.is-active { background: #0BAEF8; }
.hf-toggler.is-active span { background: #fff; }
.hf-toggler.is-active span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.hf-toggler.is-active span:nth-child(2) { opacity: 0; transform: translateX(-10px); }
.hf-toggler.is-active span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

#hf-nav-menu {
    list-style: none; margin: 0; padding: 0;
    display: flex; align-items: center; justify-content: flex-end;
    gap: 2px;
    flex-wrap: wrap; 
}
#hf-nav-menu > li { position: relative; list-style: none; }
#hf-nav-menu > li > a {
    display: flex; align-items: center; gap: 3px;
    padding: 10px 6px; 
    font-family: var(--alt-font); font-size: 11.5px; font-weight: 700; 
    color: #252840; text-decoration: none; white-space: nowrap;
    transition: all 0.2s ease; border-bottom: 2px solid transparent;
}
#hf-nav-menu > li > a:hover,
#hf-nav-menu > li.current-menu-item > a,
#hf-nav-menu > li.current-menu-ancestor > a,
#hf-nav-menu > li.current_page_item > a,
#hf-nav-menu > li.current_page_ancestor > a {
    color: #0BAEF8; border-bottom-color: #0BAEF8;
}
#hf-nav-menu .dropdown-toggle-icon { display: inline-block; margin-left: 4px; opacity: 0.6; font-size: 10px; }
@media (min-width: 992px) {
    #hf-nav-menu li.menu-item-has-children > a::after {
        content: "\f107";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        margin-left: 5px;
        font-size: 11px;
        opacity: 0.5;
        transition: transform 0.2s;
    }
    #hf-nav-menu li.menu-item-has-children:hover > a::after { transform: translateY(2px); opacity: 1; color: #0BAEF8; }
}

/* Desktop dropdown */
#hf-nav-menu .dropdown-menu {
    display: none;
    position: absolute; top: 100%; left: 0; min-width: 230px;
    background: #fff; border-radius: 6px;
    box-shadow: 0 10px 40px rgba(37,40,64,0.15); padding: 12px 0;
    border-top: 3px solid #0BAEF8;
    z-index: 1000; list-style: none; margin: 0;
    opacity: 0; transform: translateY(10px);
    transition: opacity 0.2s ease, transform 0.2s ease;
}
/* Hover bridge to prevent losing hover in gaps */
#hf-nav-menu .dropdown-menu::before {
    content: ''; position: absolute; top: -15px; left: 0; width: 100%; height: 15px; background: transparent;
}
@media (min-width: 992px) {
    #hf-nav-menu li:hover > .dropdown-menu,
    #hf-nav-menu li.menu-item-has-children:hover > .dropdown-menu,
    #hf-nav-menu li.nav-item.hf-dropdown:hover > .dropdown-menu,
    #hf-nav-menu li.menu-item-has-children:focus-within > .dropdown-menu {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        transform: translateY(0) !important;
    }
}
#hf-nav-menu .dropdown-menu li a {
    display: block; padding: 10px 24px;
    font-family: var(--alt-font); font-size: 14px; font-weight: 600;
    color: #252840; text-decoration: none; transition: all 0.2s ease;
    white-space: nowrap;
}
/* Light blue dropdown hover */
#hf-nav-menu .dropdown-menu li a:hover {
    color: #0BAEF8; background: #f0f9ff; padding-left: 28px;
}
#hf-nav-menu > li.menu-contact-us > a { color: #db3571; }

/* Announcement bar */
#announcement-bar {
    background: linear-gradient(135deg, #6d389a 0%, #db3571 100%);
    color: #fff; padding: 9px 50px;
    display: flex; align-items: center; justify-content: space-between;
    font-family: var(--alt-font); font-size: 13px; font-weight: 600; gap: 10px;
}
#announcement-bar .ann-label { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
#announcement-bar .ann-scroll { overflow: hidden; flex: 1; text-align: right; }
#announcement-bar .ann-scroll a {
    color: #fff; text-decoration: none;
    font-weight: 500; opacity: 0.92; transition: opacity 0.2s;
}
#announcement-bar .ann-scroll a:hover { opacity: 1; text-decoration: underline; }

/* ===========================
   HERO SLIDER FIXES
   Prevents slider from bleeding up into the header / damaging
   the contact buttons area, kills parallax on mobile, reduces font 2px.
=========================== */

/* -- Isolate header from slider z-index wars -- */
#site-header {
    isolation: auto;
    z-index: 1100;
    position: relative;
    overflow: visible !important;
}

/* -- Slider container: never pull up into header space -- */
.rev_slider_wrapper,
.rev-slider-wrapper,
.tp-banner-container,
.tp-fullwidth-forcer,
.home-slider,
.hero-slider,
.main-slider,
.slider-wrapper,
[class*="rev_slider"] {
    margin-top: 0 !important;
    padding-top: 0 !important;
    top: auto !important;
    z-index: 1 !important;       /* always behind sticky header */
}

/* -- Slider font size: Targeted reductions -- */
@media (max-width: 767px) {
    /* Reduce slider height */
    .swiper.sm-h-500px, .hero-slider.sm-h-500px { 
        height: 440px !important; 
        min-height: 440px !important; 
    }
    
    /* Fix crashy text: Reduce font sizes & spacing */
    .swiper h1 { 
        font-size: 22px !important; 
        line-height: 1.2 !important;
        margin-bottom: 12px !important;
    }
    .swiper .fs-20 { 
        font-size: 14px !important; 
        line-height: 1.5 !important;
        margin-bottom: 15px !important;
    }
    .swiper span.ls-2px { 
        font-size: 10px !important; 
        margin-bottom: 8px !important;
    }
    
    /* Fix crashy buttons: Stack them to prevent overlap */
    .swiper .d-flex.gap-3.flex-wrap {
        flex-direction: column !important;
        gap: 10px !important;
        align-items: center !important;
        position: relative !important;
        z-index: 20 !important;
        margin-bottom: 40px !important; /* Extra space for pagination */
    }
    .swiper .btn-large {
        padding: 10px 20px !important;
        font-size: 13px !important;
        width: 240px !important; 
        max-width: 90% !important;
    }
    /* Swiper Pagination/Navigation visibility */
    .swiper-pagination {
        z-index: 30 !important;
        bottom: 15px !important;
    }
    .swiper-button-prev, .swiper-button-next {
        z-index: 30 !important;
        display: none !important; /* Hide arrows on small mobile to save space */
    }
}

/* -- Kill parallax / background-fixed on ALL mobile (≤991px) --
   background-attachment:fixed is broken/janky on iOS Safari.
   CSS overrides for static layers; JS (below) kills RS JS-driven ones. */
@media (max-width: 991px) {
    /* Slider wrapper — push below header, never overlap */
    .rev_slider_wrapper,
    .rev-slider-wrapper,
    .tp-banner-container,
    .tp-fullwidth-forcer,
    .home-slider,
    .hero-slider,
    .main-slider,
    .slider-wrapper,
    [class*="rev_slider"] {
        position: relative !important;
        margin-top: 0 !important;
    }

    /* Strip parallax transforms off every layer RS uses */
    .tp-parallax-wrap,
    .tp-bgimg,
    .slotholder,
    .slotholder img,
    .tp-revslider-mainul li .slotholder,
    .tp-revslider-mainul li .slotholder .tp-bgimg,
    [data-parallaxlevel] {
        transform: none !important;
        -webkit-transform: none !important;
        will-change: auto !important;
        top: 0 !important;
        left: 0 !important;
    }

    /* Force background-attachment:scroll everywhere */
    .rev_slider li,
    .rev_slider .slotholder,
    section[style*="background-attachment"],
    [style*="background-attachment: fixed"],
    .parallax-bg,
    .has-parallax,
    [data-parallax],
    .kenburns,
    [class*="ken-burns"] {
        background-attachment: scroll !important;
        background-position: center center !important;
    }

    /* Kill ken-burns zoom animation */
    .kenburns,
    [class*="ken-burns"],
    .hero-image-animate,
    .swiper-slide .slide-bg,
    .splide__slide .slide-bg {
        animation: none !important;
        transform: none !important;
        transition: none !important;
    }
}

/* ===========================
   RESPONSIVE
=========================== */
@media (max-width: 1199px) {
    #header-topbar .inner,
    #header-navbar .inner { padding: 0 30px; }
    #announcement-bar { padding: 9px 30px; }
    #hf-nav-menu > li > a { padding: 16px 10px; font-size: 13px; }
    .hf-contact-item .ci-value { font-size: 13px; }
}

@media (max-width: 991px) {
    #header-topbar .inner { padding: 0 20px; flex-wrap: wrap; }
    #header-navbar .inner {
        padding: 0 20px;
        flex-wrap: wrap;
        align-items: flex-start;
        padding-top: 0;
        padding-bottom: 0;
    }
    #announcement-bar { padding: 9px 20px; }
    .hf-contact-group { gap: 16px; }

    .hf-toggler { 
        display: flex; 
        margin-left: auto; 
        z-index: 10001;
        position: relative;
    }
    .hf-toggler.is-active {
        position: fixed;
        top: 20px;
        right: 20px;
    }

    /*
     * PREMIUM FULL-SCREEN MOBILE MENU
     * Fixes "crashy" layout and overlap issues.
     */
    body #hf-nav-menu {
        position: fixed;
        top: 0;
        left: 0;
        width: 100% !important;
        height: 100vh !important;
        background: #fff;
        display: none !important; 
        flex-direction: column !important;
        flex-wrap: nowrap !important;
        align-items: stretch !important;
        justify-content: flex-start !important;
        padding: 80px 0 60px !important;
        z-index: 10000 !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
        margin: 0;
    }
    body #hf-nav-menu.is-open { 
        display: flex !important;
        opacity: 1 !important; 
        visibility: visible !important; 
    }

    body #hf-nav-menu > li {
        width: 100% !important;
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        align-items: stretch !important;
        border-bottom: 1px solid #f2f2f2 !important;
        background: #fff;
        clear: both !important;
        position: relative !important;
    }
    body #hf-nav-menu > li:last-child { border-bottom: none !important; }

    body #hf-nav-menu > li > a {
        flex: 1 !important;
        display: flex !important;
        align-items: center;
        padding: 14px 20px !important; /* Reduced padding */
        font-size: 15px; font-weight: 700; color: #252840; /* Slightly smaller font */
        letter-spacing: 0;
        border-bottom: none !important;
    }
    body #hf-nav-menu > li > a:hover { color: #0BAEF8; background: #f9fbff; }

    .hf-sub-toggle {
        width: 64px !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        background: #f9f9f9 !important; border: none !important;
        border-left: 1px solid #eee !important;
        cursor: pointer; color: #252840; font-size: 18px;
        flex-shrink: 0 !important;
        position: relative !important;
        z-index: 10 !important;
    }
    #hf-nav-menu li.submenu-open > .hf-sub-toggle i {
        transform: rotate(180deg);
        color: #0BAEF8;
    }

    /* Mobile submenu logic */
    #hf-nav-menu .dropdown-menu {
        position: static !important;
        visibility: visible !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        transform: none !important;
        box-shadow: none !important;
        border-top: none !important;
        border-left: 4px solid #0BAEF8 !important;
        border-radius: 0 !important;
        display: none !important; 
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        flex-basis: 100% !important;
        background: #fafafa !important;
    }
    #hf-nav-menu li.submenu-open > .dropdown-menu { 
        display: block !important; 
    }
    #hf-nav-menu li.submenu-open > a { color: #0BAEF8 !important; }
    #hf-nav-menu .dropdown-menu .dropdown-menu li a { padding-left: 60px; }
    #hf-nav-menu .dropdown-menu .dropdown-menu .dropdown-menu li a { padding-left: 80px; }
    #hf-nav-menu .dropdown-menu li a { 
        padding: 14px 40px; 
        border-bottom: 1px solid #eee; 
        font-size: 14px;
        white-space: normal; 
    }
    #hf-nav-menu .dropdown-menu li a:hover { color: #0BAEF8; background: #f0f9ff; }
}

@media (max-width: 767px) {
    #header-topbar .inner { gap: 14px; }
    .hf-contact-group { display: none; }
    .hf-logo-text .name-main { font-size: 16px; }
    .hf-logo-text .name-sub { font-size: 13px; }
    .hf-divider { display: none; }
    .hf-btn { padding: 8px 14px; font-size: 12px; }
    #announcement-bar { font-size: 12px; }
}
@media (min-width: 992px) {
    .hf-sub-toggle { display: none !important; }
}
</style>

<header id="site-header">

    <div id="header-topbar">
        <div class="inner">

            <a class="hf-logo-wrap" href="<?php echo esc_url(home_url('/')); ?>">
                <?php if (has_custom_logo()) :
                    $custom_logo_id = get_theme_mod('custom_logo');
                    echo wp_get_attachment_image($custom_logo_id, 'full', false, ['class' => 'custom-logo', 'style' => 'max-height:75px;']);
                else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/holy-family-logo.png"
                         alt="<?php bloginfo('name'); ?>" style="max-height:75px;">
                <?php endif; ?>
                <div class="hf-logo-text">
                    <span class="name-main">HOLY FAMILY</span>
                    <span class="name-sub">COLLEGE OF NURSING</span>
                </div>
            </a>

            <div class="hf-right">
                <div class="hf-contact-group">
                    <div class="hf-contact-item">
                        <i class="feather icon-feather-mail"></i>
                        <div>
                            <span class="ci-label">Email</span>
                            <a href="mailto:hfconsg@gmail.com" class="ci-value">hfconsg@gmail.com</a>
                        </div>
                    </div>
                    <div class="hf-contact-item">
                        <i class="feather icon-feather-phone-call"></i>
                        <div>
                            <span class="ci-label">For Admission</span>
                            <span class="ci-value">04862-225857, 9656190338</span>
                        </div>
                    </div>
                </div>
                <div class="hf-divider"></div>
                <div class="hf-btn-group">
                    <a href="#" class="hf-btn hf-btn-outline">
                        <i class="feather icon-feather-user"></i> Login
                    </a>
                    <a href="#" class="hf-btn hf-btn-filled">
                        <i class="feather icon-feather-book-open"></i> Admission
                    </a>
                </div>
            </div>

        </div>
    </div>

    <div id="header-navbar">
        <div class="inner">

            <button class="hf-toggler" id="hf-toggler" aria-label="Toggle menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_id'        => 'hf-nav-menu',
                'menu_class'     => '',
                'items_wrap'     => '<ul id="hf-nav-menu" role="menubar">%3$s</ul>',
                'walker'         => new holyfamily_Nav_Walker(),
                'fallback_cb'    => 'holyfamily_fallback_menu',
            ]);
            ?>

        </div>
    </div>

</header>

<script>
(function () {
    var toggler = document.getElementById('hf-toggler');
    var menu    = document.getElementById('hf-nav-menu');

    if (toggler && menu) {
        toggler.addEventListener('click', function () {
            var open = menu.classList.toggle('is-open');
            toggler.classList.toggle('is-active', open);
            toggler.setAttribute('aria-expanded', String(open));
            document.body.style.overflow = open ? 'hidden' : '';
        });

        // Logical Toggle: Accordion behavior + reliable open/close
        menu.querySelectorAll('.menu-item-has-children').forEach(function (li) {
            var link = li.querySelector(':scope > a');
            var btn  = li.querySelector(':scope > .hf-sub-toggle');

            var toggle = function (e) {
                if (window.innerWidth < 992) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    var isCurrentlyOpen = li.classList.contains('submenu-open');

                    // Accordion: Close other open siblings at the same level
                    var siblings = li.parentElement.querySelectorAll(':scope > li.submenu-open');
                    siblings.forEach(function (sib) {
                        if (sib !== li) sib.classList.remove('submenu-open');
                    });

                    // Toggle current item
                    if (isCurrentlyOpen) {
                        li.classList.remove('submenu-open');
                    } else {
                        li.classList.add('submenu-open');
                    }
                }
            };

            if (link) link.addEventListener('click', toggle);
            if (btn)  btn.addEventListener('click', toggle);
        });
    }

    /*
     * NO scroll listener for sticky here.
     * The theme manages sticky via its own JS (class="sticky sticky-active").
     * Adding a second listener caused choppiness + white-space gap.
     */

    /* ── Kill Revolution Slider parallax on mobile (≤991px) ──────────────
     * CSS strips static transforms; RS re-applies them via JS on every
     * scroll tick. We use a MutationObserver to instantly undo those
     * JS-injected style attributes whenever RS writes them back.
     * ------------------------------------------------------------------ */
    if (window.matchMedia('(max-width: 991px)').matches) {

        var PARALLAX_SEL = [
            '.tp-parallax-wrap',
            '.tp-bgimg',
            '.slotholder',
            '[data-parallaxlevel]'
        ].join(',');

        function killParallax() {
            document.querySelectorAll(PARALLAX_SEL).forEach(function (el) {
                el.style.transform            = 'none';
                el.style.webkitTransform      = 'none';
                el.style.willChange           = 'auto';
                el.style.backgroundAttachment = 'scroll';
                el.style.top                  = '';
                el.style.left                 = '';
            });
        }

        /* Run immediately (in case RS already initialised) */
        killParallax();

        /* Patch RS plugin before it fires if jQuery is available */
        if (window.jQuery && jQuery.fn && jQuery.fn.revolution) {
            (function ($) {
                var _orig = $.fn.revolution;
                $.fn.revolution = function (opts) {
                    if (opts && typeof opts === 'object') {
                        opts.parallax                          = opts.parallax || {};
                        opts.parallax.type                    = 'off';
                        opts.parallax.disable_onmobile        = true;
                        opts.scrolleffect                     = opts.scrolleffect || {};
                        opts.scrolleffect.disable_on_mobile   = true;
                    }
                    return _orig.apply(this, arguments);
                };
                /* Preserve all static members RS hangs off the plugin */
                Object.keys(_orig).forEach(function (k) { $.fn.revolution[k] = _orig[k]; });
            })(jQuery);
        }

        /* MutationObserver: strip transforms the instant RS writes them */
        var sliderRoot = document.querySelector(
            '.rev_slider_wrapper, .tp-banner-container, .home-slider, .hero-slider, .main-slider'
        );
        if (sliderRoot && window.MutationObserver) {
            new MutationObserver(function (mutations) {
                var needsKill = mutations.some(function (m) {
                    return m.type === 'attributes' && m.attributeName === 'style';
                });
                if (needsKill) { killParallax(); }
            }).observe(sliderRoot, {
                subtree: true, attributes: true, attributeFilter: ['style']
            });
        }

        /* Belt-and-braces: also strip on scroll (RS parallax is scroll-driven) */
        window.addEventListener('scroll', killParallax, { passive: true });
    }

})();
</script>