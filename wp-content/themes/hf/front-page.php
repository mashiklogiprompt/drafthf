<?php
/**
 * Template Name: Front Page
 * The homepage template - Migrated for Holy Family College of Nursing
 */
get_header();
?>

<!-- ── Hero Section ──────────────────────────────────────────────────────────── -->
<section class="p-0 bg-dark-gray">
    <div class="swiper lg-no-parallax full-screen md-h-600px sm-h-500px swiper-light-pagination ipad-top-space-margin"
        data-slider-options='{"slidesPerView":1,"loop":true,"speed":1000,"autoplay":{"delay":5000,"disableOnInteraction":false},"pagination":{"el":".swiper-pagination-bullets","clickable":true},"effect":"fade"}'>
        <div class="swiper-wrapper">

            <?php
            $slides = [
                [
                    'bg' => get_template_directory_uri() . '/assets/img/hf_website_img_2_banner.jpg',
                    'subtitle' => 'Excellence in Nursing Education',
                    'title' => 'Nurturing Compassionate Healers',
                    'desc' => 'Holy Family College of Nursing is dedicated to shaping the next generation of healthcare leaders through rigorous academic training and clinical excellence.'
                ],
                [
                    'bg' => get_template_directory_uri() . '/assets/img/hf_website_img_banner1.jpg',
                    'subtitle' => 'State-of-the-Art Clinical Facilities',
                    'title' => 'Hands-on Learning at Parent Hospital',
                    'desc' => 'Our students benefit from immediate clinical exposure at Holy Family Hospital, a 300-bed facility providing diverse medical training.'
                ]
            ];

            foreach ($slides as $slide): ?>
                <div class="swiper-slide overflow-hidden">
                    <div class="cover-background position-absolute top-0 start-0 w-100 h-100"
                        style="background-image:url('<?php echo esc_url($slide['bg']); ?>');">
                        <div class="opacity-medium bg-gradient-black-green"></div>
                        <div class="container h-100">
                            <div class="row align-items-center justify-content-center h-100">
                                <div class="col-xl-9 col-lg-10 position-relative text-white text-center">
                                    <span
                                        class="alt-font text-uppercase fw-600 ls-2px mb-20px d-inline-block opacity-8"><?php echo esc_html($slide['subtitle']); ?></span>
                                    <h1
                                        class="alt-font fw-700 text-white ls-minus-2px mb-35px sm-mb-25px text-shadow-double-large">
                                        <?php echo esc_html($slide['title']); ?>
                                    </h1>
                                    <p class="fs-20 fw-300 w-70 lg-w-80 m-auto mb-45px sm-mb-30px opacity-8">
                                        <?php echo esc_html($slide['desc']); ?>
                                    </p>
                                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                                        <a href="<?php echo esc_url(holyfamily_get_page_url_by_path('departments')); ?>"
                                            class="btn btn-large btn-gradient-emerald-blue-emerald-green btn-round-edge btn-box-shadow">
                                            <span>
                                                <span
                                                    class="btn-text"><?php esc_html_e('Academic Programs', 'holyfamily'); ?></span>
                                                <span class="btn-icon"><i
                                                        class="feather icon-feather-arrow-right"></i></span>
                                            </span>
                                        </a>
                                        <a href="<?php echo esc_url(holyfamily_get_page_url_by_path('contact')); ?>"
                                            class="btn btn-large btn-transparent-white-light border-1 btn-round-edge">
                                            <span>
                                                <span
                                                    class="btn-text"><?php esc_html_e('Apply Online', 'holyfamily'); ?></span>
                                                <span class="btn-icon"><i class="feather icon-feather-edit"></i></span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
        <div class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets"></div>
    </div>
</section>








