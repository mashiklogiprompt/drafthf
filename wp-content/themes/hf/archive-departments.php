<?php get_header(); ?>

<section class="departments-list">

    <div class="container">

        <h1>Departments</h1>

        <div class="department-grid">

            <?php if(have_posts()) : ?>

                <?php while(have_posts()) : the_post(); ?>

                    <div class="department-card">

                        <h2>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <?php the_post_thumbnail('medium'); ?>

                    </div>

                <?php endwhile; ?>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php get_footer(); ?>