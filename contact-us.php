<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <title>Contact Us | Nirvi Collection</title>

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
                                    <h1 class="title">Contact Us</h1>
                                    <p class="text-md">How can we help you?</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="contactUs-sec">
                    <div class="container">
                        <div class="inner-wrap">
                            <div class="contact-wrappper">
                                <div class="sec-head center">
                                    <h2>Get in Touch With Us</h2>
                                    <p class="sec-head sec-head-mini-container">
                                        We’re here to help! Whether you have questions about our
                                        kurtas, need assistance with your order, or simply want to
                                        share feedback, our team is always ready to support you.
                                    </p>
                                </div>
                                <div class="contact-wrap">
                                    <div class="contact-form-col">
                                        <div class="contact-form-wrapper">
                                            <div class="form-wrapper">
                                                <form class="cust-form" action="">
                                                    <div class="input-field-wrapper">
                                                        <div class="input_field input_field_col2">
                                                            <div class="input_field">
                                                                <label for="" class="input_label"><span> Full Name
                                                                    </span></label>
                                                                <input type="text" id="fullName" name="fullname"
                                                                    required="" placeholder="" />
                                                            </div>
                                                            <div class="input_field">
                                                                <label for="" class="input_label"><span> Mobile No
                                                                    </span></label>
                                                                <input type="tel" id="phoneNumber" name="number"
                                                                    required="" placeholder="" maxlength="16" />
                                                            </div>
                                                        </div>
                                                        <div class="field-number input_field">
                                                            <label for="" class="input_label"><span> Email ID
                                                                </span></label>
                                                            <input type="email" id="email" name="email" required=""
                                                                placeholder="" />
                                                        </div>
                                                        <div class="input_field">
                                                            <label for="" class="input_label"><span> Your Message
                                                                </span></label>
                                                            <textarea id="message" name="message" required=""
                                                                placeholder="" rows="5"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="btn-wrap-box">
                                                        <button type="submit" class="cust-btn">
                                                            Book Now
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="contact-info-col">
                                        <div class="contact-inner-col">
                                            <div class="sec-head">
                                                <h3 class="title">
                                                    Contact Us <br />
                                                    <p class="contact-sub-xsTitle">
                                                        Got a question about your order? <br />
                                                        We’re here to help.
                                                    </p>
                                                </h3>
                                            </div>

                                            <div class="contact-bottom-wrap">
                                                <div class="contact-info">
                                                    <ul>
                                                        <li class="contact-address">
                                                            <p>
                                                                <strong>Address: </strong> area, city,
                                                                landmark, pincode
                                                            </p>
                                                        </li>
                                                        <li class="contact-email">
                                                            <a href="mailto:help@example.com"><strong>Email: </strong>
                                                                📧
                                                                help@calirooted.com</a>
                                                        </li>
                                                        <li class="contact-phone">
                                                            <a href="tel:1234567890"><strong>phone: </strong> 1234567890
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h3 class="title">Nirvi Collection:</h3>
                                                <p>
                                                    Nirvi Collection brings you a handpicked range of
                                                    stylish and comfortable kurtas designed for every
                                                    occasion. With a perfect blend of traditional charm
                                                    and modern elegance, our collection is crafted to
                                                    make you look and feel your best.
                                                </p>
                                            </div>
                                        </div>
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