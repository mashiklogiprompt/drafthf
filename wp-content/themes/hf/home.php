<?php
/**
 * Template Name: Holyfamily Nursing
 * Template Post Type: page
 *
 * A high-end startup portfolio-style homepage template for
 * Holy Family College of Nursing (hfconsg.com).
 *
 * @package HFCONTheme
 *
 */

get_header();
?>

<!-- ============================================================
     SECTION 1 — HERO
     Startup-style bold headline + dual CTA
     ============================================================ -->
<section class="cs-hero" aria-label="Hero">
    <div class="cs-hero__bg-shape" aria-hidden="true"></div>

    <div class="cs-container">
        <div class="cs-hero__inner">

            <!-- Left / Content Column -->
            <div class="cs-hero__content" data-cs-animate="fade-up">
                <span class="cs-eyebrow">Kerala's Premier Nursing Institution</span>

                <h1 class="cs-hero__headline">
                    Train with Purpose.<br>
                    <em>Heal with Excellence.</em>
                </h1>

                <p class="cs-hero__subheadline">
                    Holy Family College of Nursing prepares compassionate, globally competent nurses through
                    world-class clinical training, dedicated faculty, and a values-driven campus community
                    in the heart of Idukki, Kerala.
                </p>

                <div class="cs-hero__cta-group">
                    <a href="<?php echo esc_url( home_url( '/admission-details/' ) ); ?>"
                       class="cs-btn cs-btn--primary">
                        Apply Now &rarr;
                    </a>
                    <a href="<?php echo esc_url( home_url( '/departments/' ) ); ?>"
                       class="cs-btn cs-btn--ghost">
                        Explore Programs
                    </a>
                </div>

                <div class="cs-hero__trust-bar">
                    <span>🏥 INC Approved</span>
                    <span>🎓 Kerala University Affiliated</span>
                    <span>⭐ NAAC Accredited</span>
                </div>
            </div>

            <!-- Right / Visual Column -->
            <div class="cs-hero__visual" data-cs-animate="fade-left">
                <div class="cs-hero__image-frame">
                    <?php
                    // Use featured image of the page if set, else fallback
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'large', [
                            'class' => 'cs-hero__image',
                            'alt'   => esc_attr( get_the_title() ),
                        ] );
                    } else {
                        echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/hero-campus.jpg' ) . '"
                                   alt="Holy Family College of Nursing Campus"
                                   class="cs-hero__image"
                                   width="640" height="720" loading="eager">';
                    }
                    ?>
                    <!-- Floating badge cards -->
                    <div class="cs-hero__badge cs-hero__badge--top" aria-hidden="true">
                        <strong>25+</strong><span>Years of Excellence</span>
                    </div>
                    <div class="cs-hero__badge cs-hero__badge--bottom" aria-hidden="true">
                        <strong>100%</strong><span>Clinical Placement</span>
                    </div>
                </div>
            </div>

        </div><!-- .cs-hero__inner -->
    </div><!-- .cs-container -->
</section><!-- .cs-hero -->


<!-- ============================================================
     SECTION 2 — METRICS / COUNTERS
     4-column stats strip
     ============================================================ -->
<section class="cs-metrics" aria-label="Key Statistics">
    <div class="cs-container">
        <div class="cs-metrics__grid">

            <?php
            $stats = [
                [ 'value' => '98%',  'label' => 'Placement Rate',     'icon' => '📈' ],
                [ 'value' => '500+', 'label' => 'Total Enrollment',   'icon' => '🎓' ],
                [ 'value' => '1:8',  'label' => 'Faculty–Student Ratio','icon' => '👩‍🏫' ],
                [ 'value' => '25+',  'label' => 'Years Established',  'icon' => '🏛️' ],
            ];
            foreach ( $stats as $stat ) : ?>
                <div class="cs-metrics__item">
                    <span class="cs-metrics__icon" aria-hidden="true"><?php echo $stat['icon']; ?></span>
                    <strong class="cs-metrics__value cs-counter"><?php echo esc_html( $stat['value'] ); ?></strong>
                    <span class="cs-metrics__label"><?php echo esc_html( $stat['label'] ); ?></span>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section><!-- .cs-metrics -->


<!-- ============================================================
     SECTION 3 — ABOUT / VALUE PROPOSITION
     Two-column split: text + process steps (mirrors Site B's
     "Grow business / 3-step process" block)
     ============================================================ -->
