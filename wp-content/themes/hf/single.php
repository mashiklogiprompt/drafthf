<?php
/**
 * Single Template (Blog Post)
 */
get_header();

while ( have_posts() ) : the_post();
    $cats   = get_the_category();
    $cat    = $cats ? $cats[0] : false;

    holyfamily_page_title_banner(
        get_the_title(),
        $cat ? $cat->name : '',
        get_the_post_thumbnail_url( null, 'full' )
    );
?>

<section id="down-section" class="background-position-center-top sm-background-image-none"
         style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/vertical-line-bg.svg')">
    <div class="container">
        <div class="row align-items-center justify-content-center">

            <!-- Featured Image -->
            <?php if ( has_post_thumbnail() ) : ?>
            <div class="col-lg-6 col-md-10 md-mb-50px"
                 data-anime='{"effect":"slide","direction":"tb","color":"#252840","duration":1000,"delay":0}'>
                <?php the_post_thumbnail( 'large', [ 'class' => 'w-100 border-radius-5px' ] ); ?>
            </div>
            <div class="col-lg-5 offset-lg-1 col-md-10">
            <?php else : ?>
            <div class="col-lg-10">
            <?php endif; ?>

                <div class="fs-14 text-dark-gray opacity-7 mb-15px">
                    <span class="me-20px"><i class="feather icon-feather-calendar me-5px"></i><?php echo get_the_date(); ?></span>
                    <span><i class="feather icon-feather-message-circle me-5px"></i><?php echo get_comments_number(); ?> <?php esc_html_e( 'Comments', 'holyfamily' ); ?></span>
                </div>

                <h3 class="alt-font fw-600 text-dark-gray ls-minus-1px mb-25px shadow-none" data-shadow-animation="true" data-animation-delay="1000">
                    <?php the_title(); ?>
                </h3>
                
                <div class="blog-post-content last-paragraph-no-margin">
                    <?php the_content(); ?>
                </div>


            </div>
        </div>
    </div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>
