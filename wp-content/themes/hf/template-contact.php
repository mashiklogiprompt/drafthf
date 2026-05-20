<?php
/**
 * Template Name: Contact
 */
get_header();
holyfamily_page_title_banner(
    __( 'Get in touch with us', 'holyfamily' ),
    __( 'Contact us', 'holyfamily' ),
    get_the_post_thumbnail_url( null, 'full' ) ?: get_template_directory_uri() . '/assets/img/demo-startup-slider-03.jpg'
);
?>

<section id="down-section" class="background-position-center-top sm-background-image-none"
         style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/vertical-line-bg.svg')">
    <div class="container">
        <div class="row align-items-center justify-content-center">

            <!-- Contact Info -->
            <div class="col-xl-4 col-lg-5 col-md-10 md-mb-50px"
                 data-anime='{"el":"childs","translateY":[30,0],"opacity":[0,1],"duration":600,"delay":0,"staggervalue":200,"easing":"easeOutQuad"}'>
                <span class="alt-font text-uppercase fw-600 d-inline-block ls-1px mb-10px"><?php esc_html_e( 'Reach out', 'holyfamily' ); ?></span>
                <h3 class="alt-font fw-600 text-dark-gray ls-minus-1px mb-35px">
                    <?php echo wp_kses_post( get_field( 'contact_title' ) ?: 'Let&rsquo;s <span class="fw-800">talk.</span>' ); ?>
                </h3>

                <!-- Address -->
                <div class="icon-with-text-style-01 mb-25px">
                    <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                        <div class="feature-box-icon me-20px">
                            <div class="w-60px h-60px d-flex align-items-center justify-content-center rounded-circle bg-gradient-emerald-blue-emerald-green">
                                <i class="feather icon-feather-map-pin text-white fs-22"></i>
                            </div>
                        </div>
                        <div class="feature-box-content">
                            <span class="alt-font fw-600 text-dark-gray d-block mb-5px"><?php esc_html_e( 'Our office', 'holyfamily' ); ?></span>
                            <p><?php echo nl2br( esc_html( get_theme_mod( 'holyfamily_address', '401 Broadway, 24th Floor, New York, NY 10013.' ) ) ); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="icon-with-text-style-01 mb-25px">
                    <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                        <div class="feature-box-icon me-20px">
                            <div class="w-60px h-60px d-flex align-items-center justify-content-center rounded-circle bg-gradient-emerald-blue-emerald-green">
                                <i class="feather icon-feather-phone-call text-white fs-22"></i>
                            </div>
                        </div>
                        <div class="feature-box-content">
                            <span class="alt-font fw-600 text-dark-gray d-block mb-5px"><?php esc_html_e( 'Call us', 'holyfamily' ); ?></span>
                            <a href="tel:<?php echo esc_attr( get_theme_mod( 'holyfamily_phone', '1800222000' ) ); ?>" class="text-dark-gray">
                                <?php echo esc_html( get_theme_mod( 'holyfamily_phone', '1-800-222-000' ) ); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Email -->
                <div class="icon-with-text-style-01">
                    <div class="feature-box feature-box-left-icon last-paragraph-no-margin">
                        <div class="feature-box-icon me-20px">
                            <div class="w-60px h-60px d-flex align-items-center justify-content-center rounded-circle bg-gradient-emerald-blue-emerald-green">
                                <i class="feather icon-feather-mail text-white fs-22"></i>
                            </div>
                        </div>
                        <div class="feature-box-content">
                            <span class="alt-font fw-600 text-dark-gray d-block mb-5px"><?php esc_html_e( 'Email us', 'holyfamily' ); ?></span>
                            <a href="mailto:<?php echo esc_attr( get_theme_mod( 'holyfamily_email', 'info@yourdomain.com' ) ); ?>" class="text-dark-gray">
                                <?php echo esc_html( get_theme_mod( 'holyfamily_email', 'info@yourdomain.com' ) ); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-xl-6 col-lg-7 offset-xl-1 col-md-10 bg-white box-shadow-quadruple-large border-radius-6px p-50px lg-p-35px md-p-30px xs-p-20px"
                 data-anime='{"translateY":[30,0],"opacity":[0,1],"duration":600,"delay":300,"staggervalue":300,"easing":"easeOutQuad"}'>

                <h5 class="alt-font fw-700 text-dark-gray mb-30px"><?php esc_html_e( 'Send us a message', 'holyfamily' ); ?></h5>

                <?php
                // Show success message if form was submitted
                if ( isset( $_GET['contact'] ) && $_GET['contact'] === 'success' ) : ?>
                <div class="alert bg-gradient-emerald-blue-emerald-green text-white border-radius-4px p-20px mb-30px">
                    <?php esc_html_e( 'Thank you! Your message has been sent successfully.', 'holyfamily' ); ?>
                </div>
                <?php endif; ?>

                <?php if ( function_exists( 'wpcf7_contact_form' ) ) :
                    // Contact Form 7 integration
                    $cf7_id = get_field( 'contact_form_id' ) ?: get_theme_mod( 'holyfamily_cf7_id', '' );
                    if ( $cf7_id ) :
                        echo do_shortcode( '[contact-form-7 id="' . esc_attr( $cf7_id ) . '"]' );
                    endif;
                else : ?>
                <!-- Native fallback form -->
                <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="contact-form">
                    <input type="hidden" name="action" value="holyfamily_contact">
                    <?php wp_nonce_field( 'holyfamily_contact_nonce', 'nonce' ); ?>
                    <input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() . '?contact=success' ); ?>">

                    <div class="row gutter-extra-large">
                        <div class="col-md-6 mb-25px">
                            <label class="alt-font fw-600 text-dark-gray fs-15 mb-5px d-block" for="contact_name"><?php esc_html_e( 'Your name', 'holyfamily' ); ?> *</label>
                            <input type="text" id="contact_name" name="name" required
                                   class="form-control border-color-extra-medium-gray border-radius-4px"
                                   placeholder="<?php esc_attr_e( 'John Doe', 'holyfamily' ); ?>">
                        </div>
                        <div class="col-md-6 mb-25px">
                            <label class="alt-font fw-600 text-dark-gray fs-15 mb-5px d-block" for="contact_email"><?php esc_html_e( 'Email address', 'holyfamily' ); ?> *</label>
                            <input type="email" id="contact_email" name="email" required
                                   class="form-control border-color-extra-medium-gray border-radius-4px"
                                   placeholder="<?php esc_attr_e( 'john@example.com', 'holyfamily' ); ?>">
                        </div>
                        <div class="col-md-6 mb-25px">
                            <label class="alt-font fw-600 text-dark-gray fs-15 mb-5px d-block" for="contact_phone"><?php esc_html_e( 'Phone number', 'holyfamily' ); ?></label>
                            <input type="tel" id="contact_phone" name="phone"
                                   class="form-control border-color-extra-medium-gray border-radius-4px"
                                   placeholder="<?php esc_attr_e( '+1 (800) 123-4567', 'holyfamily' ); ?>">
                        </div>
                        <div class="col-md-6 mb-25px">
                            <label class="alt-font fw-600 text-dark-gray fs-15 mb-5px d-block" for="contact_subject"><?php esc_html_e( 'Subject', 'holyfamily' ); ?> *</label>
                            <input type="text" id="contact_subject" name="subject" required
                                   class="form-control border-color-extra-medium-gray border-radius-4px"
                                   placeholder="<?php esc_attr_e( 'How can we help?', 'holyfamily' ); ?>">
                        </div>
                        <div class="col-12 mb-30px">
                            <label class="alt-font fw-600 text-dark-gray fs-15 mb-5px d-block" for="contact_message"><?php esc_html_e( 'Message', 'holyfamily' ); ?> *</label>
                            <textarea id="contact_message" name="message" required rows="6"
                                      class="form-control border-color-extra-medium-gray border-radius-4px"
                                      placeholder="<?php esc_attr_e( 'Write your message here...', 'holyfamily' ); ?>"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit"
                                    class="btn btn-medium btn-gradient-emerald-blue-emerald-green btn-hover-animation-switch btn-round-edge btn-box-shadow">
                                <span>
                                    <span class="btn-text"><?php esc_html_e( 'Send message', 'holyfamily' ); ?></span>
                                    <span class="btn-icon"><i class="feather icon-feather-send"></i></span>
                                    <span class="btn-icon"><i class="feather icon-feather-send"></i></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php
// Display page content if any
if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        if ( get_the_content() ) :
?>
<section class="bg-very-light-gray">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php the_content(); ?>
            </div>
        </div>
    </div>
</section>
<?php
        endif;
    endwhile;
endif;
get_footer();
?>

