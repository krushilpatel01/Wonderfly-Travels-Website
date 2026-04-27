<?php session_start();
error_reporting(0);
include('includes/config.php'); ?>
<!DOCTYPE HTML>
<html lang="en">

<head>
    <title>Wonderfly International Travels</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="shortcut icon" href="images/logo.png" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:ital,wght@0,400;0,700;1,400;1,600&display=swap"
        rel="stylesheet">
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="css/font-awesome.css" rel="stylesheet">
    <script src="js/jquery-1.12.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="css/home.css">

</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-inner">
            <div class="topbar-left">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2">
                    <path
                        d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013 7.18 2 2 0 014.11 5h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 12a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 19z" />
                </svg>
                <span>Call us:</span>
                <a href="tel:+919081006505">+91 90 8100 6505</a>
            </div>
            <div class="topbar-right">
                <a href="page.php?type=aboutus">About Us</a>
                <a href="enquiry.php">Enquiry</a>
                <a href="page.php?type=contact">Contact</a>
                <a href="admin/index.php">Admin Login</a>
            </div>
        </div>
    </div>

    <!-- HEADER -->
    <header class="main-header">
        <div class="header-inner">
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <img src="images/logo.png" alt="" srcset="">
                </div>
                <div class="logo-name">
                    Wonderfly
                    <span>International Travels</span>
                </div>
            </a>

            <ul class="main-nav" style="margin-bottom:0px !important;">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="package-list.php">Tour Packages</a></li>
                <li><a href="page.php?type=aboutus">About</a></li>
                <li><a href="page.php?type=contact">Contact</a></li>
                <li><a href="enquiry.php">Enquiry</a></li>
            </ul>

            <div class="header-cta">
                <a href="#" class="btn-outline" data-toggle="modal" data-target="#loginModal">Company Broucher</a>
                <a href="#" class="btn-primary" data-toggle="modal" data-target="#signupModal">Get In Touch</a>
            </div>

            <div class="hamburger" onclick="toggleMenu()">
                <span></span><span></span><span></span>
            </div>
        </div>

        <div class="mobile-menu" id="mobileMenu">
            <a href="index.php">Home</a>
            <a href="package-list.php">Tour Packages</a>
            <a href="page.php?type=aboutus">About</a>
            <a href="page.php?type=contact">Contact</a>
            <a href="enquiry.php">Enquiry</a>
            <div class="mobile-cta">
                <a href="#" class="btn-outline" style="font-size:13px;padding:9px 0; border-radius:50px;">Company
                    Broucher</a>
                <a href="#" class="btn-primary"
                    style="font-size:13px;padding:9px 0;text-align:center;border-radius:50px; color:white">Get In Touch</a>
            </div>
        </div>
    </header>

    <!-- Image Carousel -->
    <section class="hero-slider" id="heroSlider">

        <!-- SLIDES — image only, zero text content -->
        <div class="slide active">
            <div class="slide-bg"
                style="background-image:url('https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?q=80&w=1632&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
            </div>
            <div class="slide-fade"></div>
        </div>

        <div class="slide">
            <div class="slide-bg"
                style="background-image:url('https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=1800&q=90')">
            </div>
            <div class="slide-fade"></div>
        </div>

        <div class="slide">
            <div class="slide-bg"
                style="background-image:url('https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=1800&q=90')">
            </div>
            <div class="slide-fade"></div>
        </div>

        <div class="slide">
            <div class="slide-bg"
                style="background-image:url('https://images.unsplash.com/photo-1533130061792-64b345e4a833?w=1800&q=90')">
            </div>
            <div class="slide-fade"></div>
        </div>

        <div class="slide">
            <div class="slide-bg"
                style="background-image:url('https://images.unsplash.com/photo-1580649851649-992b28f56e98?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Ymh1dGFufGVufDB8fDB8fHww')">
            </div>
            <div class="slide-fade"></div>
        </div>

        <!-- PROGRESS BAR -->
        <div class="slide-progress" id="prog"></div>

        <!-- THUMBNAIL GALLERY STRIP -->
        <div class="thumb-strip">
            <div class="thumb-strip-inner">

                <div class="strip-controls">
                    <div class="strip-counter">
                        <strong id="slideNum">01</strong>/ 05
                    </div>
                    <div class="strip-arrows">
                        <button class="arr-btn" id="prevBtn">
                            <svg viewBox="0 0 24 24">
                                <path d="M19 12H5M12 5l-7 7 7 7" />
                            </svg>
                        </button>
                        <button class="arr-btn" id="nextBtn">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="thumb-list">

                    <div class="thumb active" onclick="go(0)">
                        <img src="https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?q=80&w=1632&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                            alt="Maldives" loading="lazy">
                        <div class="thumb-label">
                            <div class="thumb-city">Maldives</div>
                            <div class="thumb-ctry">India</div>
                        </div>
                        <div class="thumb-dot"></div>
                    </div>

                    <div class="thumb" onclick="go(1)">
                        <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&q=80" alt="Dubai"
                            loading="lazy">
                        <div class="thumb-label">
                            <div class="thumb-city">Dubai</div>
                            <div class="thumb-ctry">UAE</div>
                        </div>
                        <div class="thumb-dot"></div>
                    </div>

                    <div class="thumb" onclick="go(2)">
                        <img src="https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=400&q=80"
                            alt="Switzerland" loading="lazy">
                        <div class="thumb-label">
                            <div class="thumb-city">Switzerland</div>
                            <div class="thumb-ctry">Europe</div>
                        </div>
                        <div class="thumb-dot"></div>
                    </div>

                    <div class="thumb" onclick="go(3)">
                        <img src="https://images.unsplash.com/photo-1533130061792-64b345e4a833?w=400&q=80" alt="Bali"
                            loading="lazy">
                        <div class="thumb-label">
                            <div class="thumb-city">Bali</div>
                            <div class="thumb-ctry">Indonesia</div>
                        </div>
                        <div class="thumb-dot"></div>
                    </div>

                    <div class="thumb" onclick="go(4)">
                        <img src="https://images.unsplash.com/photo-1580649851649-992b28f56e98?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Ymh1dGFufGVufDB8fDB8fHww"
                            alt="Bhutan" loading="lazy">
                        <div class="thumb-label">
                            <div class="thumb-city">Bhutan</div>
                            <div class="thumb-ctry">South Asia</div>
                        </div>
                        <div class="thumb-dot"></div>
                    </div>

                </div>
            </div>
        </div>

    </section>

    <!-- HERO -->
    <section class="hero-section">
        <div class="hero-inner">
            <div class="hero-left">
                <div class="hero-badge">Trusted Travel Partner Since 2018</div>
                <h1 class="hero-title">
                    Discover the world<br>with <em>Wonderfly</em>
                </h1>
                <p class="hero-desc">
                    Handcrafted tour packages, seamless bookings, and unforgettable experiences — from exotic
                    international destinations to hidden domestic gems.
                </p>
                <div class="hero-actions">
                    <a href="package-list.php" class="btn-hero-primary">
                        Explore Packages
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="enquiry.php" class="btn-hero-secondary">
                        Plan My Trip
                    </a>
                </div>
                <div class="hero-trust">
                    <div class="trust-item"><span class="trust-dot"></span> Safe & Secure Booking</div>
                    <span class="trust-sep">|</span>
                    <div class="trust-item"><span class="trust-dot"></span> 24/7 Support</div>
                    <span class="trust-sep">|</span>
                    <div class="trust-item"><span class="trust-dot"></span> Best Price Guarantee</div>
                </div>
            </div>

            <div class="hero-img-wrap">
                <img src="images/3.jpg" alt="Travel" class="hero-img-main"
                    onerror="this.src='https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=900&q=80'">

                <div class="hero-float-card">
                    <div class="hfc-icon">🌏</div>
                    <div>
                        <div class="hfc-label">Destinations</div>
                        <div class="hfc-value">15+ Countries</div>
                    </div>
                </div>

                <div class="hero-float-card2">
                    <div class="hfc2-num">100+</div>
                    <div class="hfc2-label">Bookings Done</div>
                </div>
            </div>
        </div>
    </section>

    <!-- PACKAGES -->
    <section class="section">
        <div class="site-wrap">
            <div class="section-header-row">
                <div class="section-header" style="margin-bottom:0">
                    <span class="section-tag">Featured Packages</span>
                    <h2 class="section-title">Explore Our Best <em>Tour Deals</em></h2>
                    <p class="section-sub">From group adventures to family getaways — find the perfect package for you.
                    </p>
                </div>
                <a href="package-list.php" class="view-all-link">
                    View All
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="pkg-grid">
                <?php
                $sql = "SELECT * FROM tbltourpackages ORDER BY rand() LIMIT 6";
                $query = $dbh->prepare($sql);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                foreach ($results as $result) {
                    ?>
                    <div class="pkg-card">
                        <div class="pkg-img-wrap">
                            <img src="admin/pacakgeimages/<?php echo htmlentities($result->PackageImage); ?>"
                                alt="<?php echo htmlentities($result->PackageName); ?>"
                                onerror="this.src='https://images.unsplash.com/photo-1488085061387-422e29b40080?w=600&q=70'">
                            <span class="pkg-type"><?php echo htmlentities($result->PackageType); ?></span>
                            <span class="pkg-price-badge">₹<?php echo number_format($result->PackagePrice); ?></span>
                        </div>
                        <div class="pkg-body">
                            <p class="pkg-location">
                                <svg viewBox="0 0 24 24" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <?php echo htmlentities($result->PackageLocation); ?>
                            </p>
                            <h3 class="pkg-name"><?php echo htmlentities($result->PackageName); ?></h3>
                            <p class="pkg-features"><?php echo htmlentities($result->PackageFeatures); ?></p>
                            <div class="pkg-footer">
                                <div>
                                    <div class="pkg-price-label">Starting from</div>
                                    <div class="pkg-price-val">₹<?php echo number_format($result->PackagePrice); ?></div>
                                </div>
                                <a href="package-details.php?pkgid=<?php echo htmlentities($result->PackageId); ?>"
                                    class="btn-details">
                                    View Details
                                    <svg viewBox="0 0 24 24" stroke-width="2.5">
                                        <path d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="pkg-view-more">
                <a href="package-list.php" class="btn-view-more">
                    View All Packages
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="section section-bg">
        <div class="site-wrap">
            <div class="section-header center">
                <span class="section-tag">Why Choose Us</span>
                <h2 class="section-title">Travel with <em>confidence</em></h2>
                <p class="section-sub">We make every journey stress-free, memorable, and worth every penny.</p>
            </div>

            <div class="why-grid">
                <div class="why-card">
                    <div class="why-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                    </div>
                    <h4>Safe &amp; Secure</h4>
                    <p>All bookings are fully secured and encrypted. Travel with complete peace of mind knowing you're
                        protected end-to-end.</p>
                </div>
                <div class="why-card">
                    <div class="why-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 2" />
                        </svg>
                    </div>
                    <h4>24/7 Support</h4>
                    <p>Our dedicated support team is available around the clock — before, during, and after your trip.
                    </p>
                </div>
                <div class="why-card">
                    <div class="why-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                        </svg>
                    </div>
                    <h4>Expert Team</h4>
                    <p>Our travel experts craft personalised itineraries with years of destination knowledge and
                        industry experience.</p>
                </div>
                <div class="why-card">
                    <div class="why-icon">
                        <svg viewBox="0 0 24 24">
                            <line x1="12" y1="1" x2="12" y2="23" />
                            <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
                        </svg>
                    </div>
                    <h4>Best Price</h4>
                    <p>Get the best value for your money — transparent pricing with no hidden costs and exclusive deals.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- DESTINATIONS -->
    <section class="section">
        <div class="site-wrap">
            <div class="section-header-row">
                <div class="section-header" style="margin-bottom:0">
                    <span class="section-tag">Top Destinations</span>
                    <h2 class="section-title">Where do you want to <em>go?</em></h2>
                    <p class="section-sub">Our most-loved destinations — from European classics to Asian wonders.</p>
                </div>
                <a href="package-list.php" class="view-all-link">
                    All Destinations
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="dest-grid">
                <div class="dest-card">
                    <img src="https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?q=80&w=1632&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                        alt="Paris" loading="lazy">
                    <div class="dest-info">
                        <div class="dest-country">Maldives</div>
                        <div class="dest-city">India</div>
                        <span class="dest-tag">View Packages</span>
                    </div>
                </div>
                <div class="dest-card">
                    <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=600&q=80" alt="Dubai"
                        loading="lazy">
                    <div class="dest-info">
                        <div class="dest-country">UAE</div>
                        <div class="dest-city">Dubai</div>
                        <span class="dest-tag">View Packages</span>
                    </div>
                </div>
                <div class="dest-card">
                    <img src="https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=600&q=80" alt="Switzerland"
                        loading="lazy">
                    <div class="dest-info">
                        <div class="dest-country">Europe</div>
                        <div class="dest-city">Switzerland</div>
                        <span class="dest-tag">View Packages</span>
                    </div>
                </div>
                <div class="dest-card">
                    <img src="https://images.unsplash.com/photo-1533130061792-64b345e4a833?w=600&q=80" alt="Bali"
                        loading="lazy">
                    <div class="dest-info">
                        <div class="dest-country">Indonesia</div>
                        <div class="dest-city">Bali</div>
                        <span class="dest-tag">View Packages</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <div class="stats-section">
        <div class="site-wrap">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-num">800+</div>
                    <div class="stat-label">Enquiries Received</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">100+</div>
                    <div class="stat-label">Happy Travellers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">₹500+</div>
                    <div class="stat-label">Total Bookings</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">15+</div>
                    <div class="stat-label">Countries Covered</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ TESTIMONIALS ═══ -->
    <section class="section">
        <div class="site-wrap">
            <div class="section-header center">
                <span class="section-tag">Testimonials</span>
                <h2 class="section-title">What our <em>travellers</em> say</h2>
                <p class="section-sub">Real experiences from real people who explored the world with Wonderfly.</p>
            </div>
            <div class="testi-grid">

                <div class="testi-card">
                    <div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <div class="testi-quote-icon">"</div>
                    <p class="testi-text">The Switzerland and Paris package was an absolute dream. Every detail was
                        taken care of — from airport transfers to hotel. Wonderfly made it completely stress-free!</p>
                    <div class="testi-author">
                        <div class="testi-avatar">R</div>
                        <div>
                            <div class="testi-name">Ravi Mehta</div>
                            <div class="testi-trip">Travelled with family</div>
                            <span class="testi-package-tag">Swiss Paris Delight</span>
                        </div>
                    </div>
                </div>

                <div class="testi-card">
                    <div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <div class="testi-quote-icon">"</div>
                    <p class="testi-text">Dubai trip was amazing! The team handled everything perfectly. The hotel was
                        excellent and the itinerary was well-planned. Would definitely book again through Wonderfly.</p>
                    <div class="testi-author">
                        <div class="testi-avatar">P</div>
                        <div>
                            <div class="testi-name">Priya Sharma</div>
                            <div class="testi-trip">Couple's getaway</div>
                            <span class="testi-package-tag">Short Trip To Dubai</span>
                        </div>
                    </div>
                </div>

                <div class="testi-card">
                    <div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <div class="testi-quote-icon">"</div>
                    <p class="testi-text">Bhutan was on my bucket list for years. The team at Wonderfly arranged a
                        beautiful itinerary — Thimphu, Paro, Punakha — all perfectly timed. Simply unforgettable.</p>
                    <div class="testi-author">
                        <div class="testi-avatar">A</div>
                        <div>
                            <div class="testi-name">Ankit Patel</div>
                            <div class="testi-trip">Solo adventure</div>
                            <span class="testi-package-tag">Bhutan Holidays</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ═══ PHOTO GALLERY ═══ -->
    <section class="section section-bg">
        <div class="site-wrap">
            <div class="section-header center" style="margin-bottom:40px">
                <span class="section-tag">Travel Gallery</span>
                <h2 class="section-title">Moments from our <em>journeys</em></h2>
                <p class="section-sub">A glimpse into the beautiful experiences our travellers have lived.</p>
            </div>

            <div class="gallery-grid" id="galleryGrid">
                <div class="gallery-item tall" onclick="openLightbox(0)">
                    <img src="https://plus.unsplash.com/premium_photo-1687653079484-12a596ddf7a9?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8dHJpcHN8ZW58MHx8MHx8fDA%3D"
                        alt="Mountains" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" style="display:none" />
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item" onclick="openLightbox(1)">
                    <img src="https://images.unsplash.com/photo-1518950957614-73ac0a001408?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8dHJpcHN8ZW58MHx8MHx8fDA%3D"
                        alt="India temple" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item" onclick="openLightbox(2)">
                    <img src="https://plus.unsplash.com/premium_photo-1683306661472-d7bd9497c82a?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8dHJpcHN8ZW58MHx8MHx8fDA%3D"
                        alt="Beach" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item" onclick="openLightbox(3)">
                    <img src="https://plus.unsplash.com/premium_photo-1683306661472-d7bd9497c82a?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8dHJpcHN8ZW58MHx8MHx8fDA%3D"
                        alt="Alps" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item wide" onclick="openLightbox(4)">
                    <img src="https://images.unsplash.com/photo-1613192762322-412d46d6c21c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fHRyaXBzfGVufDB8fDB8fHww"
                        alt="Landscape" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item" onclick="openLightbox(5)">
                    <img src="https://plus.unsplash.com/premium_photo-1663088923485-58685ba14d5f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MzN8fHRyaXBzfGVufDB8fDB8fHww"
                        alt="Bhutan" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item" onclick="openLightbox(6)">
                    <img src="https://images.unsplash.com/photo-1694362503888-1efce914de94?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8ODB8fHRyaXBzfGVufDB8fDB8fHww"
                        alt="Travellers" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item" onclick="openLightbox(7)">
                    <img src="https://images.unsplash.com/photo-1643503614677-52f4b89adba6?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTY2fHx0cmlwc3xlbnwwfHwwfHx8MA%3D%3D"
                        alt="Travellers" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item" onclick="openLightbox(8)">
                    <img src="https://plus.unsplash.com/premium_photo-1661964149725-fbf14eabd38c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjIwfHx0cmlwc3xlbnwwfHwwfHx8MA%3D%3D"
                        alt="Travellers" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
                <div class="gallery-item" onclick="openLightbox(9)">
                    <img src="https://images.unsplash.com/photo-1676374904140-1b756e953ca6?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjMyfHx0cmlwc3xlbnwwfHwwfHx8MA%3D%3D"
                        alt="Travellers" loading="lazy">
                    <div class="gallery-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                        </svg></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox" onclick="closeLightboxOutside(event)">
        <button class="lb-close" onclick="closeLightbox()">&#215;</button>
        <button class="lb-nav lb-prev" onclick="lbNav(-1)">&#8592;</button>
        <img id="lbImg" src="" alt="">
        <button class="lb-nav lb-next" onclick="lbNav(1)">&#8594;</button>
    </div>

    <!-- ═══ INSTAGRAM FEED ═══ -->
    <section class="section insta-section">
        <div class="site-wrap">
            <div class="insta-header">
                <div>
                    <span class="section-tag">Instagram</span>
                    <h2 class="section-title" style="margin-bottom:0">Follow our <em>adventures</em></h2>
                </div>
                <a href="https://www.instagram.com/wonderflytravels/" target="_blank" class="insta-handle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="2" y="2" width="20" height="20" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                    </svg>
                    @wonderflytravels
                </a>
            </div>

            <div class="insta-grid">
                <div class="insta-item">
                    <img src="https://images.unsplash.com/photo-1530549387789-4c1017266635?w=400&q=80" alt=""
                        loading="lazy">
                    <div class="insta-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="#fff" stroke="none" />
                        </svg></div>
                </div>
                <div class="insta-item">
                    <img src="https://images.unsplash.com/photo-1676374904140-1b756e953ca6?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjMyfHx0cmlwc3xlbnwwfHwwfHx8MA%3D%3D"
                        alt="" loading="lazy">
                    <div class="insta-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="#fff" stroke="none" />
                        </svg></div>
                </div>
                <div class="insta-item">
                    <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=400&q=80" alt=""
                        loading="lazy">
                    <div class="insta-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="#fff" stroke="none" />
                        </svg></div>
                </div>
                <div class="insta-item">
                    <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&q=80" alt=""
                        loading="lazy">
                    <div class="insta-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="#fff" stroke="none" />
                        </svg></div>
                </div>
                <div class="insta-item">
                    <img src="https://images.unsplash.com/photo-1533130061792-64b345e4a833?w=400&q=80" alt=""
                        loading="lazy">
                    <div class="insta-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="#fff" stroke="none" />
                        </svg></div>
                </div>
                <div class="insta-item">
                    <img src="https://images.unsplash.com/photo-1501854140801-50d01698950b?w=400&q=80" alt=""
                        loading="lazy">
                    <div class="insta-overlay"><svg viewBox="0 0 24 24" stroke-width="2">
                            <rect x="2" y="2" width="20" height="20" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="#fff" stroke="none" />
                        </svg></div>
                </div>
            </div>

            <div class="insta-follow-strip">
                <a href="https://www.instagram.com/wonderflytravels/" target="_blank" class="btn-insta">
                    <svg viewBox="0 0 24 24" stroke-width="2">
                        <rect x="2" y="2" width="20" height="20" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="1" fill="#fff" stroke="none" />
                    </svg>
                    Follow us on Instagram
                </a>
            </div>
        </div>
    </section>

    <!-- ═══ CONTACT FORM ═══ -->
    <section class="section contact-section">
        <div class="site-wrap">
            <div class="contact-grid">
                <div>
                    <span class="section-tag">Get In Touch</span>
                    <h2 class="contact-info-title">Plan your next <em>trip</em> with us</h2>
                    <p class="contact-info-desc">Fill in the form and our travel experts will get back to you within 24
                        hours with a custom itinerary and best price.</p>

                    <div class="contact-details">
                        <div class="cd-item">
                            <div class="cd-icon">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013 7.18 2 2 0 014.11 5h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 12a16 16 0 006 6z" />
                                </svg>
                            </div>
                            <div>
                                <div class="cd-label">Phone</div>
                                <div class="cd-value"><a href="tel:+919081006505">+91 90 8100 6505</a></div>
                            </div>
                        </div>
                        <div class="cd-item">
                            <div class="cd-icon">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                    <polyline points="22,6 12,13 2,6" />
                                </svg>
                            </div>
                            <div>
                                <div class="cd-label">Email</div>
                                <div class="cd-value"><a
                                        href="mailto:info@wonderflytravels.com">info@wonderflytravels.com</a></div>
                            </div>
                        </div>
                        <div class="cd-item">
                            <div class="cd-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </div>
                            <div>
                                <div class="cd-label">Location</div>
                                <div class="cd-value">Gujarat, India</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-form-card">
                    <form id="contactForm" action="enquiry.php" method="POST" onsubmit="handleFormSubmit(event)">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="cf_name">Your Name *</label>
                                <input type="text" id="cf_name" name="Name" placeholder="Ravi Mehta" required>
                            </div>
                            <div class="form-group">
                                <label for="cf_phone">Phone Number *</label>
                                <input type="tel" id="cf_phone" name="MobileNumber" placeholder="+91 98765 43210"
                                    required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="cf_email">Email Address</label>
                            <input type="email" id="cf_email" name="EmailId" placeholder="you@example.com">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="cf_dest">Destination</label>
                                <select id="cf_dest" name="Destination">
                                    <option value="">Select destination</option>
                                    <option>Paris &amp; Switzerland</option>
                                    <option>Dubai</option>
                                    <option>Bhutan</option>
                                    <option>Bali</option>
                                    <option>Sikkim / North East</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="cf_travel">Travel Date</label>
                                <input type="date" id="cf_travel" name="TravelDate">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="cf_msg">Message / Requirements</label>
                            <textarea id="cf_msg" name="Message"
                                placeholder="Tell us about your trip — group size, budget, preferences..."></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Send My Enquiry →</button>
                        <div class="form-success" id="formSuccess">
                            ✅ Thank you! We'll get back to you within 24 hours.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ CTA BAND ═══ -->
    <div class="cta-section">
        <div class="site-wrap">
            <div class="cta-inner">
                <div class="cta-tag">Ready to travel?</div>
                <h2 class="cta-title">Your dream trip is just<br><em>one click away</em></h2>
                <p class="cta-sub">Join 1,900+ happy travellers who trusted Wonderfly to craft their perfect journey.
                    Let's start planning yours today.</p>
                <div class="cta-buttons">
                    <a href="package-list.php" class="btn-cta-white">
                        Browse All Packages
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="tel:+919081006505" class="btn-cta-outline">
                        Call Us Now
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- == footer start == -->
    <footer class="main-footer">
        <div class="site-wrap">
            <div class="footer-grid">
                <div>
                    <a href="index.php" class="logo" style="margin-bottom:0">
                        <div class="logo-icon"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8">
                                <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                            </svg></div>
                        <div class="logo-name" style="color:#fff">Wonderfly<span>International Travels</span></div>
                    </a>
                    <p class="footer-brand-desc">Your trusted travel partner for domestic and international tours.
                        Crafting memories, one journey at a time.</p>
                </div>

                <div class="footer-col">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="package-list.php">Tour Packages</a></li>
                        <li><a href="page.php?type=aboutus">About Us</a></li>
                        <li><a href="enquiry.php">Enquiry</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h5>Legal</h5>
                    <ul>
                        <li><a href="page.php?type=privacy">Privacy Policy</a></li>
                        <li><a href="page.php?type=terms">Terms of Use</a></li>
                        <li><a href="page.php?type=contact">Contact Us</a></li>
                        <li><a href="admin/index.php">Admin Login</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h5>Contact</h5>
                    <div class="footer-contact-item">
                        <svg viewBox="0 0 24 24" stroke-width="2">
                            <path
                                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013 7.18 2 2 0 014.11 5h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 12a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 19z" />
                        </svg>
                        <span><a href="tel:+919081006505">+91 90 8100 6505</a></span>
                    </div>
                    <div class="footer-contact-item">
                        <svg viewBox="0 0 24 24" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                        <span>Send us an <a href="enquiry.php">Enquiry</a></span>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Wonderfly International Travels. All Rights Reserved.</p>
                <div class="footer-socials">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Twitter">t</a>
                    <a href="#" title="Instagram">in</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            var m = document.getElementById('mobileMenu');
            m.classList.toggle('open');
        }

        /* ── LIGHTBOX ── */
        var lbImages = [];
        var lbCurrent = 0;
        (function () {
            var items = document.querySelectorAll('#galleryGrid .gallery-item img');
            items.forEach(function (img) { lbImages.push(img.src); });
        })();
        function openLightbox(idx) {
            lbCurrent = idx;
            document.getElementById('lbImg').src = lbImages[idx];
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        }
        function closeLightboxOutside(e) {
            if (e.target === document.getElementById('lightbox')) closeLightbox();
        }
        function lbNav(dir) {
            lbCurrent = (lbCurrent + dir + lbImages.length) % lbImages.length;
            document.getElementById('lbImg').src = lbImages[lbCurrent];
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') lbNav(-1);
            if (e.key === 'ArrowRight') lbNav(1);
        });

        /* ── CONTACT FORM ── */
        function handleFormSubmit(e) {
            e.preventDefault();
            var btn = document.querySelector('.btn-submit');
            btn.textContent = 'Sending...';
            btn.disabled = true;
            setTimeout(function () {
                document.getElementById('contactForm').style.display = 'none';
                document.getElementById('formSuccess').style.display = 'block';
            }, 1200);
        }
    </script>

    <script>
        const img = new Image();
        img.src = 'images/logo.png';

        img.onload = function () {
            const canvas = document.createElement('canvas');
            canvas.width = 64;
            canvas.height = 64;

            const ctx = canvas.getContext('2d');

            // White background
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // Draw logo
            ctx.drawImage(img, 0, 0, 64, 64);

            const link = document.createElement('link');
            link.rel = 'icon';
            link.href = canvas.toDataURL('image/png');

            document.head.appendChild(link);
        };
    </script>

    <!-- script for Top Main Image Carousel -->
    <script>
        var TOTAL = 5, cur = 0, DELAY = 5500, timer;
        var slides = document.querySelectorAll('.slide');
        var thumbs = document.querySelectorAll('.thumb');
        var numEl = document.getElementById('slideNum');
        var prog = document.getElementById('prog');

        function pad(n) { return n < 10 ? '0' + n : '' + n; }

        function resetProg() {
            prog.classList.remove('run');
            prog.style.transition = 'none';
            prog.style.width = '0%';
            void prog.offsetWidth;
        }

        function go(idx) {
            slides[cur].classList.remove('active');
            thumbs[cur].classList.remove('active');
            cur = (idx + TOTAL) % TOTAL;
            slides[cur].classList.add('active');
            thumbs[cur].classList.add('active');
            numEl.textContent = pad(cur + 1);
            resetProg();
            prog.classList.add('run');
            clearInterval(timer);
            timer = setInterval(function () { go(cur + 1); }, DELAY);
        }

        document.getElementById('nextBtn').onclick = function () { go(cur + 1); };
        document.getElementById('prevBtn').onclick = function () { go(cur - 1); };

        document.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowRight') go(cur + 1);
            if (e.key === 'ArrowLeft') go(cur - 1);
        });

        resetProg();
        prog.classList.add('run');
        timer = setInterval(function () { go(cur + 1); }, DELAY);

        function toggleNav() {
            document.getElementById('mobNav').classList.toggle('open');
        }
    </script>


</body>

</html>