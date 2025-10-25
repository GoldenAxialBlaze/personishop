<section id="contact" class="contact section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">Contact</span>
        <h2>Contact Us</h2>
        <p>Have questions or need help getting started? Our team is here to guide you every step of the way.</p>
    </div>
    <!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-stretch">
            <div class="col-lg-7 order-lg-1 order-2" data-aos="fade-right" data-aos-delay="200">
                <div class="contact-form-container">
                    <div class="form-intro">
                        <h2>Let's Start a Conversation</h2>
                        <p>
                            Whether you're setting up your first shop or managing multiple stores, we'd love to hear from you.
                            Send us a message and we'll respond as quickly as possible.
                        </p>
                    </div>


                    <form action="<?= BASE_URL . '/controllers/web/ContactUsController.php' ?>" method="POST" class="php-email-form contact-form">
                        <!-- Action Type -->
                        <input type="hidden" name="action" value="submit_contact">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-field">
                                    <input type="text" name="name" class="form-input" id="userName" placeholder="Your Name"
                                        required />
                                    <label for="userName" class="field-label">Name <span class="text-danger">*</span></label>

                                    <?php if ($nameError = Session::getFlash('nameError')): ?>
                                        <p class="text-danger  mt-1"><?= $nameError ?> </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-field">
                                    <input type="email" class="form-input" name="email" id="userEmail" placeholder="Your Email"
                                        required />
                                    <label for="userEmail" class="field-label">Email <span class="text-danger">*</span></label>

                                    <?php if ($emailError = Session::getFlash('emailError')): ?>
                                        <p class="text-danger  mt-1"><?= $emailError ?> </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-field">
                                    <input type="tel" class="form-input" name="phone" id="userPhone" placeholder="Your Phone" />
                                    <label for="userPhone" class="field-label">Phone <span class="text-danger">*</span></label>

                                    <?php if ($phoneError = Session::getFlash('phoneError')): ?>
                                        <p class="text-danger  mt-1"><?= $phoneError ?> </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-field">
                                    <input type="text" class="form-input" name="subject" id="messageSubject" placeholder="Subject"
                                        required />
                                    <label for="messageSubject" class="field-label">Subject <span class="text-danger">*</span></label>

                                    <?php if ($subjectError = Session::getFlash('subjectError')): ?>
                                        <p class="text-danger  mt-1"><?= $subjectError ?> </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-field message-field">
                            <textarea class="form-input message-input" name="message" id="userMessage" rows="5"
                                placeholder="Tell us how we can help" required=""></textarea>
                            <label for="userMessage" class="field-label">Message <span class="text-danger">*</span></label>

                            <?php if ($messageError = Session::getFlash('messageError')): ?>
                                <p class="text-danger  mt-1"><?= $messageError ?> </p>
                            <?php endif; ?>
                        </div>

                        <div class="my-3">
                            <?php if ($failMsg = Session::getFlash('fail')): ?>
                                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                    <?= $failMsg ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($successMsg = Session::getFlash('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                    <?= $successMsg ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="send-button">
                            Send Message
                            <span class="button-arrow">→</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5 order-lg-2 order-1" data-aos="fade-left" data-aos-delay="300">
                <div class="contact-sidebar">
                    <div class="contact-header">
                        <h3>Get in Touch</h3>
                        <p>Reach out to us anytime — we’re here to support your store’s growth and success.</p>
                    </div>

                    <div class="contact-methods">
                        <div class="contact-method" data-aos="fade-in" data-aos-delay="350">
                            <div class="contact-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="contact-details">
                                <span class="method-label">Address</span>
                                <p>892 Park Avenue, Manhattan<br />New York, NY 10075</p>
                            </div>
                        </div>

                        <div class="contact-method" data-aos="fade-in" data-aos-delay="400">
                            <div class="contact-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <span class="method-label">Email</span>
                                <p>support@personishop.com</p>
                            </div>
                        </div>

                        <div class="contact-method" data-aos="fade-in" data-aos-delay="450">
                            <div class="contact-icon">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="contact-details">
                                <span class="method-label">Phone</span>
                                <p>+1 (555) 789-2468</p>
                            </div>
                        </div>

                        <div class="contact-method" data-aos="fade-in" data-aos-delay="500">
                            <div class="contact-icon">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div class="contact-details">
                                <span class="method-label">Hours</span>
                                <p>Monday - Friday: 9AM - 6PM<br />Saturday: 10AM - 4PM</p>
                            </div>
                        </div>
                    </div>

                    <div class="connect-section" data-aos="fade-up" data-aos-delay="550">
                        <span class="connect-label">Connect with us</span>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>