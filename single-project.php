<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

<div class="project-hero">
    <div class="container">

        <!-- Meta tags -->
        <div class="project-hero__meta">
            <?php
            $cats = get_the_terms( get_the_ID(), 'project_category' );
            if ( $cats && ! is_wp_error( $cats ) ) :
                foreach ( $cats as $cat ) :
            ?>
                <span class="project-hero__tag"><?php echo esc_html( $cat->name ); ?></span>
            <?php endforeach; endif; ?>

            <?php if ( $year = get_field( 'project_year' ) ) : ?>
                <span class="project-hero__tag"><?php echo esc_html( $year ); ?></span>
            <?php endif; ?>
        </div>

        <h1 class="project-hero__title reveal"><?php the_title(); ?></h1>

        <?php if ( $subtitle = get_field( 'project_subtitle' ) ) : ?>
            <p style="font-size: var(--text-lg); max-width: 55ch; opacity: 0.6;" class="reveal reveal-delay-1">
                <?php echo esc_html( $subtitle ); ?>
            </p>
        <?php endif; ?>

        <!-- Cover image -->
        <?php if ( has_post_thumbnail() ) : ?>
            <div class="project-hero__cover reveal reveal-delay-2">
                <?php the_post_thumbnail( 'project-feature', [ 'alt' => get_the_title() ] ); ?>
            </div>
        <?php endif; ?>
    </div>
</div>


<!-- Body Content -->
<div class="project-body">
    <div class="container">
        <div class="project-body__grid">

            <!-- Main description -->
            <div class="project-body__description reveal">
                <?php the_content(); ?>
            </div>

            <!-- Sidebar details -->
            <aside class="reveal reveal-delay-1">
                <dl class="project-body__details">
                    <?php if ( $client = get_field( 'project_client' ) ) : ?>
                        <dt>Client</dt>
                        <dd><?php echo esc_html( $client ); ?></dd>
                    <?php endif; ?>

                    <?php if ( $year = get_field( 'project_year' ) ) : ?>
                        <dt>Year</dt>
                        <dd><?php echo esc_html( $year ); ?></dd>
                    <?php endif; ?>

                    <?php if ( $services = get_field( 'project_services' ) ) : ?>
                        <dt>Services</dt>
                        <dd><?php echo nl2br( esc_html( $services ) ); ?></dd>
                    <?php endif; ?>

                    <?php if ( $url = get_field( 'project_url' ) ) : ?>
                        <dt>Live Site</dt>
                        <dd>
                            <a href="<?php echo esc_url( $url ); ?>"
                               target="_blank" rel="noopener noreferrer"
                               class="btn btn--outline-black" style="margin-top:0.5rem;">
                                Visit Site &rarr;
                            </a>
                        </dd>
                    <?php endif; ?>
                </dl>
            </aside>
        </div>
    </div>
</div>


<!-- Gallery -->
<?php if ( $gallery = get_field( 'project_gallery' ) ) : ?>
<div class="project-gallery">
    <div class="container">
        <div class="project-gallery__grid">
            <?php foreach ( $gallery as $image ) : ?>
                <img src="<?php echo esc_url( $image['sizes']['project-gallery'] ?? $image['url'] ); ?>"
                     alt="<?php echo esc_attr( $image['alt'] ); ?>"
                     loading="lazy"
                     class="reveal">
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>


<!-- Next / Prev project nav -->
<nav class="container" style="padding-block: var(--space-xl); display:flex; justify-content:space-between; border-top: 1.5px solid var(--color-border);">
    <?php
    $prev = get_previous_post( false, '', 'project_category' );
    $next = get_next_post( false, '', 'project_category' );
    ?>
    <?php if ( $prev ) : ?>
        <a href="<?php echo esc_url( get_permalink( $prev ) ); ?>"
           class="btn btn--outline-black">&larr; <?php echo esc_html( get_the_title( $prev ) ); ?></a>
    <?php else : ?>
        <span></span>
    <?php endif; ?>
    <?php if ( $next ) : ?>
        <a href="<?php echo esc_url( get_permalink( $next ) ); ?>"
           class="btn btn--outline-black"><?php echo esc_html( get_the_title( $next ) ); ?> &rarr;</a>
    <?php endif; ?>
</nav>

<?php endwhile; ?>

<?php get_footer(); ?>