<section class="cs-about" aria-label="About the College">
    <div class="cs-container">
        <div class="cs-about__inner">

            <!-- Left: Image / Visual accent -->
            <div class="cs-about__visual" data-cs-animate="fade-right">
                <div class="cs-about__image-wrap">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/about-students.jpg' ); ?>"
                         alt="HFCON Students in Clinical Training"
                         class="cs-about__image"
                         width="540" height="600"
                         loading="lazy">
                    <div class="cs-about__accent-card" aria-hidden="true">
                        <span class="cs-about__accent-number">20+</span>
                        <span class="cs-about__accent-text">Years Shaping<br>Compassionate Nurses</span>
                    </div>
                </div>
            </div>

            <!-- Right: Text + Steps -->
            <div class="cs-about__content" data-cs-animate="fade-left">
                <span class="cs-eyebrow">Who We Are</span>
                <h2 class="cs-section-title">
                    A Nursing Education Built<br>for the Real World.
                </h2>
                <p class="cs-about__lead">
                    Founded on the principles of care, faith, and scientific rigor, HFCON is not just
                    a college — it's a launchpad for the next generation of healthcare leaders across
                    India and abroad.
                </p>

                <div class="cs-about__steps">

                    <div class="cs-step">
                        <span class="cs-step__num">01</span>
                        <div class="cs-step__body">
                            <h3 class="cs-step__title">Theory Meets Bedside Practice</h3>
                            <p class="cs-step__desc">
                                Our curriculum integrates evidence-based academic theory with real clinical
                                hours at Holy Family Hospital and affiliated centres.
                            </p>
                        </div>
                    </div>

                    <div class="cs-step">
                        <span class="cs-step__num">02</span>
                        <div class="cs-step__body">
                            <h3 class="cs-step__title">Expert, Empathetic Faculty</h3>
                            <p class="cs-step__desc">
                                Every lecturer brings active clinical experience, ensuring students learn
                                not just what to do — but how and why it matters.
                            </p>
                        </div>
                    </div>

                    <div class="cs-step">
                        <span class="cs-step__num">03</span>
                        <div class="cs-step__body">
                            <h3 class="cs-step__title">Global Readiness, Local Roots</h3>
                            <p class="cs-step__desc">
                                Graduates of HFCON serve in hospitals across Kerala, the Gulf, the UK,
                                Canada, and Australia — our alumni network spans 4 continents.
                            </p>
                        </div>
                    </div>

                </div><!-- .cs-about__steps -->
            </div><!-- .cs-about__content -->

        </div><!-- .cs-about__inner -->
    </div><!-- .cs-container -->
</section><!-- .cs-about -->


<!-- ============================================================
     SECTION 4 — BENTO GRID: DEPARTMENTS / FLAGSHIP PROGRAMS
     Asymmetric grid — the "uncommon" design element
     ============================================================ -->
<section class="cs-bento" aria-label="Departments and Programs">
    <div class="cs-container">
        <div class="cs-bento__header">
            <span class="cs-eyebrow">What We Offer</span>
            <h2 class="cs-section-title">Explore Our<br>Specialisations</h2>
        </div>

        <div class="cs-bento__grid">

            <!-- Large card — Medical Surgical (span 2 cols) -->
            <article class="cs-bento__card cs-bento__card--large" style="--card-accent:#1a73e8;">
                <div class="cs-bento__card-icon" aria-hidden="true">🏥</div>
                <span class="cs-bento__card-tag">Core Department</span>
                <h3 class="cs-bento__card-title">Medical Surgical Nursing</h3>
                <p class="cs-bento__card-desc">
                    Master perioperative care, wound management, and complex patient monitoring across
                    medicine and surgery wards.
                </p>
                <a href="<?php echo esc_url( home_url( '/medical-surgical-nursing/' ) ); ?>"
                   class="cs-bento__card-link">Explore →</a>
            </article>

            <!-- Tall card — OBG -->
            <article class="cs-bento__card cs-bento__card--tall" style="--card-accent:#e8711a;">
                <div class="cs-bento__card-icon" aria-hidden="true">🤱</div>
                <span class="cs-bento__card-tag">Specialisation</span>
                <h3 class="cs-bento__card-title">OBG Nursing</h3>
                <p class="cs-bento__card-desc">
                    Obstetrical and gynaecological nursing with hands-on labour room and ante-natal
                    care exposure.
                </p>
                <a href="<?php echo esc_url( home_url( '/obg-nursing/' ) ); ?>"
                   class="cs-bento__card-link">Explore →</a>
            </article>

            <!-- Small card — Community Health -->
            <article class="cs-bento__card cs-bento__card--small" style="--card-accent:#1ae88a;">
                <div class="cs-bento__card-icon" aria-hidden="true">🌍</div>
                <span class="cs-bento__card-tag">Public Health</span>
                <h3 class="cs-bento__card-title">Community Health Nursing</h3>
                <p class="cs-bento__card-desc">
                    Field-based learning in primary healthcare, nutrition, and rural outreach.
                </p>
                <a href="<?php echo esc_url( home_url( '/community-health-nursing/' ) ); ?>"
                   class="cs-bento__card-link">Explore →</a>
            </article>

            <!-- Small card — Child Health -->
            <article class="cs-bento__card cs-bento__card--small" style="--card-accent:#e81a6a;">
                <div class="cs-bento__card-icon" aria-hidden="true">👶</div>
                <span class="cs-bento__card-tag">Paediatrics</span>
                <h3 class="cs-bento__card-title">Child Health Nursing</h3>
                <p class="cs-bento__card-desc">
                    Neonatal and paediatric care with PICU and NICU rotation opportunities.
                </p>
                <a href="<?php echo esc_url( home_url( '/child-health-nursing/' ) ); ?>"
                   class="cs-bento__card-link">Explore →</a>
            </article>

            <!-- Wide card — Mental Health -->
            <article class="cs-bento__card cs-bento__card--wide" style="--card-accent:#8b1ae8;">
                <div class="cs-bento__card-icon" aria-hidden="true">🧠</div>
                <span class="cs-bento__card-tag">Mental Wellness</span>
                <h3 class="cs-bento__card-title">Mental Health Nursing</h3>
                <p class="cs-bento__card-desc">
                    Psychiatric nursing training in therapeutic communication, de-escalation,
                    and community mental health — skills the world urgently needs.
                </p>
                <a href="<?php echo esc_url( home_url( '/mental-health-nursing/' ) ); ?>"
                   class="cs-bento__card-link">Explore →</a>
            </article>

        </div><!-- .cs-bento__grid -->
    </div><!-- .cs-container -->
