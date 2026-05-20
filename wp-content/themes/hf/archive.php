<?php
/**
 * Archive Template
 */
get_header();

$title = get_the_archive_title();
$desc  = get_the_archive_description();

holyfamily_page_title_banner(
    $title,
    __( 'Archive', 'holyfamily' ),
    get_template_directory_uri() . '/assets/img/hf_website_img_2_banner.jpg'
);
?>

<section id="down-section" class="background-position-center-top sm-background-image-none"
         style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/vertical-line-bg.svg')">
    <div class="container">
        
        <?php if ( $desc ) : ?>
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <div class="last-paragraph-no-margin">
                    <?php echo $desc; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row row-cols-1 row-cols-lg-3 row-cols-sm-2 justify-content-center">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();
            ?>
            <div class="col md-mb-30px">
                <div class="border-radius-8px overflow-hidden box-shadow-quadruple-large services-box-style-03 last-paragraph-no-margin h-100 d-flex flex-column">
                    <div class="position-relative box-image">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-100' ] ); ?>
                            <?php else : ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/demo-startup-01.jpg" alt="<?php the_title_attribute(); ?>" class="w-100">
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="bg-white flex-grow-1 d-flex flex-column">
                        <div class="ps-40px pe-40px pt-30px pb-30px text-center flex-grow-1">
                            <a href="<?php the_permalink(); ?>" class="d-inline-block fs-18 alt-font fw-700 text-dark-gray mb-5px"><?php the_title(); ?></a>
                            <p><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></p>
                        </div>
                        <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                            <a href="<?php the_permalink(); ?>" class="btn btn-link btn-hover-animation-switch btn-very-small fw-700 text-dark-gray text-uppercase">
                                <span>
                                    <span class="btn-text"><?php esc_html_e( 'Read more', 'holyfamily' ); ?></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            
            <div class="col-12 mt-50px d-flex justify-content-center">
                <?php
                the_posts_pagination( [
                    'mid_size'  => 2,
                    'prev_text' => '<i class="feather icon-feather-arrow-left me-5px"></i>' . __( 'Prev', 'holyfamily' ),
                    'next_text' => __( 'Next', 'holyfamily' ) . '<i class="feather icon-feather-arrow-right ms-5px"></i>',
                ] );
                ?>
            </div>

            <?php else : ?>
            <div class="col-12 text-center">
                <p><?php esc_html_e( 'No posts found.', 'holyfamily' ); ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
