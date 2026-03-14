<footer class="site-footer">
    <div class="container">
        <div class="site-footer__inner">

            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-footer__logo">
                <?php bloginfo( 'name' ); ?>
            </a>

            <nav class="site-footer__links" aria-label="Footer Navigation">
                <a href="<?php echo esc_url( home_url( '/work' ) ); ?>" class="site-footer__link">Work</a>
                <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="site-footer__link">About</a>
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="site-footer__link">Contact</a>
            </nav>

            <p class="site-footer__copy">
                &copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.
            </p>

        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