<!-- ── Welcome Section ──────────────────────────────────────────────────────── -->
<section class="pb-5 pt-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Institutional Image/Logo -->
            <div class="col-lg-5 md-mb-50px text-center">
                <div class="position-relative d-inline-block">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hf_dept_img.jpeg"
                        alt="Holy Family College"
                        class="w-100 border-radius-10px box-shadow-extra-large floating-image">
                    <div
                        class="bg-gradient-emerald-blue-emerald-green border-radius-10px p-30px position-absolute bottom-minus-30px right-minus-30px d-none d-md-block box-shadow-large">
                        <h2 class="text-white alt-font fw-700 mb-0">25+</h2>
                        <span class="text-white text-uppercase fs-12 fw-600 ls-1px">Years of Excellence</span>
                    </div>
                </div>
            </div>
            <!-- Welcome Content -->
            <div class="col-lg-6 offset-lg-1">
                <span
                    class="alt-font text-uppercase fw-600 mb-15px d-block ls-1px text-gradient-emerald-blue-emerald-green">Welcome
                    to Holy Family</span>
                <h2 class="alt-font fw-700 text-dark-gray ls-minus-2px mb-25px">
                    Dedicated to <span class="text-highlight fw-800">Humanity<span
                            class="bg-gradient-emerald-blue-emerald-green h-8px bottom-10px opacity-6 separator-animation"></span></span>
                    through Quality Nursing Care.
                </h2>
                <p class="fs-18 mb-35px lg-w-100">
                    Holy Family College of Nursing, managed by the Sacred Heart Congregation, stands as a premier
                    institution in Kerala, providing a nurturing environment where students are transformed into
                    competent, compassionate, and ethically grounded nursing professionals.
                </p>

                <div class="row row-cols-1 row-cols-sm-2 gutter-large">
                    <div class="col mb-20px">
                        <div class="feature-box feature-box-left-icon-middle last-paragraph-no-margin">
                            <div class="feature-box-icon me-15px">
                                <i
                                    class="feather icon-feather-award fs-30 text-gradient-emerald-blue-emerald-green"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="fw-700 text-dark-gray d-block">INC & KNMC Approved</span>
                                <p class="fs-14">Fully recognized by National & State councils.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-20px">
                        <div class="feature-box feature-box-left-icon-middle last-paragraph-no-margin">
                            <div class="feature-box-icon me-15px">
                                <i
                                    class="feather icon-feather-heart fs-30 text-gradient-emerald-blue-emerald-green"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="fw-700 text-dark-gray d-block">Spiritual Growth</span>
                                <p class="fs-14">Fostering moral and spiritual development.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-40px">
                    <a href="<?php echo esc_url(holyfamily_get_page_url_by_path('about')); ?>"
                        class="btn btn-medium btn-dark-gray btn-round-edge btn-box-shadow me-20px">
                        <span>
                            <span class="btn-text">Institutional History</span>
                            <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ── Latest News & Events ───────────────────────────────────────────────── -->
<section class="background-position-center-top position-relative sm-background-image-none"
    style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/vertical-line-bg.svg')">
    <div class="container">
        <div class="row justify-content-center mb-1">
            <div class="col-lg-7 text-center">
                <span
                    class="alt-font text-uppercase fw-600 d-inline-block ls-1px"><?php esc_html_e('Stay Updated', 'holyfamily'); ?></span>
                <h3 class="alt-font text-dark-gray fw-600 ls-minus-1px shadow-none" data-shadow-animation="true"
                    data-animation-delay="1000">
                    <?php esc_html_e('Latest News &', 'holyfamily'); ?>
                    <span class="text-highlight fw-800"><?php esc_html_e('Events', 'holyfamily'); ?><span
                            class="bg-gradient-emerald-blue-emerald-green h-8px bottom-10px opacity-6 separator-animation"></span></span>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-12 px-0">
                <ul
                    class="blog-grid blog-wrapper grid grid-3col xl-grid-3col lg-grid-3col md-grid-2col sm-grid-2col xs-grid-1col gutter-double-extra-large">
                    <li class="grid-sizer"></li>
                    <?php
                    $blog_posts = new WP_Query([
                        'post_type' => 'post',
                        'posts_per_page' => 3,
                        'ignore_sticky_posts' => true,
                    ]);
                    if ($blog_posts->have_posts()):
                        while ($blog_posts->have_posts()):
                            $blog_posts->the_post();
                            $cats = get_the_category();
                            $cat = $cats ? $cats[0] : false;
                            ?>
                            <li class="grid-item">
                                <div
                                    class="card border-0 border-radius-5px box-shadow-quadruple-large box-shadow-quadruple-large-hover">
                                    <div class="blog-image">
                                        <a href="<?php the_permalink(); ?>" class="d-block">
                                            <?php if (has_post_thumbnail()): ?>
                                                <?php the_post_thumbnail('medium_large'); ?>
                                            <?php else: ?>
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/demo-startup-blog-01.jpg"
                                                    alt="<?php the_title_attribute(); ?>">
                                            <?php endif; ?>
                                        </a>
                                        <?php if ($cat): ?>
                                            <div class="blog-categories">
                                                <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
                                                    class="categories-btn bg-white text-dark-gray text-dark-gray-hover text-uppercase alt-font fw-700">
                                                    <?php echo esc_html($cat->name); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body p-13 md-p-11">
                                        <a href="<?php the_permalink(); ?>"
                                            class="card-title mb-15px alt-font fw-700 fs-18 lh-30 text-dark-gray text-dark-gray-hover d-inline-block">
                                            <?php the_title(); ?>
                                        </a>
                                        <p><?php echo wp_trim_words(get_the_excerpt(), 12); ?></p>
                                        <div
                                            class="author d-flex justify-content-center align-items-center position-relative overflow-hidden fs-14 text-uppercase">
                                            <div class="d-inline-block author-name">
                                                <span class="blog-date d-inline-block"><?php echo get_the_date(); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </ul>
            </div>
        </div>
    </div>
