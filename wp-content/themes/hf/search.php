<?php
/**
 * Search Results
 */
get_header();
?>

<section class="pb-0 ipad-top-space-margin md-pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-12 col-lg-12 text-center position-relative page-title-double-large">
                <h1 class="alt-font fw-700 text-dark-gray ls-minus-2px mb-10px">
                    <?php
                    if ( have_posts() ) {
                        printf(
                            /* translators: %s: search query */
                            esc_html__( 'Search results for: %s', 'holyfamily' ),
                            '<span class="text-highlight fw-800">' . get_search_query() . '<span class="bg-gradient-emerald-blue-emerald-green h-8px bottom-10px opacity-6 separator-animation"></span></span>'
                        );
                    } else {
                        esc_html_e( 'Nothing found', 'holyfamily' );
                    }
                    ?>
                </h1>
                <?php if ( have_posts() ) : ?>
                <p class="fs-18 text-medium-gray">
                    <?php
                    printf(
                        /* translators: %d: number of results */
                        esc_html( _n( '%d result found', '%d results found', $GLOBALS['wp_query']->found_posts, 'holyfamily' ) ),
                        esc_html( $GLOBALS['wp_query']->found_posts )
                    );
                    ?>
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<section class="pt-0 ps-15 pe-15 xl-ps-2 xl-pe-2 lg-ps-2 lg-pe-2 sm-mx-0">
    <div class="container">
        <div class="row gutter-extra-large">

            <!-- Results -->
            <div class="col-lg-8">

                <!-- Search Bar -->
                <div class="search-bar-area mb-40px">
                    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"
                          class="d-flex align-items-center border border-color-extra-medium-gray border-radius-4px overflow-hidden">
                        <input class="form-control border-0 ps-20px pe-20px fs-16"
                               type="search" name="s"
                               value="<?php echo get_search_query(); ?>"
                               placeholder="<?php esc_attr_e( 'Search here...', 'holyfamily' ); ?>">
                        <button type="submit"
                                class="btn btn-medium btn-gradient-emerald-blue-emerald-green border-radius-0 flex-shrink-0">
                            <i class="feather icon-feather-search"></i>
                        </button>
                    </form>
                </div>

                <?php if ( have_posts() ) : ?>

                <div class="row row-cols-1 gutter-double-extra-large"
                     data-anime='{"el":"childs","translateY":[30,0],"opacity":[0,1],"duration":600,"delay":100,"staggervalue":200,"easing":"easeOutQuad"}'>
                    <?php while ( have_posts() ) : the_post(); ?>
                    <div class="col mb-30px">
                        <div class="card border-0 border-radius-5px box-shadow-quadruple-large overflow-hidden">
                            <div class="row g-0 align-items-center">
                                <?php if ( has_post_thumbnail() ) : ?>
                                <div class="col-md-4">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'medium', [ 'class' => 'w-100 h-100', 'style' => 'object-fit:cover;min-height:200px' ] ); ?>
                                    </a>
                                </div>
                                <?php endif; ?>
                                <div class="<?php echo has_post_thumbnail() ? 'col-md-8' : 'col-12'; ?>">
                                    <div class="card-body p-30px md-p-20px">
                                        <!-- Post type badge -->
                                        <span class="btn btn-very-small btn-rounded btn-gradient-emerald-blue-emerald-green text-white ps-12px pe-12px pt-4px pb-4px text-uppercase d-inline-block mb-10px">
                                            <?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?>
                                        </span>
                                        <a href="<?php the_permalink(); ?>"
                                           class="d-block alt-font fw-700 fs-18 lh-28 text-dark-gray text-dark-gray-hover mb-10px">
                                            <?php the_title(); ?>
                                        </a>
                                        <p class="mb-15px"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
                                        <div class="d-flex align-items-center fs-13 text-medium-gray">
                                            <span class="me-15px"><i class="feather icon-feather-calendar me-5px"></i><?php echo get_the_date(); ?></span>
                                            <span><i class="feather icon-feather-user me-5px"></i><?php the_author(); ?></span>
                                        </div>
                                        <a href="<?php the_permalink(); ?>"
                                           class="btn btn-link btn-hover-animation-switch btn-very-small fw-700 text-dark-gray text-uppercase mt-15px">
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
                    </div>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <?php
                        the_posts_pagination( [
                            'prev_text' => '<i class="fa-solid fa-arrow-left me-5px"></i>' . __( 'Prev', 'holyfamily' ),
                            'next_text' => __( 'Next', 'holyfamily' ) . '<i class="fa-solid fa-arrow-right ms-5px"></i>',
                        ] );
                        ?>
                    </div>
                </div>

                <?php else : ?>

                <div class="py-5 text-center">
                    <i class="feather icon-feather-search fs-70 text-extra-medium-gray mb-30px d-block"></i>
                    <h4 class="alt-font fw-600 text-dark-gray mb-20px">
                        <?php esc_html_e( 'Sorry, nothing matched your search.', 'holyfamily' ); ?>
                    </h4>
                    <p class="mb-30px"><?php esc_html_e( 'Please try again with different keywords, or browse our site using the links below.', 'holyfamily' ); ?></p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
                           class="btn btn-medium btn-gradient-emerald-blue-emerald-green btn-round-edge btn-box-shadow">
                            <?php esc_html_e( 'Go home', 'holyfamily' ); ?>
                        </a>
                        <a href="<?php echo esc_url( holyfamily_get_page_url_by_path( 'departments' ) ); ?>"
                           class="btn btn-medium btn-dark-gray btn-round-edge btn-box-shadow">
                            <?php esc_html_e( 'View departments', 'holyfamily' ); ?>
                        </a>
                    </div>
                </div>

                <?php endif; ?>
            </div><!-- .col-lg-8 -->

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="ps-xl-40px">
                    <?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
                        <?php dynamic_sidebar( 'blog-sidebar' ); ?>
                    <?php else : ?>
                        <div class="widget mb-30px">
                            <h5 class="alt-font fw-600 text-dark-gray mb-20px"><?php esc_html_e( 'Popular categories', 'holyfamily' ); ?></h5>
                            <ul>
                                <?php wp_list_categories( [ 'show_count' => true, 'title_li' => '' ] ); ?>
                            </ul>
                        </div>
                        <div class="widget mb-30px">
                            <h5 class="alt-font fw-600 text-dark-gray mb-20px"><?php esc_html_e( 'Recent posts', 'holyfamily' ); ?></h5>
                            <?php
                            $recent = new WP_Query( [ 'posts_per_page' => 5 ] );
                            if ( $recent->have_posts() ) :
                                echo '<ul>';
                                while ( $recent->have_posts() ) : $recent->the_post(); ?>
                                <li class="mb-10px">
                                    <a href="<?php the_permalink(); ?>" class="text-dark-gray fw-500"><?php the_title(); ?></a>
                                    <span class="d-block fs-13 text-medium-gray"><?php echo get_the_date(); ?></span>
                                </li>
                                <?php endwhile;
                                echo '</ul>';
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                        <div class="widget">
                            <h5 class="alt-font fw-600 text-dark-gray mb-20px"><?php esc_html_e( 'Tags', 'holyfamily' ); ?></h5>
                            <?php wp_tag_cloud( [ 'smallest' => 12, 'largest' => 16 ] ); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- .row -->
    </div><!-- .container -->
</section>

<?php get_footer(); ?>