</section><!-- .cs-bento -->


<!-- ============================================================
     SECTION 5 — TESTIMONIALS (Student & Alumni Stories)
     SaaS-style review slider (CSS-only tabs, no JS dependency)
     ============================================================ -->
<section class="cs-testimonials" aria-label="Student and Alumni Testimonials">
    <div class="cs-testimonials__bg-shape" aria-hidden="true"></div>
    <div class="cs-container">

        <div class="cs-testimonials__header">
            <span class="cs-eyebrow">Success Stories</span>
            <h2 class="cs-section-title">
                Nurses Who Started<br>Right Here.
            </h2>
            <p class="cs-testimonials__subtitle">
                Over two decades of compassionate graduates — here's what the HFCON journey created.
            </p>
        </div>

        <div class="cs-testimonials__grid">

            <?php
            /**
             * In production, replace these with ACF Repeater / CPT data.
             * For now, representative static testimonials are used.
             */
            $testimonials = [
                [
                    'quote'    => 'HFCON gave me the clinical confidence to handle high-pressure ICU situations from day one. My batch is placed across top hospitals in Dubai and Kerala.',
                    'name'     => 'Anju Thomas',
                    'role'     => 'ICU Nurse, Aster Medcity, Kochi',
                    'year'     => '2019 Graduate',
                    'initials' => 'AT',
                    'color'    => '#1a73e8',
                ],
                [
                    'quote'    => 'The faculty here treat you like a professional from the first year. The OBG and surgical wards at Holy Family Hospital are world-class training grounds.',
                    'name'     => 'Reena Mathew',
                    'role'     => 'Staff Nurse, NHS UK',
                    'year'     => '2017 Graduate',
                    'initials' => 'RM',
                    'color'    => '#e8711a',
                ],
                [
                    'quote'    => 'I came from a small village in Idukki with big dreams. HFCON mentorship and clinical exposure turned those dreams into a career in Canada.',
                    'name'     => 'Sijo Kuriakose',
                    'role'     => 'Registered Nurse, Toronto General Hospital',
                    'year'     => '2021 Graduate',
                    'initials' => 'SK',
                    'color'    => '#1ae88a',
                ],
            ];
            foreach ( $testimonials as $t ) : ?>

                <div class="cs-testimonial-card">
                    <div class="cs-testimonial-card__quote-mark" aria-hidden="true">&ldquo;</div>
                    <blockquote class="cs-testimonial-card__text">
                        <?php echo esc_html( $t['quote'] ); ?>
                    </blockquote>
                    <footer class="cs-testimonial-card__footer">
                        <div class="cs-testimonial-card__avatar"
                             style="--avatar-color:<?php echo esc_attr( $t['color'] ); ?>;"
                             aria-hidden="true">
                            <?php echo esc_html( $t['initials'] ); ?>
                        </div>
                        <div class="cs-testimonial-card__meta">
                            <strong><?php echo esc_html( $t['name'] ); ?></strong>
                            <span><?php echo esc_html( $t['role'] ); ?></span>
                            <span class="cs-testimonial-card__year"><?php echo esc_html( $t['year'] ); ?></span>
                        </div>
                    </footer>
                </div>

            <?php endforeach; ?>

        </div><!-- .cs-testimonials__grid -->
    </div><!-- .cs-container -->
</section><!-- .cs-testimonials -->


<!-- ============================================================
     SECTION 6 — AFFILIATIONS / TRUST LOGOS
     Mirrors Site B's "trusted companies" logo ticker
     ============================================================ -->
<section class="cs-affiliations" aria-label="Affiliations and Recognitions">
    <div class="cs-container">
        <p class="cs-affiliations__label">Recognised & Affiliated With</p>
        <div class="cs-affiliations__track" aria-hidden="true">
            <?php
            $affiliates = [
                'INC (Indian Nursing Council)',
                'Kerala University of Health Sciences',
                'NAAC',
                'Holy Family Hospital',
                'NMC (National Medical Commission)',
                'KNC (Kerala Nurses & Midwives Council)',
            ];
            // Duplicate for seamless CSS scroll loop
            $affiliates = array_merge( $affiliates, $affiliates );
            foreach ( $affiliates as $aff ) :
                echo '<span class="cs-affiliations__item">' . esc_html( $aff ) . '</span>';
            endforeach;
            ?>
        </div>
    </div>
