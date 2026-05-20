<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from dreamlayout.mnsithub.com/html/eduvers/main-html/course-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 13 May 2026 04:22:31 GMT -->

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VAct Technologies</title>
    <!-- favicons Icons -->
    <link rel="icon" type="image/png" href="assets/images/resources/favicon.png" />
    <link rel="apple-touch-icon" href="assets/images/resources/favicon.png" />
    <meta name="description" content="VAct Technologies - IT/Engineering Solutions and Embedded Services" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&amp;display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/custom-animate.css" />
    <link rel="stylesheet" href="assets/css/swiper.min.css" />
    <link rel="stylesheet" href="assets/css/font-awesome-all.css" />
    <link rel="stylesheet" href="assets/css/jarallax.css" />
    <link rel="stylesheet" href="assets/css/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/css/odometer.min.css" />
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/jquery-ui.css" />
    <link rel="stylesheet" href="assets/css/twentytwenty.css" />
    <link rel="stylesheet" href="assets/css/aos.css" />

    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />
    <link rel="stylesheet" href="assets/css/contact.css?v=2.0" />
</head>

<body>
    <?php include 'header.php'; ?>

    <!--Page Header Start-->
    <!-- <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
        </div>
        <div class="container">
            <div class="page-header__inner">
                <h3>Contact </h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="index.html">Home</a></li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>Contact </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="bubbleContainer">
            <div class="bubble-1"></div>
            <div class="bubble-2"></div>
            <div class="bubble-3"></div>
        </div>
    </section> -->
    <!--Page Header End-->

    <!--Contact Info Start-->
    <section class="contact-info-elite" style="margin-top: 120px;">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <div class="section-title__tagline-box">
                    <div class="section-title__tagline-shape"></div>
                    <div class="section-title__tagline-shape-2"></div>
                    <span class="section-title__tagline">Get In Touch</span>
                </div>
                <h2 class="section-title__title title-animation">We're always
                    <span>Here to Help You</span>
                </h2>
                <p>Reach out to us through any of this following ways</p>
            </div>

        </div>
    </section>
    <!--Contact Info End-->

    <!--Contact Page Start-->
    <section class="contact-page">
        <div class="container">
            <div class="contact-page__inner">

                <!-- Office Switcher Buttons -->
                <div class="office-switcher wow fadeInUp" data-wow-delay="100ms">
                    <button class="switcher-btn active" onclick="switchOffice('coimbatore', this)">Coimbatore
                        Office</button>
                    <button class="switcher-btn" onclick="switchOffice('chennai', this)">Chennai Office</button>
                </div>

                <!-- Office Address Above Map -->
                <div class="address-above-map wow fadeInUp" data-wow-delay="120ms" style="margin-top: 20px;">
                    <div class="detail-card">
                        <div class="detail-card__icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="detail-card__content">
                            <h4>Address</h4>
                            <p id="office-address">145 Saradha Mill Road, Sundarapuram Post, Coimbatore-641024</p>
                        </div>
                    </div>
                </div>

                <!-- Office Location Map -->
                <div class="contact-map-wrapper wow fadeInUp" data-wow-delay="150ms">
                    <iframe id="office-map"
                        src="https://maps.google.com/maps?q=VAct+Technologies+Pvt+Ltd,+145+Saradha+Mill+Road,+Coimbatore&t=&z=16&ie=UTF8&iwloc=&output=embed"
                        allowfullscreen></iframe>
                </div>

                <div class="row">
                    <!-- Left: Get in Touch with Us Form -->
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="200ms">
                        <div class="contact-form-card">
                            <h3 class="contact-form-card__title">Get in Touch with Us</h3>
                            <form id="contact-form" class="contact-form-card__form" action="#" method="POST">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="contact-form-card__input-box">
                                            <input type="text" name="name" placeholder="Input your name" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="contact-form-card__input-box">
                                            <input type="email" name="email" placeholder="Input your email" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="contact-form-card__input-box">
                                            <input type="text" name="subject" placeholder="Subject" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="contact-form-card__input-box">
                                            <textarea name="message" placeholder="Submit your message request"
                                                required></textarea>
                                        </div>
                                        <div class="text-left">
                                            <button type="submit" class="contact-form-card__submit-btn">Send
                                                message</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right: Contact Details -->
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="300ms">
                        <div class="contact-details-box">
                            <h3 class="contact-details-box__title">Contact Details</h3>
                            <p class="contact-details-box__subtext">Reach out to us directly for any technical
                                validation, software design, embedded systems training or industrial automation
                                inquiries.</p>

                            <div class="contact-details-grid">
                              

                                <!-- Mobile Card -->
                                <div class="detail-card">
                                    <div class="detail-card__icon">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>

                                    <div class="detail-card__content">
                                        <h4>Mobile</h4>
                                        <p id="office-phone">+91 96001 00882 <br> +91 78719 09590</p>
                                    </div>
                                </div>

                                <!-- Availability Card -->
                                <div class="detail-card">
                                    <div class="detail-card__icon">
                                        <i class="far fa-clock"></i>
                                    </div>
                                    <div class="detail-card__content">
                                        <h4>Availability</h4>
                                        <p>Daily 09 am - 05 pm</p>
                                    </div>
                                </div>

                                <!-- Email Card -->
                                <div class="detail-card">
                                    <div class="detail-card__icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="detail-card__content">
                                        <h4>Email</h4>
                                        <p id="office-email">info@vacttech.com</p>
                                    </div>
                                </div>

                                <!-- Website Card -->
                                <div class="detail-card">
                                    <div class="detail-card__icon">
                                        <i class="fas fa-globe"></i>
                                    </div>
                                    <div class="detail-card__content">
                                        <h4>Website</h4>
                                        <p><a href="https://www.vact-tech.com" target="_blank" style="color:inherit;">www.vact-tech.com</a></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Social Media Section -->
                            <div class="contact-socials">
                                <span class="contact-socials__title">Social Media:</span>
                                <div class="contact-socials__links">

                                    <a href="#" class="social-link" target="_blank" rel="noopener noreferrer">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>

                                    <a href="https://x.com/VActTechnology" class="social-link" target="_blank"
                                        rel="noopener noreferrer">
                                        <i class="fab fa-twitter"></i>
                                    </a>

                                    <a href="https://www.linkedin.com/company/vact-technologies/" class="social-link"
                                        target="_blank" rel="noopener noreferrer">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>

                                    <a href="https://www.instagram.com/vacttech/" class="social-link" target="_blank"
                                        rel="noopener noreferrer">
                                        <i class="fab fa-instagram"></i>
                                    </a>

                                    <a href="https://www.youtube.com/channel/UCcpRq9mlF7iP3GiZuZBO3sg"
                                        class="social-link" target="_blank" rel="noopener noreferrer">
                                        <i class="fab fa-youtube"></i>
                                    </a>

                                    <a href="https://t.me/vacttechnologycareers" class="social-link" target="_blank"
                                        rel="noopener noreferrer">
                                        <i class="fab fa-telegram-plane"></i>
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Contact Page End-->


    <!--Testimonials Two Start -->
    <section class="testimonial-two" style="margin-top: 50px;">
        <div class="container">
            <div class="section-title text-left sec-title-animation animation-style2">
                <div class="section-title__tagline-box">
                    <div class="section-title__tagline-shape"></div>
                    <div class="section-title__tagline-shape-2"></div>
                    <span class="section-title__tagline">Testimonial</span>
                </div>
                <h2 class="section-title__title title-animation">Trusted By Future
                    <br>Future <span>Embedded Engineers</span>.
                </h2>
            </div>
            <div class="testimonial-two__inner">
                <div class="testimonial-two__carousel owl-carousel owl-theme">
                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">The embedded systems training at VAct Technologies
                                    was very informative and practical. The real-time projects improved my technical
                                    skills and confidence.</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-img">
                                        <img src="assets/images/testimonial/testimonial-2-1.jpg" alt="">
                                    </div>
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">Santhosh Selvam</a></h3>
                                        <p>Embedded Systems Trainee</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->
                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">VAct Technologies provided excellent guidance
                                    throughout my internship. The trainers explained every concept clearly with
                                    hands-on experience.</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-img">
                                        <img src="assets/images/testimonial/testimonial-2-2.jpg" alt="">
                                    </div>
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">Mohan Ravi</a></h3>
                                        <p>Embedded Software Intern</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->
                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">The internship program helped me understand
                                    embedded systems and IoT applications in a practical way. The mentors were very
                                    supportive.</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-img">
                                        <img src="assets/images/testimonial/testimonial-2-3.jpg" alt="">
                                    </div>
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">Swathy</a></h3>
                                        <p>Embedded & IoT Intern</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->
                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">I gained valuable knowledge in firmware development
                                    and embedded technology during my internship. The training sessions were
                                    interactive and useful.</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-img">
                                        <img src="assets/images/testimonial/testimonial-2-4.jpg" alt="">
                                    </div>
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">Hema M</a></h3>
                                        <p>Embedded Systems Intern</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->
                </div>
            </div>
        </div>
    </section>
    <!--Testimonials Two End -->


    <script src="assets/js/jquery-latest.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jarallax.min.js"></script>
    <script src="assets/js/jquery.appear.min.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.validate.min.js"></script>
    <script src="assets/js/odometer.min.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/jquery-ui.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/marquee.min.js"></script>
    <script src="assets/js/jquery-sidebar-content.js"></script>
    <script src="assets/js/twentytwenty.js"></script>
    <script src="assets/js/jquery.event.move.js"></script>
    <script src="assets/js/aos.js"></script>

    <script src="assets/js/gsap/gsap.js"></script>
    <script src="assets/js/gsap/ScrollTrigger.js"></script>
    <script src="assets/js/gsap/SplitText.js"></script>

    <!-- template js -->
    <script src="assets/js/script.js"></script>

    <script>
        function switchOffice(location, btn) {
            const map = document.getElementById('office-map');
            const address = document.getElementById('office-address');
            const phone = document.getElementById('office-phone');
            const email = document.getElementById('office-email');
            const buttons = document.querySelectorAll('.switcher-btn');

            // Update buttons
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            if (location === 'coimbatore') {
                if (map) map.src = "https://maps.google.com/maps?q=VAct+Technologies+Pvt+Ltd,+145+Saradha+Mill+Road,+Coimbatore&t=&z=16&ie=UTF8&iwloc=&output=embed";
                if (address) address.innerHTML = "145 Saradha Mill Road, Sundarapuram Post, Coimbatore-641024";
                if (phone) phone.innerHTML = "+91 96001 00882 <br> +91 78719 09590";
                if (email) email.innerText = "info@vacttech.com";
            } else {
                if (map) map.src = "https://maps.google.com/maps?q=The+Hive+-+Flexible+Workspaces,+VR+Chennai&t=&z=16&ie=UTF8&iwloc=&output=embed";
                if (address) address.innerHTML = "The Hive L3 VR Chennai, Anna Nagar West,Chennai, Tamil Nadu-600040";
                if (phone) phone.innerHTML = "+91 96001 00882 <br> +91 78719 09590";
                if (email) email.innerText = "info@vacttech.com";
            }
        }
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>