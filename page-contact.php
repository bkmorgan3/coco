<?php
/**
 * Template Name: Contact Page
 */
get_header(); ?>

<section class="contact-page">
    <div class="container">

        <div class="contact-page__header reveal">
            <h1>Get A Quote</h1>
            <p class="contact-page__sub">For any inquiries please email &mdash; or fill out the form below and I&rsquo;ll be in touch.</p>
        </div>

        <?php if ( isset( $_GET['contact'] ) && $_GET['contact'] === 'success' ) : ?>
            <div class="contact-form__message contact-form__message--success reveal">
                <p>Thanks! Your message has been sent &mdash; I&rsquo;ll be in touch soon.</p>
            </div>
        <?php elseif ( isset( $_GET['contact'] ) && $_GET['contact'] === 'error' ) : ?>
            <div class="contact-form__message contact-form__message--error reveal">
                <p>Something went wrong. Please try again or email <a href="mailto:corinne.pulsinelle@gmail.com">corinne.pulsinelle@gmail.com</a>.</p>
            </div>
        <?php endif; ?>

        <form class="contact-form reveal reveal-delay-1"
              method="post"
              action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

            <?php wp_nonce_field( 'coconella_contact', 'coconella_contact_nonce' ); ?>
            <input type="hidden" name="action" value="coconella_contact_form">

            <!-- ── Name ── -->
            <div class="form-group">
                <label class="form-label">Name <span class="req">(required)</span></label>
                <div class="form-row">
                    <div class="form-subgroup">
                        <input type="text" name="first_name" placeholder="First Name" required
                               value="<?php echo esc_attr( $_POST['first_name'] ?? '' ); ?>">
                        <span class="form-sublabel">First Name</span>
                    </div>
                    <div class="form-subgroup">
                        <input type="text" name="last_name" placeholder="Last Name" required
                               value="<?php echo esc_attr( $_POST['last_name'] ?? '' ); ?>">
                        <span class="form-sublabel">Last Name</span>
                    </div>
                </div>
            </div>

            <!-- ── Email ── -->
            <div class="form-group">
                <label for="email" class="form-label">Email Address <span class="req">(required)</span></label>
                <input type="email" id="email" name="email" required
                       value="<?php echo esc_attr( $_POST['email'] ?? '' ); ?>">
            </div>

            <!-- ── Phone ── -->
            <div class="form-group">
                <label for="phone" class="form-label">Phone <span class="req">(required)</span></label>
                <input type="tel" id="phone" name="phone" required
                       value="<?php echo esc_attr( $_POST['phone'] ?? '' ); ?>">
            </div>

            <!-- ── Subject ── -->
            <div class="form-group">
                <label for="subject" class="form-label">Subject <span class="req">(required)</span></label>
                <input type="text" id="subject" name="subject" required
                       value="<?php echo esc_attr( $_POST['subject'] ?? '' ); ?>">
            </div>

            <!-- ── Describe Your Project ── -->
            <div class="form-group">
                <label for="message" class="form-label">Describe Your Project <span class="req">(required)</span></label>
                <textarea id="message" name="message" required
                          placeholder="Please provide details about your request - the more the better!"><?php echo esc_textarea( $_POST['message'] ?? '' ); ?></textarea>
            </div>

            <!-- ── Service Type ── -->
            <fieldset class="form-fieldset">
                <legend class="form-label">What Type of Service Do You Need? <span class="req">(required)</span></legend>
                <div class="radio-list">
                    <label class="radio-item">
                        <input type="radio" name="service_type" value="Murals" required>
                        <span>Murals</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="service_type" value="Graphics">
                        <span>Graphics</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="service_type" value="Other">
                        <span>Other</span>
                    </label>
                </div>
            </fieldset>

            <!-- ── Mural Size ── -->
            <fieldset class="form-fieldset">
                <legend class="form-label">If You&rsquo;re Looking for a Mural, What is The Approximate Size of The Longest Dimension? <span class="req">(required)</span></legend>
                <div class="radio-list">
                    <label class="radio-item">
                        <input type="radio" name="mural_size" value="0-10 feet" required>
                        <span>0&prime; &ndash; 10&prime; feet</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="mural_size" value="10-20 feet">
                        <span>10&prime; &ndash; 20&prime; feet</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="mural_size" value="20 feet & up">
                        <span>20&prime; feet &amp; up</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="mural_size" value="Not Sure">
                        <span>Not Sure</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="mural_size" value="Not Applicable">
                        <span>Not Applicable</span>
                    </label>
                </div>
            </fieldset>

            <!-- ── Project For ── -->
            <fieldset class="form-fieldset">
                <legend class="form-label">What is Your Project For? <span class="req">(required)</span></legend>
                <div class="radio-list">
                    <label class="radio-item">
                        <input type="radio" name="project_for" value="Business" required>
                        <span>Business</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="project_for" value="Individual">
                        <span>Individual</span>
                    </label>
                </div>
            </fieldset>

            <!-- ── Deadline ── -->
            <fieldset class="form-fieldset">
                <legend class="form-label">Does Your Project Have a Deadline? <span class="req">(required)</span></legend>
                <div class="radio-list">
                    <label class="radio-item">
                        <input type="radio" name="has_deadline" value="Yes" required>
                        <span>Yes</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="has_deadline" value="No">
                        <span>No</span>
                    </label>
                </div>
            </fieldset>

            <!-- ── Budget ── -->
            <div class="form-group">
                <label for="budget" class="form-label">What is Your Budget? <span class="req">(required)</span></label>
                <p class="form-hint">If unsure, please provide a range</p>
                <textarea id="budget" name="budget" required><?php echo esc_textarea( $_POST['budget'] ?? '' ); ?></textarea>
            </div>

            <!-- ── How Did You Hear ── -->
            <div class="form-group">
                <label for="referral" class="form-label">How Did You Hear About Me? <span class="req">(required)</span></label>
                <select id="referral" name="referral" required>
                    <option value="" disabled selected>Select an option</option>
                    <option value="Instagram">Instagram</option>
                    <option value="TikTok">TikTok</option>
                    <option value="Google">Google</option>
                    <option value="Yelp">Yelp</option>
                    <option value="LinkedIn">LinkedIn</option>
                    <option value="Word of mouth">Word of mouth</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <!-- ── Submit ── -->
            <div class="form-group">
                <button type="submit" class="btn btn--outline-black contact-form__submit">Submit</button>
            </div>

        </form>

        <p class="contact-page__email-note">For any inquiries please <a href="mailto:corinne.pulsinelle@gmail.com">email</a>.</p>

    </div>
</section>

<?php get_footer(); ?>