</section><!-- .cs-affiliations -->


<!-- ============================================================
     SECTION 7 — LATEST NEWS & EVENTS (WP_Query)
     3-column editorial card layout
     ============================================================ -->
<section class="cs-news" aria-label="Latest News and Events">
    <div class="cs-container">

        <div class="cs-news__header">
            <div>
                <span class="cs-eyebrow">Stay Updated</span>
                <h2 class="cs-section-title">Campus Pulse</h2>
            </div>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"
               class="cs-btn cs-btn--ghost cs-news__all-link">
                View All →
            </a>
        </div>

        <div class="cs-news__grid">
            <?php
            $news_query = new WP_Query( [
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
            ] );

            if ( $news_query->have_posts() ) :
                while ( $news_query->have_posts() ) :
                    $news_query->the_post();
                    $categories = get_the_category();
                    $cat_name   = ! empty( $categories ) ? $categories[0]->name : 'Campus News';
                    ?>

                    <article class="cs-news-card">

                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="cs-news-card__image-link" tabindex="-1" aria-hidden="true">
                                <?php the_post_thumbnail( 'medium_large', [
                                    'class'   => 'cs-news-card__image',
                                    'loading' => 'lazy',
                                    'alt'     => esc_attr( get_the_title() ),
                                ] ); ?>
                            </a>
                        <?php else : ?>
                            <div class="cs-news-card__image-placeholder" aria-hidden="true">
                                <span>📰</span>
                            </div>
                        <?php endif; ?>

                        <div class="cs-news-card__body">
                            <div class="cs-news-card__meta">
                                <span class="cs-news-card__cat"><?php echo esc_html( $cat_name ); ?></span>
                                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"
                                      class="cs-news-card__date">
                                    <?php echo esc_html( get_the_date( 'j M Y' ) ); ?>
                                </time>
                            </div>
                            <h3 class="cs-news-card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <p class="cs-news-card__excerpt">
                                <?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?>
                            </p>
                            <a href="<?php the_permalink(); ?>" class="cs-news-card__readmore">
                                Read more →
                            </a>
                        </div>

                    </article>

                <?php endwhile;
                wp_reset_postdata();
            else : ?>
                <p class="cs-news__no-posts">
                    No announcements yet.
                    <?php if ( current_user_can( 'edit_posts' ) ) : ?>
                        <a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>">Add your first post →</a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div><!-- .cs-news__grid -->

    </div><!-- .cs-container -->
</section><!-- .cs-news -->


<!-- ============================================================
     SECTION 8 — FINAL CTA BANNER
     High-conversion minimal strip
     ============================================================ -->
<section class="cs-cta-banner" aria-label="Call to Action">
    <div class="cs-cta-banner__bg-shape" aria-hidden="true"></div>
    <div class="cs-container">
        <div class="cs-cta-banner__inner">

            <div class="cs-cta-banner__content">
                <span class="cs-eyebrow cs-eyebrow--light">Ready to Begin?</span>
                <h2 class="cs-cta-banner__headline">
                    Your Nursing Career<br>Starts at HFCON.
                </h2>
                <p class="cs-cta-banner__sub">
                    Admissions are open. Limited seats available for the B.Sc Nursing programme.
                    Apply before the deadline and take your first step toward a life of purpose.
                </p>
            </div>

            <div class="cs-cta-banner__actions">
                <a href="<?php echo esc_url( home_url( '/admission-details/' ) ); ?>"
                   class="cs-btn cs-btn--white cs-btn--lg">
                    Apply Now →
                </a>
                <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"
                   class="cs-btn cs-btn--outline-white cs-btn--lg">
                    Schedule a Campus Visit
                </a>
                <p class="cs-cta-banner__contact">
                    Call us: <a href="tel:+914862225857">04862-225857</a> &nbsp;|&nbsp;
                    <a href="tel:+919656190338">+91 96561 90338</a>
                </p>
            </div>

        </div>
    </div>
</section><!-- .cs-cta-banner -->


<!-- ============================================================
     INLINE CSS — Drop this into your theme's style.css instead
     Included here so the template is self-contained for review.
     ============================================================ -->
<style id="cs-template-styles">

/* ─── Design Tokens ─────────────────────────────────────────── */
:root {
    --cs-navy:       #0a1628;
    --cs-blue:       #1a4fd6;
    --cs-blue-light: #3b6ef8;
    --cs-accent:     #e8711a;
    --cs-white:      #ffffff;
    --cs-off-white:  #f7f8fc;
    --cs-text:       #1e2a3b;
    --cs-muted:      #6b7a99;
    --cs-border:     #e4e8f0;
    --cs-radius-sm:  8px;
    --cs-radius-md:  16px;
    --cs-radius-lg:  24px;
    --cs-shadow-sm:  0 2px 12px rgba(10,22,40,.08);
    --cs-shadow-md:  0 8px 32px rgba(10,22,40,.12);
    --cs-shadow-lg:  0 20px 60px rgba(10,22,40,.16);
    --cs-container:  1200px;
    --cs-gap:        2rem;

    /* Typography */
    --cs-font-display: 'Playfair Display', 'Georgia', serif;
    --cs-font-body:    'DM Sans', 'Helvetica Neue', sans-serif;
}

