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
    <link rel="stylesheet" href="assets/css/gallery-elite.css" />

</head>

<body>
    <?php include 'header.php'; ?>

    <!--Page Header Start-->
    <!-- <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
        </div>
        <div class="container">
            <div class="page-header__inner">
                <h3>Gallery</h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="index.html">Home</a></li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>Gallery</li>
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




    <!-- Gallery Elite Start -->
    <section class="gallery-elite-section" style="margin-top: 150px;">
        <div class="container">

            <div class="section-title text-center sec-title-animation animation-style1">
                <div class="section-title__tagline-box">
                    <div class="section-title__tagline-shape"></div>
                    <div class="section-title__tagline-shape-2"></div>
                    <span class="section-title__tagline">GALLERY</span>
                </div>
                <h2 class="section-title__title title-animation">Explore Our Training &
                    <span>Innovation Gallery</span>

                </h2>
                <p>Hands-on training, live projects, workshops, internships, and student activities at VAct
                    Technologies..</p>
            </div>
            <div class="gallery-custom-grid">
                <?php
                $images = [
                    'assets/images/gallery1/gal1.png',
                    'assets/images/gallery1/gal2.png',
                    'assets/images/gallery1/gal3.png',
                    'assets/images/gallery1/gal4.png',
                    'assets/images/gallery1/gal5.png',
                    'assets/images/gallery1/gal6.png',
                    'assets/images/gallery1/gal7.png',
                    'assets/images/gallery1/gal8.png',
                    'assets/images/gallery1/gal9.png',
                    'assets/images/gallery1/gal10.png',
                    'assets/images/gallery1/gal11.png',
                    'assets/images/gallery1/gal12.png',
                    'assets/images/gallery1/gal13.png',
                    'assets/images/gallery1/gal14.png',
                    'assets/images/gallery1/gal15.png',
                    'assets/images/gallery1/gal16.png',
                
                ];
                
                foreach ($images as $img): ?>
                <div class="gallery-custom-grid-item">
                    <div class="gallery-card wow fadeInUp" data-wow-delay="100ms">
                        <img src="<?php echo $img; ?>" alt="Gallery Image">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- Gallery Elite End -->

     <!--Testimonials Two Start -->
        <section class="testimonial-two">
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


    <?php include 'footer.php'; ?>
</body>

</html>