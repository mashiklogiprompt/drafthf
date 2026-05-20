<?php get_header(); ?>

<section class="department-page">

    <div class="container">

        <h1><?php the_title(); ?></h1>

        <div class="department-content">
            <?php the_content(); ?>
        </div>

        <hr>

        <h3>HOD Name</h3>
        <p><?php echo scf_get('hod_name'); ?></p>

        <h3>Placement Percentage</h3>
        <p><?php echo scf_get('placement_percentage'); ?>%</p>

        <h3>Faculty Count</h3>
        <p><?php echo scf_get('faculty_count'); ?></p>

        <h3>Labs Available</h3>
        <p><?php echo nl2br(scf_get('labs_available')); ?></p>

        <?php
        $image = scf_get('department_image');

        if($image){
            echo wp_get_attachment_image($image, 'large');
        }
        ?>

    </div>

</section>

<?php get_footer(); ?>