/* ─── Google Fonts (import at top of stylesheet ideally) ─────── */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@400;500;600;700&display=swap');

/* ─── Base Reset ─────────────────────────────────────────────── */
.cs-hero *,
.cs-metrics *,
.cs-about *,
.cs-bento *,
.cs-testimonials *,
.cs-affiliations *,
.cs-news *,
.cs-cta-banner * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body { font-family: var(--cs-font-body); color: var(--cs-text); }

/* ─── Container ──────────────────────────────────────────────── */
.cs-container {
    max-width: var(--cs-container);
    margin-inline: auto;
    padding-inline: 1.5rem;
}

/* ─── Typography Utilities ───────────────────────────────────── */
.cs-eyebrow {
    display: inline-block;
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--cs-blue);
    background: rgba(26,79,214,.08);
    padding: .35rem .85rem;
    border-radius: 100px;
    margin-bottom: 1rem;
}
.cs-eyebrow--light { color: rgba(255,255,255,.85); background: rgba(255,255,255,.15); }

.cs-section-title {
    font-family: var(--cs-font-display);
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 900;
    line-height: 1.15;
    color: var(--cs-navy);
}

/* ─── Buttons ────────────────────────────────────────────────── */
.cs-btn {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .85rem 1.75rem;
    border-radius: var(--cs-radius-sm);
    font-family: var(--cs-font-body);
    font-weight: 700;
    font-size: .9rem;
    text-decoration: none;
    transition: all .25s ease;
    cursor: pointer;
    border: 2px solid transparent;
}
.cs-btn--primary  { background: var(--cs-blue); color: var(--cs-white); }
.cs-btn--primary:hover { background: var(--cs-blue-light); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,79,214,.35); }
.cs-btn--ghost    { background: transparent; color: var(--cs-navy); border-color: var(--cs-border); }
.cs-btn--ghost:hover { border-color: var(--cs-blue); color: var(--cs-blue); }
.cs-btn--white    { background: var(--cs-white); color: var(--cs-navy); }
.cs-btn--white:hover { background: var(--cs-off-white); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.15); }
.cs-btn--outline-white { background: transparent; color: var(--cs-white); border-color: rgba(255,255,255,.5); }
.cs-btn--outline-white:hover { border-color: var(--cs-white); background: rgba(255,255,255,.1); }
.cs-btn--lg { padding: 1rem 2.25rem; font-size: 1rem; }

/* ═══════════════════════════════════════════════════════════════
   SECTION 1 — HERO
═══════════════════════════════════════════════════════════════ */
.cs-hero {
    position: relative;
    overflow: hidden;
    background: var(--cs-navy);
    padding: 7rem 0 5rem;
    min-height: 90vh;
    display: flex;
    align-items: center;
}

.cs-hero__bg-shape {
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 80% 60% at 70% 40%, rgba(26,79,214,.3) 0%, transparent 70%),
                radial-gradient(ellipse 50% 50% at 10% 80%, rgba(232,113,26,.15) 0%, transparent 60%);
    pointer-events: none;
}

.cs-hero__inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.cs-hero .cs-eyebrow { color: rgba(255,255,255,.8); background: rgba(255,255,255,.1); }

.cs-hero__headline {
    font-family: var(--cs-font-display);
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    line-height: 1.1;
    color: var(--cs-white);
    margin-bottom: 1.25rem;
}
.cs-hero__headline em { color: var(--cs-accent); font-style: normal; }

.cs-hero__subheadline {
    font-size: 1.05rem;
    line-height: 1.7;
    color: rgba(255,255,255,.75);
    max-width: 480px;
    margin-bottom: 2.25rem;
}

.cs-hero__cta-group { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 2rem; }

.cs-hero__trust-bar {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
    font-size: .8rem;
    color: rgba(255,255,255,.65);
    font-weight: 500;
}

/* Hero image */
.cs-hero__visual { position: relative; }
.cs-hero__image-frame { position: relative; border-radius: var(--cs-radius-lg); overflow: visible; }
.cs-hero__image {
    width: 100%;
    height: 560px;
    object-fit: cover;
    border-radius: var(--cs-radius-lg);
    box-shadow: var(--cs-shadow-lg);
    display: block;
}

.cs-hero__badge {
    position: absolute;
    display: flex;
    flex-direction: column;
    background: var(--cs-white);
    border-radius: var(--cs-radius-md);
    padding: 1rem 1.5rem;
    box-shadow: var(--cs-shadow-md);
    gap: .25rem;
}
.cs-hero__badge strong { font-size: 1.6rem; font-weight: 900; color: var(--cs-navy); line-height: 1; }
.cs-hero__badge span   { font-size: .72rem; color: var(--cs-muted); font-weight: 600; }
.cs-hero__badge--top   { top: -1.5rem; left: -2rem; }
.cs-hero__badge--bottom{ bottom: 2rem; right: -2rem; background: var(--cs-blue); }
.cs-hero__badge--bottom strong,
.cs-hero__badge--bottom span { color: var(--cs-white); }

