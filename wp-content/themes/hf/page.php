<?php
/**
 * Page Template
 */
get_header();
?>

<?php
// ─── Page Title Section ───────────────────────────────────────────────────────
$title    = get_the_title();
$subtitle = get_post_meta( get_the_ID(), 'hf_page_subtitle', true );
$bg_image = get_post_meta( get_the_ID(), 'hf_page_bg_image', true );

if ( ! $bg_image ) {
        $bg_image = get_template_directory_uri() . '/assets/img/hf_website_img_2_banner.jpg';

}
    ?>
    <section class="page-title-big-typography bg-dark-gray ipad-top-space-margin xs-py-0 cover-background background-position-center-top"
             style="background-image: url(<?php echo esc_url( $bg_image ); ?>)">
        <div class="opacity-extra-medium bg-gradient-black-green"></div>
        <div class="container">
            <div class="row align-items-center justify-content-center small-screen">
                <div class="col-xl-6 col-lg-7 col-sm-8 position-relative text-center page-title-extra-small">
                    <?php if ( $subtitle ) : ?>
                        <div><h1 class="text-uppercase mb-15px alt-font text-white opacity-6 fw-500 ls-2px"><?php echo esc_html( $subtitle ); ?></h1></div>
                    <?php endif; ?>
                    <?php if ( $title ) : ?>
                        <h2 class="m-auto text-white alt-font text-shadow-double-large fw-700 w-90 xl-w-100"><?php echo esc_html( $title ); ?></h2>
                    <?php endif; ?>
                </div>
                <div class="down-section text-center">
                    <a href="#down-section" class="section-link">
                        <div class="text-white"><i class="line-icon-Down icon-medium"></i></div>
                    </a>
                </div>
            </div>
        </div>
    </section>

<section id="down-section" class="background-position-center-top sm-background-image-none"
         style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/vertical-line-bg.svg')">
    <div class="container">
        <div class="row align-items-center justify-content-center">

            <!-- Featured Image (Optional for pages) -->
            <?php if ( has_post_thumbnail() ) : ?>
            <div class="col-lg-6 col-md-10 md-mb-50px"
                 data-anime='{"effect":"slide","direction":"tb","color":"#252840","duration":1000,"delay":0}'>
                <?php the_post_thumbnail( 'large', [ 'class' => 'w-100 border-radius-5px' ] ); ?>
            </div>
            <div class="col-lg-5 offset-lg-1 col-md-10">
            <?php else : ?>
            <div class="col-lg-10">
            <?php endif; ?>

                <h3 class="alt-font fw-600 text-dark-gray ls-minus-1px mb-25px shadow-none" data-shadow-animation="true" data-animation-delay="1000">
                    <?php the_title(); ?>
                </h3>
                <div class="last-paragraph-no-margin">
                    <?php the_content(); ?>
                </div>


            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
