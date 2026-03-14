<?php get_header(); ?>

<div class="archive-header">
    Archive Project
    <div class="container">
        <h1 class="reveal">Work</h1>

        <!-- Category Filters -->
        <?php
        $categories = get_terms( [
            'taxonomy'   => 'project_category',
            'hide_empty' => true,
        ] );
        if ( $categories && ! is_wp_error( $categories ) ) :
        ?>
        <div class="archive-filters" id="archive-filters">
            <button class="filter-btn active" data-filter="*">All</button>
            <?php foreach ( $categories as $cat ) : ?>
                <button class="filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>">
                    <?php echo esc_html( $cat->name ); ?>
                </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
    </div>
</div>

<div class="container">
    PROJECTS
    <div class="archive-grid" id="archive-grid">
        <?php if ( have_posts() ) : $i = 0; while ( have_posts() ) : the_post(); $i++; ?>
            <?php
            $cats = get_the_terms( get_the_ID(), 'project_category' );
            $cat_slugs = $cats && ! is_wp_error( $cats )
                ? implode( ' ', wp_list_pluck( $cats, 'slug' ) )
                : '';
            ?>
            <article class="project-card reveal"
                     data-category="<?php echo esc_attr( $cat_slugs ); ?>"
                     style="transition-delay: <?php echo ( $i % 3 ) * 0.1; ?>s">
                <a href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'project-thumb', [
                            'class' => 'project-card__image',
                        ] ); ?>
                    <?php else : ?>
                        <div class="project-card__image" style="background:#e8e8e8;width:100%;height:100%;"></div>
                    <?php endif; ?>
                    <div class="project-card__overlay">
                        <div class="project-card__info">
                            <h2 class="project-card__title"><?php the_title(); ?></h2>
                            <?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
                                <p class="project-card__category">
                                    <?php echo esc_html( implode( ', ', wp_list_pluck( $cats, 'name' ) ) ); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </article>
        <?php endwhile; else : ?>
            <p>No projects found here.</p>
        <?php endif; wp_reset_postdata(); ?>
    </div>
</div>

<?php get_footer(); ?>