/* ═══════════════════════════════════════════════════════════════
   SECTION 2 — METRICS
═══════════════════════════════════════════════════════════════ */
.cs-metrics {
    background: var(--cs-white);
    padding: 3.5rem 0;
    border-bottom: 1px solid var(--cs-border);
}

.cs-metrics__grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    background: var(--cs-border);
    border-radius: var(--cs-radius-md);
    overflow: hidden;
    box-shadow: var(--cs-shadow-sm);
}

.cs-metrics__item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: .4rem;
    padding: 2.5rem 1rem;
    background: var(--cs-white);
    transition: background .2s;
}
.cs-metrics__item:hover { background: var(--cs-off-white); }

.cs-metrics__icon { font-size: 1.75rem; }
.cs-metrics__value {
    font-family: var(--cs-font-display);
    font-size: 2.5rem;
    font-weight: 900;
    color: var(--cs-navy);
    line-height: 1;
}
.cs-metrics__label {
    font-size: .8rem;
    font-weight: 600;
    color: var(--cs-muted);
    text-transform: uppercase;
    letter-spacing: .08em;
}

/* ═══════════════════════════════════════════════════════════════
   SECTION 3 — ABOUT / STEPS
═══════════════════════════════════════════════════════════════ */
.cs-about { padding: 6rem 0; background: var(--cs-off-white); }

.cs-about__inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5rem;
    align-items: center;
}

.cs-about__image-wrap { position: relative; display: inline-block; }
.cs-about__image {
    width: 100%;
    border-radius: var(--cs-radius-lg);
    display: block;
    box-shadow: var(--cs-shadow-lg);
    object-fit: cover;
}

.cs-about__accent-card {
    position: absolute;
    bottom: -1.5rem;
    right: -1.5rem;
    background: var(--cs-blue);
    color: var(--cs-white);
    padding: 1.25rem 1.75rem;
    border-radius: var(--cs-radius-md);
    box-shadow: var(--cs-shadow-md);
    display: flex;
    flex-direction: column;
    gap: .15rem;
}
.cs-about__accent-number { font-size: 2rem; font-weight: 900; font-family: var(--cs-font-display); }
.cs-about__accent-text   { font-size: .72rem; font-weight: 600; opacity: .85; line-height: 1.35; }

.cs-about__lead { font-size: 1.05rem; line-height: 1.75; color: var(--cs-muted); margin-bottom: 2.5rem; margin-top: .75rem; }

.cs-about__steps { display: flex; flex-direction: column; gap: 1.5rem; }

.cs-step { display: flex; gap: 1.25rem; align-items: flex-start; }
.cs-step__num {
    flex-shrink: 0;
    width: 2.5rem;
    height: 2.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--cs-blue);
    color: var(--cs-white);
    font-weight: 900;
    font-size: .8rem;
}
.cs-step__title { font-size: 1rem; font-weight: 700; margin-bottom: .35rem; color: var(--cs-navy); }
.cs-step__desc  { font-size: .9rem; line-height: 1.65; color: var(--cs-muted); }

/* ═══════════════════════════════════════════════════════════════
   SECTION 4 — BENTO GRID
═══════════════════════════════════════════════════════════════ */
.cs-bento { padding: 6rem 0; background: var(--cs-white); }

.cs-bento__header {
    text-align: center;
    margin-bottom: 3rem;
}

.cs-bento__grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-template-rows: auto;
    gap: 1.25rem;
}

/* Card base */
.cs-bento__card {
    background: var(--cs-off-white);
    border-radius: var(--cs-radius-lg);
    padding: 2rem;
    display: flex;
    flex-direction: column;
    gap: .75rem;
    position: relative;
    overflow: hidden;
    transition: transform .3s ease, box-shadow .3s ease;
    border: 1px solid var(--cs-border);
}
.cs-bento__card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--card-accent, var(--cs-blue));
    border-radius: var(--cs-radius-lg) var(--cs-radius-lg) 0 0;
}
.cs-bento__card:hover {
    transform: translateY(-4px);
    box-shadow: var(--cs-shadow-md);
}

/* Grid placement */
.cs-bento__card--large { grid-column: span 2; }
.cs-bento__card--tall  { grid-row: span 2; }
.cs-bento__card--small { }
.cs-bento__card--wide  { grid-column: span 2; }

.cs-bento__card-icon { font-size: 2.25rem; }
.cs-bento__card-tag {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--card-accent, var(--cs-blue));
}
.cs-bento__card-title {
    font-family: var(--cs-font-display);
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--cs-navy);
}
.cs-bento__card-desc { font-size: .9rem; line-height: 1.65; color: var(--cs-muted); flex: 1; }
.cs-bento__card-link {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    font-size: .85rem;
    font-weight: 700;
    color: var(--card-accent, var(--cs-blue));
    text-decoration: none;
    margin-top: auto;
    transition: gap .2s;
}
.cs-bento__card-link:hover { gap: .6rem; }

