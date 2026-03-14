<?php get_header(); ?>

<div class="about-page-hero section">
    <div class="container">
        <div class="about-page-hero__inner">
            <div class="about-page-hero__text">
                <h1 class="reveal"><?php the_title(); ?></h1>
                <div class="reveal reveal-delay-1" style="margin-top: var(--space-md);">
                    <?php
                    if ( $bio = get_field( 'about_page_bio' ) ) {
                        echo wp_kses_post( $bio );
                    } else {
                        the_content();
                    }
                    ?>
                </div>

                <?php if ( have_rows( 'skills' ) ) : ?>
                    <div style="margin-top: var(--space-lg);" class="reveal reveal-delay-2">
                        <p style="font-size: var(--text-sm); text-transform: uppercase; letter-spacing: 0.1em; opacity: 0.5; margin-bottom: var(--space-sm);">
                            Skills
                        </p>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                            <?php while ( have_rows( 'skills' ) ) : the_row(); ?>
                                <span class="project-hero__tag">
                                    <?php echo esc_html( get_sub_field( 'skill_name' ) ); ?>
                                </span>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="margin-top: var(--space-lg);" class="reveal reveal-delay-3">
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"
                       class="btn btn--outline-black">Work With Mee</a>
                </div>
            </div>

            <div class="about-page-hero__image reveal reveal-delay-1">
                <?php if ( $img = get_field( 'about_page_image' ) ) : ?>
                    <img src="<?php echo esc_url( $img['sizes']['about-portrait'] ?? $img['url'] ); ?>"
                         alt="<?php echo esc_attr( $img['alt'] ); ?>">
                <?php elseif ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'about-portrait' ); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
