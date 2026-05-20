<?php
/**
 * Template Name: About / Who We Are
 */
get_header();
holyfamily_page_title_banner(
    get_the_title(),
    __( 'Who we are', 'holyfamily' ),
    get_the_post_thumbnail_url( null, 'full' ) ?: get_template_directory_uri() . '/assets/img/hf_website_img_2_banner.jpg'
);
?>

<section id="down-section" class="background-position-center-top sm-background-image-none"
         style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/vertical-line-bg.svg')">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <!-- Image -->
            <div class="col-lg-6 col-md-10 position-relative md-mb-50px sm-mb-30px"
                 data-anime='{"effect":"slide","direction":"tb","color":"#252840","duration":1000,"delay":0}'>
                <?php
                $about_img = get_field( 'about_image' ) ?: get_template_directory_uri() . '/assets/img/demo-startup-06.jpg';
                ?>
                <img src="<?php echo esc_url( is_array( $about_img ) ? $about_img['url'] : $about_img ); ?>"
                     alt="<?php the_title_attribute(); ?>" class="w-100 border-radius-5px">
            </div>
            <!-- Content -->
            <div class="col-lg-5 offset-lg-1 col-md-10">
                <span class="alt-font text-uppercase fw-600 mb-15px d-inline-block ls-1px">
                    <?php echo esc_html( get_field( 'about_subtitle' ) ?: __( 'Amazing expertise', 'holyfamily' ) ); ?>
                </span>
                <h3 class="alt-font fw-600 text-dark-gray ls-minus-1px mb-18 md-mb-6 w-90 shadow-none" data-shadow-animation="true" data-animation-delay="1000">
                    <?php echo wp_kses_post( get_field( 'about_title' ) ?: 'Business has been <span class="text-highlight fw-800">25 years experience<span class="bg-gradient-emerald-blue-emerald-green h-8px bottom-10px opacity-6 separator-animation"></span></span>' ); ?>
                </h3>

                <?php if ( have_rows( 'about_skills' ) ) : ?>
                <div class="progress-bar-style-01 mt-16 sm-mt-70px">
                    <?php while ( have_rows( 'about_skills' ) ) : the_row(); ?>
                    <div class="progress mb-12 md-mb-60px bg-extra-medium-gray">
                        <div class="progress-bar-title d-inline-block text-dark-gray alt-font fs-16 fw-600"><?php echo esc_html( get_sub_field( 'skill_title' ) ); ?></div>
                        <div class="progress-bar bg-gradient-emerald-blue-emerald-green" role="progressbar"
                             aria-valuenow="<?php echo esc_attr( get_sub_field( 'skill_percent' ) ); ?>"
                             aria-valuemin="0" aria-valuemax="100">
                            <span class="progress-bar-percent text-center bg-dark-gray alt-font fs-11 lh-12 text-white"><?php echo esc_html( get_sub_field( 'skill_percent' ) ); ?>%</span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else : ?>
                <!-- Fallback static skills -->
                <div class="progress-bar-style-01 mt-16 sm-mt-70px">
                    <?php
                    $skills = [
                        [ 'title' => 'Value for results',  'pct' => 80 ],
                        [ 'title' => 'Global experience',  'pct' => 87 ],
                        [ 'title' => 'Expert perspective', 'pct' => 93 ],
                    ];
                    foreach ( $skills as $skill ) : ?>
                    <div class="progress mb-12 md-mb-60px bg-extra-medium-gray">
                        <div class="progress-bar-title d-inline-block text-dark-gray alt-font fs-16 fw-600"><?php echo esc_html( $skill['title'] ); ?></div>
                        <div class="progress-bar bg-gradient-emerald-blue-emerald-green" role="progressbar"
                             aria-valuenow="<?php echo esc_attr( $skill['pct'] ); ?>" aria-valuemin="0" aria-valuemax="100">
                            <span class="progress-bar-percent text-center bg-dark-gray alt-font fs-11 lh-12 text-white"><?php echo esc_html( $skill['pct'] ); ?>%</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<!-- Team / Values section -->
<section class="bg-very-light-gray">
    <div class="container">
        <div class="row justify-content-center mb-3 text-center">
            <div class="col-lg-7">
                <span class="alt-font text-uppercase fw-600 d-inline-block ls-1px"><?php esc_html_e( 'Our values', 'holyfamily' ); ?></span>
                <h3 class="alt-font text-dark-gray fw-600 ls-minus-1px shadow-none">
                    <?php the_title(); ?>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <?php the_content(); ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

