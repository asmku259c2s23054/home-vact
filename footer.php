<link rel="stylesheet" href="assets/css/footer.css">
<footer class="site-footer-two">
    <div class="site-footer-two__bg" style="background-image: url(assets/images/backgrounds/site-footer-two-bg.jpg);">
    </div>
    <div class="container">
        <div class="site-footer-two__inner">
            <div class="site-footer-two__top">
                <div class="row">
                    <div class="col-xl-5">
                        <div class="site-footer-two__top-left">
                            <div class="site-footer-two__logo-box">
                                <div class="site-footer-two__logo">
                                    <a href="https://eduvers-laravel.mnsithub.com/index"><img
                                            src="assets/images/resources/vact-logo.webp" alt=""></a>
                                </div>
                                <p class="site-footer-two__text-1">VAct Technologies is dedicated to delivering
                                    high-quality and innovative technology solutions for modern industries. The company
                                    specializes in customized software development, testing, and validation services. It
                                    works across domains such as automotive, mobile, embedded systems, and wireless
                                    applications. With experienced professionals and the latest technologies, VAct
                                    Technologies provides reliable and scalable solutions. The company focuses on
                                    customer satisfaction, quality service, and continuous innovation.</p>
                            </div>
                            <div class="site-footer-two__social-box">
                                <h3 class="site-footer-two__social-title" style="margin-left:-25px;">Follow Us</h3>
                                <div class="site-footer-two__social">
                                    <a href="https://www.facebook.com/VActTechnologies" target="_blank">
                                        <span class="fab fa-facebook-f"></span>
                                    </a>

                                    <a href="https://x.com/VActTechnology" target="_blank">
                                        <span class="fab fa-twitter"></span>
                                    </a>

                                    <a href="https://www.instagram.com/vacttech/" target="_blank">
                                        <span class="fab fa-instagram"></span>
                                    </a>

                                    <a href="https://www.linkedin.com/company/vact-technologies/" target="_blank">
                                        <span class="fab fa-linkedin"></span>
                                    </a>

                                    <a href="https://www.youtube.com/channel/UCcpRq9mlF7iP3GiZuZBO3sg" target="_blank">
                                        <span class="fab fa-youtube"></span>
                                    </a>

                                    <a href="https://t.me/vacttechnologycareers" target="_blank">
                                        <span class="fab fa-telegram-plane"></span>
                                    </a>

                                </div>
                            </div>
                            <!-- <p class="site-footer-two__copyright-text">Copyright@ 2026 <a href="#">Eduvers</a>
                                All
                                Rights
                                Reserved.</p> -->
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="site-footer-two__top-right">
                            <div class="site-footer-two__widget-box">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 wow fadeInUp" data-wow-delay="100ms">
                                        <div class="footer-widget-two__quick-links">
                                            <h4 class="footer-widget-two__title">Quick Links</h4>
                                            <ul class="footer-widget-two__quick-links-list list-unstyled">
                                                <li><a href="#">
                                                        <span class="fas fa-angle-right"></span>
                                                        About Us</a>
                                                </li>
                                                <li><a href="#">
                                                        <span class="fas fa-angle-right"></span> Our Products
                                                    </a></li>
                                                <li><a href="#">
                                                        <span class="fas fa-angle-right"></span>
                                                        Services</a></li>
                                                <li><a href="#"> <span class="fas fa-angle-right"></span>

                                                        Training</a>
                                                </li>
                                                <li><a href="#"> <span class="fas fa-angle-right"></span>
                                                        Contact Us</a></li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-xl-8 col-lg-8 col-md-8 wow fadeInUp" data-wow-delay="300ms">
                                        <div class="footer-widget-two__map-box">
                                            <h4 class="footer-widget-two__title">Our Offices</h4>
                                            <div class="footer-widget-two__map-switcher">
                                                <button onclick="switchFooterMap('cbe')" id="btn-cbe"
                                                    class="active">Coimbatore</button>
                                                <button onclick="switchFooterMap('chn')" id="btn-chn">Chennai</button>
                                            </div>
                                            <div class="footer-widget-two__map-frames">
                                                <div id="footer-map-cbe" class="footer-map-iframe">
                                                    <iframe
                                                        src="https://maps.google.com/maps?q=145%20Saradha%20Mill%20Road,%20Sundarapuram%20Post,%20Coimbatore%20-%20641024&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                                        width="100%" height="220" style="border:0; border-radius: 8px;"
                                                        allowfullscreen="" loading="lazy"></iframe>
                                                    <p
                                                        style="margin-top: 12px; color: #fff; font-size: 14px; line-height: 1.6;">
                                                        145 Saradha Mill Road, Sundarapuram Post, Coimbatore - 641024
                                                    </p>
                                                </div>

                                                <div id="footer-map-chn" class="footer-map-iframe"
                                                    style="display:none;">
                                                    <iframe
                                                        src="https://maps.google.com/maps?q=The%20Hive%20L3%20VR%20Chennai,%20Anna%20Nagar%20West,%20Chennai%20-%20600040&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                                        width="100%" height="220" style="border:0; border-radius: 8px;"
                                                        allowfullscreen="" loading="lazy"></iframe>
                                                    <p
                                                        style="margin-top: 12px; color: #fff; font-size: 14px; line-height: 1.6;">
                                                        The Hive L3 VR Chennai, Anna Nagar West, Chennai - 600040
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        function switchFooterMap(office) {
                                            document.getElementById('footer-map-cbe').style.display = 'none';
                                            document.getElementById('footer-map-chn').style.display = 'none';
                                            document.getElementById('btn-cbe').classList.remove('active');
                                            document.getElementById('btn-chn').classList.remove('active');

                                            document.getElementById('footer-map-' + office).style.display = 'block';
                                            document.getElementById('btn-' + office).classList.add('active');
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="site-footer-two__bottom">
        <div class="container">
            <ul class="list-unstyled site-footer-two__contact-info">
                <li>
                    <div class="site-footer-two__contact-info-icon">
                        <span class="fas fa-envelope"></span>
                    </div>
                    <div class="site-footer-two__contact-info-content">
                        <p>Email Address:</p>
                        <h5><a href="mailto:info@vacttech.com">info@vacttech.com</a></h5>
                    </div>
                </li>
                <li>
                    <div class="site-footer-two__contact-info-icon">
                        <span class="fas fa-phone"></span>
                    </div>
                    <div class="site-footer-two__contact-info-content">
                        <p>Phone Number:</p>
                        <h5><a href="tel:7871909590">+91 78719 09590</a></h5>
                    </div>
                </li>
                <li>
                    <div class="site-footer-two__contact-info-icon">
                        <span class="fas fa-calendar-alt"></span>
                    </div>
                    <div class="site-footer-two__contact-info-content">
                        <p>Working Time</p>
                        <h5>Mon - Fri 10:00 - 20:00</h5>
                    </div>
                </li>
                <li>
                    <div class="site-footer-two__contact-info-icon">
                        <span class="fas fa-globe"></span>
                    </div>
                    <div class="site-footer-two__contact-info-content">
                        <p>Website:</p>
                        <h5><a href="www.vacttech.com" target="_blank">www.vact-tech.com</a></h5>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <div class="site-footer-two__bottom-secondary">
        <div class="container">
            <div class="site-footer-two__bottom-inner">
                <p class="site-footer-two__copyright-text">Copyright@ 2026 <a href="#">VAct Technologies</a>. All Rights
                    Reserved.</p>
                <div class="site-footer-two__bottom-right">
                    <p>Designed by <a href="https://webxtechnosoft.com/">Wex TechnoSoft</a></p>

                </div>
            </div>
        </div>
    </div>
</footer>