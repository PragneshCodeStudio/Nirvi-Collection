<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <title>About Us | Nirvi Collection</title>

    <!-- header head -->
    <?php
	include_once 'includes/header-includes.php';
?>
    <!--close  header head -->

</head>

<body>
    <main class="main-wrapper">

        <div class="main-wrap">
            <!-- Header -->
            <?php
				include_once 'includes/header.php';
			?>
            <!--close Header -->

            <!--Content-->
            <div class="main-content">
                <section class="hero-banner-sec">
                    <div class="inner-sec">
                        <div class="hero-banner-inner-wrap">
                            <div class="img-wrapper">
                                <div class="img-wrap">
                                    <!-- Here we have to set 2 images, 
                    4:1 ratio image for desktop and 
                    3:4 ratio image for mobile -->
                                    <img src="images/banner5.jpg" alt="banner5" />
                                </div>
                            </div>
                            <div class="container">
                                <div class="sec-head center">
                                    <h1 class="title">About Us</h1>
                                    <p class="text-md">
                                        Welcome to Nirvi Collection <br />
                                        where elegance meets style!.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="aboutUs-sec">
                    <div class="container">
                        <div class="inner-wrap">
                            <div class="border-box info-img-row">
                                <div class="info-col">
                                    <div class="sec-head center">
                                        <h2 class="title">Nirvi Collection</h2>
                                        <p class="text-md">Where Trend Meets Grace</p>
                                    </div>
                                    <p>
                                        At Nirvi Collection, we believe that fashion is not just
                                        about clothing, it’s about expressing your personality
                                        with confidence and grace. Our brand is dedicated to
                                        bringing you trendy, modern, and elegant women’s wear that
                                        blends comfort with sophistication.
                                    </p>

                                    <p>
                                        Every piece in our collection is thoughtfully designed,
                                        keeping in mind the latest trends, high-quality fabrics,
                                        and the unique charm every woman carries. Whether it’s for
                                        a casual day out, a festive occasion, or a special
                                        celebration – Nirvi Collection has something to make you
                                        shine.
                                    </p>

                                    <div class="btn-wrap">
                                        <a class="cust-btn" href="shop.php">Explore Collection</a>
                                    </div>
                                </div>
                                <div class="img-col">
                                    <div class="img-wrapper">
                                        <div class="img-wrap">
                                            <img src="images/Product/NJ019/NJ0019-Kurti_Front_Back_side-squre.png"
                                                alt="Kurti" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="our-mission-vision-sec bg-light">
                    <div class="container">
                        <div class="inner-wrap">
                            <div class="img-col">
                                <div class="img-wrapper">
                                    <div class="img-wrap">
                                        <img src="images/fabric-bg.jpg" alt="fabric" />
                                    </div>
                                </div>
                            </div>
                            <div class="icon-box-col">
                                <div class="our-mission-box icon-box">
                                    <div class="our-miss-vish-icon">
                                        <div class="icon-wrap">
                                            <img src="images/mission-icon.svg" alt="mission" />
                                        </div>
                                        <p class="text-md">Our Mission</p>
                                    </div>
                                    <div class="our-mission-desc">
                                        <p>
                                            To empower women by providing stylish, affordable, and
                                            high-quality outfits that reflect individuality and
                                            elegance.
                                        </p>
                                    </div>
                                </div>
                                <div class="our-vision-box icon-box">
                                    <div class="our-miss-vish-icon">
                                        <div class="icon-wrap">
                                            <img src="images/vision-icon.svg" alt="vision" />
                                        </div>
                                        <p class="text-md">Our Vision</p>
                                    </div>
                                    <div class="our-mission-desc">
                                        <p>
                                            To become a trusted fashion destination where every
                                            woman finds clothing that makes her feel confident,
                                            beautiful, and special.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="why-choose-us">
                    <div class="container">
                        <div class="inner-wrap">
                            <div class="sec-head center">
                                <h2 class="title">Why Choose Us?</h2>
                            </div>

                            <div class="card-iconbox-col4 card-iconbox-wrapper">
                                <div class="icon-box-card">
                                    <div class="icon-box">
                                        <div class="icon-wrap">
                                            <img src="images/unique-design-icon.svg" alt="icon" />
                                        </div>
                                        <p class="text-md">
                                            Unique & trendy <br />
                                            designs
                                        </p>
                                    </div>
                                </div>

                                <div class="icon-box-card">
                                    <div class="icon-box">
                                        <div class="icon-wrap">
                                            <img src="images/premium-quality-icon.svg" alt="icon" />
                                        </div>
                                        <p class="text-md">
                                            Premium quality <br />
                                            fabrics
                                        </p>
                                    </div>
                                </div>

                                <div class="icon-box-card">
                                    <div class="icon-box">
                                        <div class="icon-wrap">
                                            <img src="images/luxury-icon.svg" alt="icon" />
                                        </div>
                                        <p class="text-md">
                                            Affordable <br />
                                            luxury
                                        </p>
                                    </div>
                                </div>

                                <div class="icon-box-card">
                                    <div class="icon-box">
                                        <div class="icon-wrap">
                                            <img src="images/first-approach-icon.svg" alt="icon" />
                                        </div>
                                        <p class="text-md">
                                            Customer-first <br />
                                            approach
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!--Content-->

        </div>
        <!--footer -->
        <?php
					include_once 'includes/footer.php';
			 ?>
        <!--close footer -->
    </main>

    <!--footer scrpit -->
    <?php
	include_once 'includes/footer-includes.php';
?>
    <!--close footer scrpit -->

</body>

</html>