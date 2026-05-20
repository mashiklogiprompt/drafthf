<footer class="footer-dark bg-slate-blue p-0">
    <div class="d-none d-md-flex">
        <div class="overlap-section-one-fourth animation-float">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/demo-startup-bg-01.png" alt="">
        </div>
    </div>
    <div class="container">
        <div class="row justify-content-center pt-4 lg-pt-2 sm-pt-45px">

            <!-- Brand + Social -->
            <div
                class="col-6 col-xl-3 col-lg-12 col-sm-6 last-paragraph-no-margin text-xl-start text-lg-center order-sm-1 lg-mb-50px sm-mb-35px">
                <a href="<?php echo esc_url(home_url('/')); ?>"
                    class="footer-logo mb-20px md-mb-10px d-inline-block" aria-label="logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/holy-family-logo.png"
                        alt="<?php bloginfo('name'); ?>" style="max-height: 70px;">
                </a>
                <p class="w-90 lg-w-40 md-w-100 mx-lg-auto mx-xl-0">
                    <?php echo esc_html(get_theme_mod('holyfamily_footer_desc', 'Holy Family College of Nursing is managed by the Sacred Heart Congregation, Jyothi Province, Kothamangalam. We are committed to excellence in nursing education and compassionate clinical care.')); ?>
                </p>
                <div class="elements-social social-icon-style-02 mt-20px">
                    <ul class="small-icon light">
                        <?php if ($fb = get_theme_mod('holyfamily_facebook')): ?>
                            <li class="my-0"><a class="facebook" href="<?php echo esc_url($fb); ?>" target="_blank"
                                    aria-label="facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <?php endif; ?>
                        <?php if ($ig = get_theme_mod('holyfamily_instagram')): ?>
                            <li class="my-0"><a class="instagram" href="<?php echo esc_url($ig); ?>" target="_blank"
                                    aria-label="instagram"><i class="fa-brands fa-instagram"></i></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Institution Links -->
            <div class="col-6 col-xl-2 col-lg-3 col-sm-4 xs-mb-35px order-sm-3 order-lg-2">
                <span
                    class="alt-font fw-500 d-block text-white mb-10px"><?php esc_html_e('Quick Links', 'holyfamily'); ?></span>
                <ul>
                    <li><a
                            href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'holyfamily'); ?></a>
                    </li>
                    <li><a
                            href="<?php echo esc_url(holyfamily_get_page_url_by_path('about')); ?>"><?php esc_html_e('About Institution', 'holyfamily'); ?></a>
                    </li>
                    <li><a
                            href="<?php echo esc_url(holyfamily_get_page_url_by_path('departments')); ?>"><?php esc_html_e('Departments', 'holyfamily'); ?></a>
                    </li>
                    <li><a
                            href="<?php echo esc_url(holyfamily_get_page_url_by_path('contact')); ?>"><?php esc_html_e('Admission Desk', 'holyfamily'); ?></a>
                    </li>
                </ul>
            </div>

            <!-- Departments -->
            <div class="col-6 col-xl-2 col-lg-3 col-md-5 col-sm-4 xs-mb-35px order-sm-4 order-lg-3">
                <span
                    class="alt-font fw-500 d-block text-white mb-10px"><?php esc_html_e('Programmes', 'holyfamily'); ?></span>
                <ul>
                    <li><a href="#">B.Sc. Nursing</a></li>
                    <li><a href="#">M.Sc. Nursing</a></li>
                    <li><a href="#">Post Basic B.Sc.</a></li>
                    <li><a href="#">Ph.D. Nursing</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-6 col-xl-2 col-lg-3 col-md-3 col-sm-4 xs-mb-35px order-sm-5 order-lg-4">
                <span
                    class="alt-font fw-500 d-block text-white mb-10px"><?php esc_html_e('Contact Us', 'holyfamily'); ?></span>
                <span
                    class="d-block mb-5px text-white"><?php esc_html_e('Admission Helpline:', 'holyfamily'); ?></span>
                <span class="d-block mb-15px">
                    <a class="text-white fw-700"
                        href="tel:<?php echo esc_attr(get_theme_mod('holyfamily_phone', '04862-225857, 9656190338')); ?>">
                        <?php echo esc_html(get_theme_mod('holyfamily_phone', '04862-225857, 9656190338')); ?>
                    </a>
                </span>
                <span class="d-block mb-5px text-white"><?php esc_html_e('Email Enquiry:', 'holyfamily'); ?></span>
                <a href="mailto:<?php echo esc_attr(get_theme_mod('holyfamily_email', 'hfconsg@gmail.com')); ?>"
                    class="text-white text-decoration-line-bottom">
                    <?php echo esc_html(get_theme_mod('holyfamily_email', 'hfconsg@gmail.com')); ?>
                </a>
            </div>

            <!-- Accreditation -->
            <div class="col-xl-3 col-lg-3 col-sm-6 md-mb-50px sm-mb-35px xs-mb-0 order-sm-2 order-lg-5">
                <span
                    class="alt-font fw-500 d-block text-white mb-10px"><?php esc_html_e('Recognitions', 'holyfamily'); ?></span>
                <p class="mb-20px fs-14">
                    <?php esc_html_e('Affiliated to Kerala University of Health Sciences (KUHS) and recognized by INC and KNMC.', 'holyfamily'); ?>
                </p>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-white-transparent-extra-light text-white p-2">INC Approved</span>
                    <span class="badge bg-white-transparent-extra-light text-white p-2">KNMC Certified</span>
                    <span class="badge bg-white-transparent-extra-light text-white p-2">KUHS Affiliated</span>
                </div>
            </div>


        </div><!-- .row -->

        <!-- Bottom Bar -->
        <div class="row justify-content-center align-items-center pt-5 sm-pt-35px">
            <div class="col-12">
                <div class="divider-style-03 divider-style-03-01 border-color-transparent-white-light"></div>
            </div>
            <div
                class="col-lg-5 pt-25px pb-25px md-pt-0 fs-16 order-2 order-lg-1 text-center text-lg-start last-paragraph-no-margin">
                <p>&copy; <?php echo date('Y'); ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="text-white text-decoration-line-bottom">
                        <?php bloginfo('name'); ?>
                    </a>
                    | <span class="fs-12 opacity-6">Affiliated to KUHS & Recognized by INC/KNMC</span>
                </p>
            </div>
            <div class="col-lg-7 pt-25px pb-25px md-pb-5px fs-16 order-1 order-lg-2 text-center text-lg-end">
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container' => false,
                    'menu_class' => 'footer-navbar sm-lh-normal',
                    'link_before' => '',
                    'link_after' => '',
                    'fallback_cb' => function () {
                        echo '<ul class="footer-navbar sm-lh-normal">';
                        echo '<li><a href="#" class="nav-link">Privacy policy</a></li>';
                        echo '<li><a href="#" class="nav-link">Terms and conditions</a></li>';
                        echo '<li><a href="#" class="nav-link">Copyright</a></li>';
                        echo '</ul>';
                    },
                ]);
                ?>
            </div>
        </div>

    </div><!-- .container -->
</footer>

<!-- Scroll to Top -->
<div class="scroll-progress d-none d-xxl-block">
    <a href="#" class="scroll-top" aria-label="scroll">
        <span class="scroll-text">Scroll</span>
        <span class="scroll-line"><span class="scroll-point"></span></span>
    </a>
</div>

<?php wp_footer(); ?>
</body>

</html>