/* ═══════════════════════════════════════════════════════════════
   SECTION 5 — TESTIMONIALS
═══════════════════════════════════════════════════════════════ */
.cs-testimonials {
    position: relative;
    overflow: hidden;
    background: var(--cs-navy);
    padding: 6rem 0;
}

.cs-testimonials__bg-shape {
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 60% 70% at 80% 50%, rgba(26,79,214,.2) 0%, transparent 70%);
    pointer-events: none;
}

.cs-testimonials__header {
    text-align: center;
    margin-bottom: 3.5rem;
    position: relative;
}
.cs-testimonials__header .cs-section-title { color: var(--cs-white); }
.cs-testimonials__subtitle { color: rgba(255,255,255,.65); max-width: 480px; margin: .75rem auto 0; }

.cs-testimonials__grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    position: relative;
}

.cs-testimonial-card {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: var(--cs-radius-lg);
    padding: 2.25rem;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
    backdrop-filter: blur(12px);
    transition: background .3s;
}
.cs-testimonial-card:hover { background: rgba(255,255,255,.1); }

.cs-testimonial-card__quote-mark {
    font-size: 4rem;
    line-height: 1;
    color: var(--cs-accent);
    font-family: var(--cs-font-display);
    opacity: .6;
}
.cs-testimonial-card__text {
    font-size: .95rem;
    line-height: 1.8;
    color: rgba(255,255,255,.85);
    flex: 1;
}
.cs-testimonial-card__footer { display: flex; align-items: center; gap: 1rem; margin-top: auto; }

.cs-testimonial-card__avatar {
    width: 3rem;
    height: 3rem;
    border-radius: 50%;
    background: var(--avatar-color, var(--cs-blue));
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    font-size: .85rem;
    color: var(--cs-white);
    flex-shrink: 0;
}
.cs-testimonial-card__meta { display: flex; flex-direction: column; gap: .15rem; }
.cs-testimonial-card__meta strong { font-size: .95rem; color: var(--cs-white); }
.cs-testimonial-card__meta span  { font-size: .8rem; color: rgba(255,255,255,.6); }
.cs-testimonial-card__year { font-size: .7rem !important; color: var(--cs-accent) !important; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; }

/* ═══════════════════════════════════════════════════════════════
   SECTION 6 — AFFILIATIONS TICKER
═══════════════════════════════════════════════════════════════ */
.cs-affiliations {
    background: var(--cs-white);
    padding: 2.5rem 0;
    border-top: 1px solid var(--cs-border);
    border-bottom: 1px solid var(--cs-border);
    overflow: hidden;
}
.cs-affiliations__label {
    text-align: center;
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--cs-muted);
    margin-bottom: 1.25rem;
}
.cs-affiliations__track {
    display: flex;
    gap: 3rem;
    animation: cs-ticker 28s linear infinite;
    width: max-content;
}
.cs-affiliations__item {
    flex-shrink: 0;
    font-size: .85rem;
    font-weight: 700;
    color: var(--cs-muted);
    padding: .5rem 1.5rem;
    border: 1px solid var(--cs-border);
    border-radius: 100px;
    white-space: nowrap;
}

@keyframes cs-ticker {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
}

/* ═══════════════════════════════════════════════════════════════
   SECTION 7 — NEWS
═══════════════════════════════════════════════════════════════ */
.cs-news { padding: 6rem 0; background: var(--cs-off-white); }

.cs-news__header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 2.5rem;
    gap: 1rem;
    flex-wrap: wrap;
}

.cs-news__grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

.cs-news-card {
    background: var(--cs-white);
    border-radius: var(--cs-radius-md);
    overflow: hidden;
    border: 1px solid var(--cs-border);
    display: flex;
    flex-direction: column;
    transition: transform .3s, box-shadow .3s;
}
.cs-news-card:hover { transform: translateY(-4px); box-shadow: var(--cs-shadow-md); }

.cs-news-card__image, .cs-news-card__image-link {
    display: block;
    width: 100%;
}
.cs-news-card__image { height: 200px; object-fit: cover; width: 100%; }

.cs-news-card__image-placeholder {
    height: 200px;
    background: linear-gradient(135deg, #e8edf8, #d0d8f0);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
}

.cs-news-card__body { padding: 1.5rem; display: flex; flex-direction: column; gap: .6rem; flex: 1; }

.cs-news-card__meta { display: flex; justify-content: space-between; align-items: center; }
.cs-news-card__cat {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--cs-blue);
    background: rgba(26,79,214,.08);
    padding: .2rem .65rem;
    border-radius: 100px;
}
.cs-news-card__date { font-size: .75rem; color: var(--cs-muted); }

.cs-news-card__title { font-family: var(--cs-font-display); font-size: 1.1rem; font-weight: 700; color: var(--cs-navy); line-height: 1.35; }
.cs-news-card__title a { text-decoration: none; color: inherit; }
.cs-news-card__title a:hover { color: var(--cs-blue); }

.cs-news-card__excerpt { font-size: .875rem; line-height: 1.65; color: var(--cs-muted); flex: 1; }

