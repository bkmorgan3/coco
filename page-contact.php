<?php get_header(); ?>

<div class="contact-page">
    <div class="container">
        <div style="max-width: 720px;">
            <h1 class="reveal"><?php the_title(); ?></h1>
            <?php if ( $intro = get_the_content() ) : ?>
                <div style="margin-top: var(--space-md); margin-bottom: var(--space-lg);" class="reveal reveal-delay-1">
                    <?php the_content(); ?>
                </div>
            <?php else : ?>
                <p style="margin-top: var(--space-md); margin-bottom: var(--space-lg); opacity: 0.6;" class="reveal reveal-delay-1">
                    Have a project in mind? Let's talk.
                </p>
            <?php endif; ?>

            <form class="contact-form reveal reveal-delay-2" id="contact-form" novalidate>
                <?php wp_nonce_field( 'coconella_nonce', 'contact_nonce' ); ?>

                <div class="form-group">
                    <label for="contact-name">Your Name</label>
                    <input type="text" id="contact-name" name="name"
                           placeholder="Jane Smith" required autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="contact-email">Email Address</label>
                    <input type="email" id="contact-email" name="email"
                           placeholder="jane@example.com" required autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="contact-subject">Subject</label>
                    <input type="text" id="contact-subject" name="subject"
                           placeholder="Project inquiry, collaboration...">
                </div>

                <div class="form-group">
                    <label for="contact-message">Message</label>
                    <textarea id="contact-message" name="message"
                              placeholder="Tell me about your project..." required></textarea>
                </div>

                <div id="form-status" style="display:none; margin-bottom: var(--space-sm); padding: 0.75em 1em; border-radius: var(--radius-sm);"></div>

                <button type="submit" class="btn btn--filled-black" id="form-submit">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<?php get_footer(); ?>