</section>


<!-- ── Specializations Section ────────────────────────────────────────────── -->
<section>
    <div class="container">
        <div class="row justify-content-center mb-5 text-center">
            <div class="col-lg-7">
                <span
                    class="alt-font text-uppercase fw-600 d-inline-block ls-1px text-gradient-emerald-blue-emerald-green">Academic
                    Departments</span>
                <h2 class="alt-font text-dark-gray fw-700 ls-minus-1px">
                    Explore our <span class="text-highlight fw-800">Nursing Specializations<span
                            class="bg-gradient-emerald-blue-emerald-green h-8px bottom-10px opacity-6 separator-animation"></span></span>
                </h2>
                <p class="fs-18">Our comprehensive nursing curriculum is divided into specialized departments, each led
                    by expert faculty to provide in-depth clinical and theoretical knowledge.</p>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-lg-3 row-cols-sm-2 justify-content-center gutter-extra-large">
            <?php
            $specializations = [
                ['title' => 'Adult Surgical Nursing', 'desc' => 'Comprehensive training in adult health care and management of acute medical conditions.', 'icon' => 'feather icon-feather-heart'],
                ['title' => 'Community Health Nursing', 'desc' => 'Focusing on rural healthcare, prevention, and public health awareness in the community.', 'icon' => 'feather icon-feather-users'],
                ['title' => 'OBG Nursing', 'desc' => 'Specialized education in maternal health, delivery room management, and neonatal care.', 'icon' => 'feather icon-feather-sun'],
                ['title' => 'Child Health Nursing', 'desc' => 'Dedicated nursing care for the pediatric population, focusing on neonatal and child development.', 'icon' => 'feather icon-feather-users'],
                ['title' => 'Mental Health Nursing', 'desc' => 'In-depth study of psychiatric nursing and mental wellness protocols.', 'icon' => 'feather icon-feather-activity'],
                ['title' => 'Nursing Foundations', 'desc' => 'Building the core clinical skills and ethical foundations for professional nursing.', 'icon' => 'feather icon-feather-book-open']
            ];

            foreach ($specializations as $spec): ?>
                <div class="col mb-30px">
                    <div
                        class="bg-white border-radius-6px p-45px xl-p-35px lg-p-30px box-shadow-extra-large box-shadow-extra-large-hover h-100 transition-inner-all">
                        <div class="feature-box-icon mb-25px">
                            <i
                                class="<?php echo esc_attr($spec['icon']); ?> fs-40 text-gradient-emerald-blue-emerald-green"></i>
                        </div>
                        <div class="feature-box-content">
                            <span
                                class="alt-font fw-700 text-dark-gray fs-19 d-block mb-10px"><?php echo esc_html($spec['title']); ?></span>
                            <p class="mb-0"><?php echo esc_html($spec['desc']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Parent Hospital Facility ───────────────────────────────────────────── -->
<section class="p-0 overflow-hidden bg-dark-gray">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-xl-6 col-lg-5 cover-background md-h-500px"
                style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/hf_website_img_banner1.jpg')">
            </div>
            <div class="col-xl-6 col-lg-7">
                <div class="p-15 xl-p-10 lg-p-8 sm-p-15 xs-p-10 bg-dark-gray text-white">
                    <span
                        class="alt-font text-uppercase fw-600 mb-15px d-block ls-2px text-gradient-emerald-blue-emerald-green">Parent
                        Hospital</span>
                    <h2 class="alt-font fw-700 text-white ls-minus-2px mb-30px">
                        Holy Family Hospital: <br>Your <span class="text-highlight fw-800">Clinical Training
                            Ground.<span
                                class="bg-gradient-emerald-blue-emerald-green h-8px bottom-10px opacity-6 separator-animation"></span></span>
                    </h2>
                    <p class="fs-18 opacity-7 mb-40px">
                        With our own 300-bed multi-specialty parent hospital located within the same campus, students
                        gain unparalleled clinical exposure from day one. This immediate access to diverse medical cases
                        ensures that our graduates are industry-ready.
                    </p>
                    <div class="row row-cols-1 row-cols-sm-2 gutter-extra-large">
                        <div class="col mb-30px">
                            <div class="d-flex align-items-center">
                                <i
                                    class="feather icon-feather-check-circle text-gradient-emerald-blue-emerald-green fs-24 me-15px"></i>
                                <span class="fs-16 fw-500">Multi-Specialty Units</span>
                            </div>
                        </div>
                        <div class="col mb-30px">
                            <div class="d-flex align-items-center">
                                <i
                                    class="feather icon-feather-check-circle text-gradient-emerald-blue-emerald-green fs-24 me-15px"></i>
                                <span class="fs-16 fw-500">24/7 Casualty & ICU</span>
                            </div>
                        </div>
                        <div class="col mb-30px">
                            <div class="d-flex align-items-center">
                                <i
                                    class="feather icon-feather-check-circle text-gradient-emerald-blue-emerald-green fs-24 me-15px"></i>
                                <span class="fs-16 fw-500">Expert Medical Staff</span>
                            </div>
                        </div>
                        <div class="col mb-30px">
                            <div class="d-flex align-items-center">
                                <i
                                    class="feather icon-feather-check-circle text-gradient-emerald-blue-emerald-green fs-24 me-15px"></i>
                                <span class="fs-16 fw-500">Modern Diagnostics</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-20px">
                        <a href="<?php echo esc_url(holyfamily_get_page_url_by_path('contact')); ?>"
                            class="btn btn-medium btn-white btn-round-edge btn-box-shadow">
                            <span>
                                <span class="btn-text">Visit Campus</span>
                                <span class="btn-icon"><i class="feather icon-feather-map"></i></span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- ── Academic Journey ────────────────────────────────────────────────────── -->
<section class="bg-very-light-gray">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center md-mb-50px">
                <div class="position-relative">
                    <img class="w-100 border-radius-10px floating-image"
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/hf_website_img_2_banner.jpg"
                        alt="Academic Process">
                    <div
                        class="bg-white border-radius-10px p-40px position-absolute bottom-30px left-minus-30px d-none d-xl-block box-shadow-extra-large w-300px">
                        <span class="alt-font fw-700 text-dark-gray fs-20 d-block mb-10px ls-minus-1px">Quality
                            Education</span>
                        <p class="fs-15 lh-22">We ensure that our students are well-prepared for both clinical and
                            academic challenges.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 offset-xl-1 col-lg-6">
                <span
                    class="alt-font text-uppercase fw-600 mb-15px d-block ls-1px text-gradient-emerald-blue-emerald-green">Our
                    Academic Path</span>
                <h2 class="alt-font fw-700 text-dark-gray ls-minus-2px mb-40px">
                    A Journey of <span class="text-highlight fw-800">Learning & Care.<span
                            class="bg-gradient-emerald-blue-emerald-green h-8px bottom-10px opacity-6 separator-animation"></span></span>
                </h2>

                <div class="process-step-style-01">
                    <div class="row row-cols-1">
                        <!-- Step 1 -->
                        <div class="col process-step-item mb-35px">
                            <div class="d-flex align-items-start">
                                <div class="process-step-icon flex-shrink-0 me-25px">
                                    <h2 class="alt-font fw-700 text-outline text-outline-color-extra-medium-gray mb-0">
                                        01</h2>
                                </div>
                                <div class="process-content">
                                    <span class="alt-font fw-700 text-dark-gray fs-18 d-block mb-5px">Theory & Lab
                                        Foundations</span>
                                    <p>Comprehensive classroom learning and simulation labs to build strong fundamental
                                        nursing concepts.</p>
                                </div>
                            </div>
                        </div>
                        <!-- Step 2 -->
                        <div class="col process-step-item mb-35px">
                            <div class="d-flex align-items-start">
                                <div class="process-step-icon flex-shrink-0 me-25px">
                                    <h2 class="alt-font fw-700 text-outline text-outline-color-extra-medium-gray mb-0">
                                        02</h2>
                                </div>
                                <div class="process-content">
                                    <span class="alt-font fw-700 text-dark-gray fs-18 d-block mb-5px">Clinical Bedside
                                        Training</span>
                                    <p>Intensive clinical training at our parent hospital under the supervision of
                                        experienced nursing faculty.</p>
                                </div>
                            </div>
                        </div>
                        <!-- Step 3 -->
                        <div class="col process-step-item">
                            <div class="d-flex align-items-start">
                                <div class="process-step-icon flex-shrink-0 me-25px">
                                    <h2 class="alt-font fw-700 text-outline text-outline-color-extra-medium-gray mb-0">
                                        03</h2>
                                </div>
                                <div class="process-content">
                                    <span class="alt-font fw-700 text-dark-gray fs-18 d-block mb-5px">Global
                                        Placement</span>
                                    <p>Final preparation for national and international career opportunities in the
                                        healthcare sector.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- ── Testimonials ───────────────────────────────────────────────────────── -->
<section class="background-position-center-top position-relative overflow-hidden sm-background-image-none"
    style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/vertical-line-bg.svg')">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-10 md-mb-50px">
                <div class="row row-cols-1 row-cols-lg-1">
                    <div class="col mb-35px ms-35px lg-ms-0">
                        <div class="d-flex flex-column flex-sm-row align-items-center testimonials testimonials-style-07 border-radius-6px ps-45px pe-45px pt-35px pb-35px lg-p-30px bg-white box-shadow-quadruple-large text-center text-sm-start last-paragraph-no-margin"
                            data-bottom-top="transform: translate3d(80px, 0px, 0px);"
                            data-top-bottom="transform: translate3d(-80px, 0px, 0px);">
                            <div class="testimonials-author w-120px me-25px xs-me-0 xs-mb-20px flex-shrink-0">
                                <img class="rounded-circle"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/director_cropped_webp.webp"
                                    alt="Principal">
                            </div>
                            <div class="testimonials-content">
                                <p><?php echo esc_html(get_theme_mod('holyfamily_testimonial1_text', 'Our goal is to prepare nurses who are not just skilled, but compassionate healers driven by moral values.')); ?>
                                </p>
                                <span
                                    class="fs-18 alt-font text-dark-gray fw-700 d-block mt-5px"><?php echo esc_html(get_theme_mod('holyfamily_testimonial1_author', 'Prof. Sr. Mercy Agnel S.H. (Director)')); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex flex-column flex-sm-row align-items-center testimonials testimonials-style-07 border-radius-6px ps-45px pe-45px pt-35px pb-35px lg-p-30px bg-white box-shadow-quadruple-large text-center text-sm-start last-paragraph-no-margin"
                            data-bottom-top="transform: translate3d(-80px, 0px, 0px);"
                            data-top-bottom="transform: translate3d(80px, 0px, 0px);">
                            <div class="testimonials-author w-120px me-25px xs-me-0 xs-mb-20px flex-shrink-0">
                                <img class="rounded-circle"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/principal.jpeg"
                                    alt="Management">
                            </div>
                            <div class="testimonials-content">
                                <p><?php echo esc_html(get_theme_mod('holyfamily_testimonial2_text', 'Holy Family institution stands as a beacon of hope and excellence in healthcare education since its inception.')); ?>
                                </p>
                                <span
                                    class="fs-18 alt-font text-dark-gray fw-700 d-block mt-5px"><?php echo esc_html(get_theme_mod('holyfamily_testimonial2_author', 'Prof. Dr. Jayan James (Principal) ')); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-lg-6 offset-xl-1 col-md-10 text-center text-lg-start">
                <h3 class="alt-font fw-600 ls-minus-2px text-dark-gray">
                    <?php echo wp_kses_post(get_theme_mod('holyfamily_testimonials_title', 'Voices of <span class="fw-800">Leadership.</span>')); ?>
                </h3>
                <p class="d-inline-block">
                    <?php echo esc_html(get_theme_mod('holyfamily_testimonials_desc', 'Managed by Sacred Heart Congregation, our leadership ensures that every student receives a value-based nursing education.')); ?>
                </p>
                <a href="<?php echo esc_url(holyfamily_get_page_url_by_path('contact')); ?>"
                    class="btn btn-medium btn-gradient-emerald-blue-emerald-green btn-hover-animation-switch btn-round-edge btn-box-shadow mt-10px">
                    <span>
                        <span class="btn-text"><?php esc_html_e('Contact Admission', 'holyfamily'); ?></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                        <span class="btn-icon"><i class="feather icon-feather-arrow-right"></i></span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>




<?php get_footer(); ?>