<?php
/**
 * Single – Services CPT
 */
get_header();

while ( have_posts() ) : the_post();

    $cats     = get_the_terms( get_the_ID(), 'service_category' );
    $cat_name = $cats ? $cats[0]->name : __( 'Service', 'holyfamily' );

    holyfamily_page_title_banner(
        get_the_title(),
        $cat_name,
        get_the_post_thumbnail_url( null, 'full' ) ?: get_template_directory_uri() . '/assets/img/hf_website_img_2_banner.jpg'
    );
?>

<section id="down-section" class="background-position-center-top sm-background-image-none"
         style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/vertical-line-bg.svg')">
    <div class="container">
        <div class="row align-items-center justify-content-center">

            <!-- Featured Image -->
            <div class="col-lg-6 col-md-10 md-mb-50px"
                 data-anime='{"effect":"slide","direction":"tb","color":"#252840","duration":1000,"delay":0}'>
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'large', [ 'class' => 'w-100 border-radius-5px' ] ); ?>
                <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/demo-startup-01.jpg"
                         alt="<?php the_title_attribute(); ?>" class="w-100 border-radius-5px">
                <?php endif; ?>
            </div>

            <!-- Content -->
            <div class="col-lg-5 offset-lg-1 col-md-10">
                <span class="alt-font text-uppercase fw-600 mb-15px d-inline-block ls-1px"><?php echo esc_html( $cat_name ); ?></span>
                <h3 class="alt-font fw-600 text-dark-gray ls-minus-1px mb-25px shadow-none" data-shadow-animation="true" data-animation-delay="1000">
                    <?php the_title(); ?>
                </h3>
                <div class="last-paragraph-no-margin">
                    <?php the_content(); ?>
                </div>

                <?php
                // Service features list (ACF repeater)
                if ( function_exists( 'get_field' ) && have_rows( 'service_features' ) ) : ?>
                <ul class="list-style-02 mt-30px">
                    <?php while ( have_rows( 'service_features' ) ) : the_row(); ?>
                    <li class="mb-10px">
                        <i class="feather icon-feather-check text-gradient-emerald-blue-emerald-green me-10px"></i>
                        <?php echo esc_html( get_sub_field( 'feature_text' ) ); ?>
                    </li>
                    <?php endwhile; ?>
                </ul>
                <?php endif; ?>


            </div>
        </div>
    </div>
</section>


<!-- Related Services -->
<?php
$current_id = get_the_ID();
$related = new WP_Query( [
    'post_type'      => 'services',
    'posts_per_page' => 3,
    'post__not_in'   => [ $current_id ],
    'orderby'        => 'rand',
] );

if ( $related->have_posts() ) : ?>
<section class="bg-very-light-gray">
    <div class="container">
        <div class="row justify-content-center mb-3 text-center">
            <div class="col-lg-6">
                <span class="alt-font text-uppercase fw-600 d-inline-block ls-1px"><?php esc_html_e( 'Also explore', 'holyfamily' ); ?></span>
                <h4 class="alt-font fw-600 text-dark-gray ls-minus-1px"><?php esc_html_e( 'Related services', 'holyfamily' ); ?></h4>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-lg-3 row-cols-sm-2 justify-content-center">
            <?php while ( $related->have_posts() ) : $related->the_post(); ?>
            <div class="col md-mb-30px">
                <div class="border-radius-8px overflow-hidden box-shadow-quadruple-large services-box-style-03 last-paragraph-no-margin">
                    <div class="position-relative box-image">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-100' ] ); ?>
                            <?php else : ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/demo-startup-01.jpg" alt="<?php the_title_attribute(); ?>" class="w-100">
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="bg-white">
                        <div class="ps-40px pe-40px pt-30px pb-30px text-center">
                            <a href="<?php the_permalink(); ?>" class="d-inline-block fs-18 alt-font fw-700 text-dark-gray mb-5px"><?php the_title(); ?></a>
                            <p><?php echo wp_trim_words( get_the_excerpt(), 10 ); ?></p>
                        </div>
                        <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px text-center">
                            <a href="<?php the_permalink(); ?>" class="btn btn-link btn-hover-animation-switch btn-very-small fw-700 text-dark-gray text-uppercase">
                                <span>
                                    <span class="btn-text"><?php esc_html_e( 'View detail', 'holyfamily' ); ?></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>

