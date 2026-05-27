<?php get_header(); ?>

<!-- =============================================
     HERO
     ============================================= -->
<!-- <section style="border: 3px solid purple;" class="hero">
    <div class="container">
        <div style="border: 2px dotted red;" class="hero__content">
            <div style="border: 1px solid red;" class="hero__text">
                <h1 class="hero__title reveal">
                   Hero Thingy
                </h1>
            </div>

            <div class="hero__image-collage reveal reveal-delay-1" style="border: 5px solid green;">
                <?php if ( $main_img = get_field( 'hero_image_main' ) ) : ?>
                    <div class="hero-image-container">
                        <img src="<?php echo esc_url( $main_img['sizes']['project-feature'] ?? $main_img['url'] ); ?>"
                             alt="<?php echo esc_attr( $main_img['alt'] ); ?>"
                             loading="eager">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section> -->

<section class="hero">
    <div class="hero__bg-image">
        <?php if ( $main_img = get_field( 'hero_image_main' ) ) : ?>
            <img src="<?php echo esc_url( $main_img['sizes']['project-feature'] ?? $main_img['url'] ); ?>"
                 alt="<?php echo esc_attr( $main_img['alt'] ); ?>"
                 loading="eager">
        <?php endif; ?>
    </div>

    <div class="container">
        <div class="hero__content">
            <div class="hero__text">
               <?php if ( $logo = get_field( 'hero_logo' ) ) : ?>
    <img class="hero__logo reveal"
         src="<?php echo esc_url( $logo['url'] ); ?>"
         alt="<?php echo esc_attr( $logo['alt'] ); ?>">
<?php else : ?>
    <h1 class="hero__title reveal">Hero Thingy</h1>
<?php endif; ?>
                <?php if ( $subtext = get_field( 'hero_subtext' ) ) : ?>
                    <p class="hero__subtitle reveal reveal-delay-1"><?php echo esc_html( $subtext ); ?></p>
                <?php endif; ?>
                <!-- <a href="<?php echo esc_url( home_url( '/work' ) ); ?>"
                   class="btn btn--outline-white reveal reveal-delay-2">
                    <?php echo esc_html( get_field( 'hero_cta_label' ) ?: 'View Work' ); ?>
                </a> -->
            </div>
        </div>
    </div>
</section>


<!-- =============================================
     PORTFOLIO GRID
     ============================================= -->
<section class="portfolio-section section">
    <div class="container">
        <div class="portfolio-section__header reveal">
            <h2>Highlights</h2>
            <a href="<?php echo esc_url( home_url( '/work' ) ); ?>"
               class="btn btn--outline-black">View All Work</a>
        </div>

        <?php
        $featured_projects = coconella_get_featured_projects( 5 );
        if ( $featured_projects->have_posts() ) :
        ?>
        <div class="portfolio-grid">
            <?php $i = 0; while ( $featured_projects->have_posts() ) : $featured_projects->the_post(); $i++; ?>
                <article style="border: 1px solid black;" class="project-card <?php echo $i === 1 ? 'portfolio-grid__featured' : ''; ?> reveal"
                         data-delay="<?php echo min( $i, 3 ); ?>">
                    <a href="<?php the_permalink(); ?>">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'project-thumb', [
                                'class' => 'project-card__image',
                                'alt'   => get_the_title(),
                            ] ); ?>
                        <?php else : ?>
                            <div class="project-card__image" style="background:#e8e8e8;width:100%;height:100%;"></div>
                        <?php endif; ?>
                        <div class="project-card__overlay">
                            <div class="project-card__info">
                                <h3 class="project-card__title"><?php the_title(); ?></h3>
                                <?php
                                $cats = get_the_terms( get_the_ID(), 'project_category' );
                                if ( $cats && ! is_wp_error( $cats ) ) :
                                ?>
                                    <p class="project-card__category">
                                        <?php echo esc_html( implode( ', ', wp_list_pluck( $cats, 'name' ) ) ); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <?php endif; ?>
    </div>
</section>


<!-- =============================================
     ABOUT STRIP
     ============================================= -->
<section class="about-section">
    <div class="container">
        <div class="about-section__inner">
            <div class="about-section__text reveal">
                <h2><?php echo esc_html( get_field( 'about_heading' ) ?: 'About Coco' ); ?></h2>
                <div><?php echo wp_kses_post( get_field( 'about_text' ) ); ?></div>
                <a href="<?php echo esc_url( home_url( '/about' ) ); ?>"
                   class="btn btn--outline-white" style="margin-top:2rem;">
                    More About Me
                </a>
            </div>
            <div class="about-section__image reveal reveal-delay-1">
                <?php if ( $about_img = get_field( 'about_image' ) ) : ?>
                    <img src="<?php echo esc_url( $about_img['sizes']['about-portrait'] ?? $about_img['url'] ); ?>"
                         alt="<?php echo esc_attr( $about_img['alt'] ); ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Scallop bottom edge -->
    <div class="about-section__scallop">
        <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,60 C60,60 60,0 120,0 C180,0 180,60 240,60 C300,60 300,0 360,0 C420,0 420,60 480,60 C540,60 540,0 600,0 C660,0 660,60 720,60 C780,60 780,0 840,0 C900,0 900,60 960,60 C1020,60 1020,0 1080,0 C1140,0 1140,60 1200,60 C1260,60 1260,0 1320,0 C1380,0 1380,60 1440,60 Z"
                  fill="#ffffff"/>
        </svg>
    </div>
</section>


<!-- =============================================
     CLIENT MARQUEE
     ============================================= -->
<?php if ( have_rows( 'marquee_items' ) ) : ?>
<div class="marquee-section">
    <div class="marquee-track">
        <?php
        // Output twice for seamless loop
        for ( $pass = 0; $pass < 2; $pass++ ) :
            while ( have_rows( 'marquee_items' ) ) : the_row();
                $label = get_sub_field( 'label' );
                if ( $label ) :
        ?>
                <span class="marquee-item"><?php echo esc_html( $label ); ?></span>
                <span class="marquee-item" aria-hidden="true">&mdash;</span>
        <?php
                endif;
            endwhile;
        endfor;
        ?>
    </div>
</div>
<?php endif; ?>


<!-- =============================================
     TESTIMONIAL
     ============================================= -->
<?php if ( $quote = get_field( 'testimonial_quote' ) ) : ?>
<section class="testimonial-section section">
    <div class="container">
        <blockquote class="reveal">
            &ldquo;<?php echo esc_html( $quote ); ?>&rdquo;
        </blockquote>
        <?php if ( $author = get_field( 'testimonial_author' ) ) : ?>
            <cite class="reveal reveal-delay-1">&mdash; <?php echo esc_html( $author ); ?></cite>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>


<!-- =============================================
     CTA / CONTACT
     ============================================= -->
<section class="cta-section section">
    <div class="container">
        <div class="cta-bubble reveal">
            <p><?php echo esc_html( get_field( 'cta_text' ) ?: 'Inspired by my work? Want to book a call or have questions?' ); ?></p>
        </div>
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"
           class="btn btn--outline-black reveal reveal-delay-1">
            Get In Touch
        </a>
    </div>
</section>


<?php get_footer(); ?>