.cs-news-card__readmore {
    display: inline-flex;
    align-items: center;
    gap: .3rem;
    font-size: .8rem;
    font-weight: 700;
    color: var(--cs-blue);
    text-decoration: none;
    margin-top: .5rem;
    transition: gap .2s;
}
.cs-news-card__readmore:hover { gap: .55rem; }

.cs-news__no-posts { color: var(--cs-muted); grid-column: 1/-1; text-align: center; padding: 3rem; }

/* ═══════════════════════════════════════════════════════════════
   SECTION 8 — CTA BANNER
═══════════════════════════════════════════════════════════════ */
.cs-cta-banner {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, var(--cs-blue) 0%, #0d2d8a 100%);
    padding: 6rem 0;
}
.cs-cta-banner__bg-shape {
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 70% 90% at 90% 50%, rgba(232,113,26,.2) 0%, transparent 65%),
                radial-gradient(ellipse 50% 60% at 5% 10%, rgba(255,255,255,.08) 0%, transparent 60%);
    pointer-events: none;
}

.cs-cta-banner__inner {
    position: relative;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.cs-cta-banner__headline {
    font-family: var(--cs-font-display);
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 900;
    color: var(--cs-white);
    line-height: 1.15;
    margin-bottom: .75rem;
    margin-top: .5rem;
}
.cs-cta-banner__sub { font-size: 1rem; line-height: 1.7; color: rgba(255,255,255,.75); }

.cs-cta-banner__actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    align-items: flex-start;
}

.cs-cta-banner__contact { font-size: .85rem; color: rgba(255,255,255,.65); margin-top: .25rem; }
.cs-cta-banner__contact a { color: rgba(255,255,255,.85); text-decoration: none; }
.cs-cta-banner__contact a:hover { color: var(--cs-white); }

/* ═══════════════════════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════════════════════ */
@media (max-width: 1024px) {
    .cs-bento__grid { grid-template-columns: repeat(2, 1fr); }
    .cs-bento__card--large { grid-column: span 2; }
    .cs-bento__card--wide  { grid-column: span 2; }
    .cs-bento__card--tall  { grid-row: auto; }
}

@media (max-width: 768px) {
    .cs-hero          { padding: 5rem 0 4rem; min-height: auto; }
    .cs-hero__inner   { grid-template-columns: 1fr; gap: 2.5rem; }
    .cs-hero__visual  { order: -1; }
    .cs-hero__image   { height: 360px; }
    .cs-hero__badge   { display: none; }

    .cs-metrics__grid         { grid-template-columns: repeat(2, 1fr); }

    .cs-about__inner          { grid-template-columns: 1fr; }
    .cs-about__accent-card    { right: 1rem; bottom: -1rem; }

    .cs-bento__grid           { grid-template-columns: 1fr; }
    .cs-bento__card--large,
    .cs-bento__card--wide     { grid-column: span 1; }

    .cs-testimonials__grid    { grid-template-columns: 1fr; }
    .cs-news__grid            { grid-template-columns: 1fr; }

    .cs-cta-banner__inner     { grid-template-columns: 1fr; gap: 2.5rem; }
    .cs-cta-banner__actions   { align-items: stretch; }
    .cs-news__header          { flex-direction: column; align-items: flex-start; }
}

@media (max-width: 480px) {
    .cs-metrics__grid { grid-template-columns: 1fr 1fr; }
    .cs-hero__cta-group { flex-direction: column; }
    .cs-hero__trust-bar { flex-direction: column; gap: .6rem; }
}

</style>

<!-- ============================================================
     SCROLL ANIMATION JS (vanilla, no deps)
     Progressively enhances cards with fade-up on viewport enter
     ============================================================ -->
<script>
(function () {
    'use strict';
    if (!('IntersectionObserver' in window)) return;

    const els = document.querySelectorAll('[data-cs-animate]');
    els.forEach(function(el) {
        el.style.opacity  = '0';
        el.style.transform = 'translateY(24px)';
        el.style.transition = 'opacity .6s ease, transform .6s ease';
    });

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.style.opacity   = '1';
                entry.target.style.transform = 'none';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    els.forEach(function(el) { observer.observe(el); });

    // Basic counter animation
    document.querySelectorAll('.cs-counter').forEach(function(el) {
        var target = el.textContent;
        var num    = parseFloat(target.replace(/[^0-9.]/g, ''));
        if (isNaN(num) || num > 9999) return; // skip ratios / % > threshold
        var start     = 0;
        var duration  = 1800;
        var startTime = null;
        var suffix    = target.replace(/[0-9.]/g, '');

        function animate(ts) {
            if (!startTime) startTime = ts;
            var progress = Math.min((ts - startTime) / duration, 1);
            var ease     = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(ease * num) + suffix;
            if (progress < 1) requestAnimationFrame(animate);
        }

        var counterObs = new IntersectionObserver(function(entries) {
            if (entries[0].isIntersecting) {
                requestAnimationFrame(animate);
                counterObs.unobserve(el);
            }
        }, { threshold: 0.5 });
        counterObs.observe(el);
    });
}());
</script>

<?php get_footer(); ?>
