<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <title>Home | Nirvi Collection</title>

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
                <section class="hero-slider-sec">
                    <div class="inner-sec">
                        <div class="swiper hero-slider">
                            <div class="swiper-wrapper">
                                <!-- Here we have to set 21:9 ratio image for Banner -->
                                <div class="swiper-slide">
                                    <a href="#0" class="img-wrapper">
                                        <div class="img-wrap">
                                            <img src="images/banner7.png" alt="Banner" />
                                        </div>
                                    </a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#0" class="img-wrapper">
                                        <div class="img-wrap">
                                            <img src="images/banner0.png" alt="Banner" />
                                        </div>
                                    </a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#0" class="img-wrapper">
                                        <div class="img-wrap">
                                            <img src="images/banner6.png" alt="Banner" />
                                        </div>
                                    </a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#0" class="img-wrapper">
                                        <div class="img-wrap">
                                            <img src="images/banner8.png" alt="Banner" />
                                        </div>
                                    </a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#0" class="img-wrapper">
                                        <div class="img-wrap">
                                            <img src="images/banner9.png" alt="Banner" />
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                </section>

                <section class="category-list-sec bg-light">
                    <div class="container">
                        <div class="inner-wrap">
                            <ul class="category-list-wraper">
                                <li class="category-item">
                                    <a class="category-item-box" href="shop.php">
                                        <div class="category-icon">
                                            <img src="images/Product/NJ011/NJ0011-Kurti_Front.png" alt="Kurta" />
                                        </div>
                                        <div class="category-name">
                                            <p>kurtas</p>
                                        </div>
                                    </a>
                                </li>
                                <li class="category-item">
                                    <a class="category-item-box" href="shop.php">
                                        <div class="category-icon">
                                            <img src="images/Product-Earrings/Earring1.png" alt="Earrings" />
                                        </div>
                                        <div class="category-name">
                                            <p>Earrings</p>
                                        </div>
                                    </a>
                                </li>
                                <li class="category-item">
                                    <a class="category-item-box" href="shop.php">
                                        <div class="category-icon">
                                            <img src="images/Product-Bags/bag1.png" alt="Bags" />
                                        </div>
                                        <div class="category-name">
                                            <p>HandBags</p>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section class="card-slider-sec">
                    <div class="container">
                        <div class="sec-head center">
                            <h2>Trending This Week</h2>
                            <p class="sec-sub-head">
                                Our most loved Kurtis, handpicked for you this week.
                            </p>
                        </div>
                        <div class="swiper card-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="prod-card">
                                        <div class="prod-card-body">
                                            <div class="prod-card-doodle">
                                                <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                    class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 24 24">
                                                        <g fill="none">
                                                            <path class="svg-bg-part" fill="currentColor"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                                opacity="1" />
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                        </g>
                                                    </svg>
                                                </button>

                                                <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                    class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 256 256">
                                                        <g fill="currentColor">
                                                            <path class="cart-bg-path"
                                                                d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                                opacity=".2" />
                                                            <path
                                                                d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                            <a href="single-details.php" class="card-img-wrapper img-wrapper">
                                                <div class="img-wrap">
                                                    <img src="images/Product/NJ001/NJ001-Kurti_Front.jpeg"
                                                        alt="Banner" />
                                                </div>
                                            </a>
                                            <!-- <div class="shop-now-wrapper">
                          <a class="cust-btn btn-shop-now" href="#0"
                            >Shop Now</a
                          >
                        </div> -->
                                        </div>
                                        <div class="prod-card-details">
                                            <h3 class="prod-title">#1 Kurti_Front</h3>
                                            <p class="prod-desc">
                                                Lorem ipsum dolor sit amet, consectetur adipisicing
                                                elit. Tenetur inventore velit et ratione eum,
                                                doloremque iste dicta excepturi illum nesciunt!
                                            </p>
                                            <div class="prod-price-wrap">
                                                <span class="prod-price prod-price-old">₹700</span>
                                                <span class="prod-price prod-price-new">₹600</span>
                                                <span class="prod-price prod-discount">(14% Off)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="prod-card">
                                        <div class="prod-card-body">
                                            <div class="prod-card-doodle">
                                                <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                    class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 24 24">
                                                        <g fill="none">
                                                            <path class="svg-bg-part" fill="currentColor"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                                opacity="1" />
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                        </g>
                                                    </svg>
                                                </button>

                                                <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                    class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 256 256">
                                                        <g fill="currentColor">
                                                            <path class="cart-bg-path"
                                                                d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                                opacity=".2" />
                                                            <path
                                                                d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                            <a href="single-details.php" class="card-img-wrapper img-wrapper">
                                                <div class="img-wrap">
                                                    <img src="images/Product/NJ002/NJ002-Kurti_Front.jpeg"
                                                        alt="Banner" />
                                                </div>
                                            </a>
                                            <!-- <div class="shop-now-wrapper">
                          <a class="cust-btn btn-shop-now" href="#0"
                            >Shop Now</a
                          >
                        </div> -->
                                        </div>
                                        <div class="prod-card-details">
                                            <h3 class="prod-title">#2 Kurti_Front</h3>
                                            <p class="prod-desc">
                                                Lorem ipsum dolor sit amet, consectetur adipisicing
                                                elit. Tenetur inventore velit et ratione eum,
                                                doloremque iste dicta excepturi illum nesciunt!
                                            </p>
                                            <div class="prod-price-wrap">
                                                <span class="prod-price prod-price-old">₹700</span>
                                                <span class="prod-price prod-price-new">₹600</span>
                                                <span class="prod-price prod-discount">(14% Off)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="prod-card">
                                        <div class="prod-card-body">
                                            <div class="prod-card-doodle">
                                                <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                    class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 24 24">
                                                        <g fill="none">
                                                            <path class="svg-bg-part" fill="currentColor"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                                opacity="1" />
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                        </g>
                                                    </svg>
                                                </button>

                                                <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                    class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 256 256">
                                                        <g fill="currentColor">
                                                            <path class="cart-bg-path"
                                                                d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                                opacity=".2" />
                                                            <path
                                                                d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                            <a href="single-details.php" class="card-img-wrapper img-wrapper">
                                                <div class="img-wrap">
                                                    <img src="images/Product/NJ003/NJ003-Kurti_Front.jpeg"
                                                        alt="Banner" />
                                                </div>
                                            </a>
                                            <!-- <div class="shop-now-wrapper">
                          <a class="cust-btn btn-shop-now" href="#0"
                            >Shop Now</a
                          >
                        </div> -->
                                        </div>
                                        <div class="prod-card-details">
                                            <h3 class="prod-title">#3 Kurti_Front</h3>
                                            <p class="prod-desc">
                                                Lorem ipsum dolor sit amet, consectetur adipisicing
                                                elit. Tenetur inventore velit et ratione eum,
                                                doloremque iste dicta excepturi illum nesciunt!
                                            </p>
                                            <div class="prod-price-wrap">
                                                <span class="prod-price prod-price-old">₹700</span>
                                                <span class="prod-price prod-price-new">₹600</span>
                                                <span class="prod-price prod-discount">(14% Off)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="prod-card">
                                        <div class="prod-card-body">
                                            <div class="prod-card-doodle">
                                                <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                    class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 24 24">
                                                        <g fill="none">
                                                            <path class="svg-bg-part" fill="currentColor"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                                opacity="1" />
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                        </g>
                                                    </svg>
                                                </button>

                                                <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                    class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 256 256">
                                                        <g fill="currentColor">
                                                            <path class="cart-bg-path"
                                                                d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                                opacity=".2" />
                                                            <path
                                                                d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                            <a href="single-details.php" class="card-img-wrapper img-wrapper">
                                                <div class="img-wrap">
                                                    <img src="images/Product/NJ004/NJ004-Kurti_Front.jpeg"
                                                        alt="Banner" />
                                                </div>
                                            </a>
                                            <!-- <div class="shop-now-wrapper">
                          <a class="cust-btn btn-shop-now" href="#0"
                            >Shop Now</a
                          >
                        </div> -->
                                        </div>
                                        <div class="prod-card-details">
                                            <h3 class="prod-title">#4 Kurti_Front</h3>
                                            <p class="prod-desc">
                                                Lorem ipsum dolor sit amet, consectetur adipisicing
                                                elit. Tenetur inventore velit et ratione eum,
                                                doloremque iste dicta excepturi illum nesciunt!
                                            </p>
                                            <div class="prod-price-wrap">
                                                <span class="prod-price prod-price-old">₹700</span>
                                                <span class="prod-price prod-price-new">₹600</span>
                                                <span class="prod-price prod-discount">(14% Off)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="prod-card">
                                        <div class="prod-card-body">
                                            <div class="prod-card-doodle">
                                                <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                    class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 24 24">
                                                        <g fill="none">
                                                            <path class="svg-bg-part" fill="currentColor"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                                opacity="1" />
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                        </g>
                                                    </svg>
                                                </button>

                                                <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                    class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 256 256">
                                                        <g fill="currentColor">
                                                            <path class="cart-bg-path"
                                                                d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                                opacity=".2" />
                                                            <path
                                                                d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                            <a href="single-details.php" class="card-img-wrapper img-wrapper">
                                                <div class="img-wrap">
                                                    <img src="images/Product/NJ005/NJ005-Kurti_Front.jpeg"
                                                        alt="Banner" />
                                                </div>
                                            </a>
                                            <!-- <div class="shop-now-wrapper">
                          <a class="cust-btn btn-shop-now" href="#0"
                            >Shop Now</a
                          >
                        </div> -->
                                        </div>
                                        <div class="prod-card-details">
                                            <h3 class="prod-title">#5 Kurti_Front</h3>
                                            <p class="prod-desc">
                                                Lorem ipsum dolor sit amet, consectetur adipisicing
                                                elit. Tenetur inventore velit et ratione eum,
                                                doloremque iste dicta excepturi illum nesciunt!
                                            </p>
                                            <div class="prod-price-wrap">
                                                <span class="prod-price prod-price-old">₹700</span>
                                                <span class="prod-price prod-price-new">₹600</span>
                                                <span class="prod-price prod-discount">(14% Off)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="prod-card">
                                        <div class="prod-card-body">
                                            <div class="prod-card-doodle">
                                                <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                    class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 24 24">
                                                        <g fill="none">
                                                            <path class="svg-bg-part" fill="currentColor"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                                opacity="1" />
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                        </g>
                                                    </svg>
                                                </button>

                                                <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                    class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 256 256">
                                                        <g fill="currentColor">
                                                            <path class="cart-bg-path"
                                                                d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                                opacity=".2" />
                                                            <path
                                                                d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                            <a href="single-details.php" class="card-img-wrapper img-wrapper">
                                                <div class="img-wrap">
                                                    <img src="images/Product/NJ006/NJ006-Kurti_Front.jpeg"
                                                        alt="Banner" />
                                                </div>
                                            </a>
                                            <!-- <div class="shop-now-wrapper">
                          <a class="cust-btn btn-shop-now" href="#0"
                            >Shop Now</a
                          >
                        </div> -->
                                        </div>
                                        <div class="prod-card-details">
                                            <h3 class="prod-title">#6 Kurti_Front</h3>
                                            <p class="prod-desc">
                                                Lorem ipsum dolor sit amet, consectetur adipisicing
                                                elit. Tenetur inventore velit et ratione eum,
                                                doloremque iste dicta excepturi illum nesciunt!
                                            </p>
                                            <div class="prod-price-wrap">
                                                <span class="prod-price prod-price-old">₹700</span>
                                                <span class="prod-price prod-price-new">₹600</span>
                                                <span class="prod-price prod-discount">(14% Off)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="prod-card">
                                        <div class="prod-card-body">
                                            <div class="prod-card-doodle">
                                                <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                    class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 24 24">
                                                        <g fill="none">
                                                            <path class="svg-bg-part" fill="currentColor"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                                opacity="1" />
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                        </g>
                                                    </svg>
                                                </button>

                                                <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                                <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                    class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                        viewBox="0 0 256 256">
                                                        <g fill="currentColor">
                                                            <path class="cart-bg-path"
                                                                d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                                opacity=".2" />
                                                            <path
                                                                d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                        </g>
                                                    </svg>
                                                </button>
                                            </div>
                                            <a href="single-details.php" class="card-img-wrapper img-wrapper">
                                                <div class="img-wrap">
                                                    <img src="images/Product/NJ007/NJ007-Kurti_Front.jpeg"
                                                        alt="Banner" />
                                                </div>
                                            </a>
                                            <!-- <div class="shop-now-wrapper">
                          <a class="cust-btn btn-shop-now" href="#0"
                            >Shop Now</a
                          >
                        </div> -->
                                        </div>
                                        <div class="prod-card-details">
                                            <h3 class="prod-title">#4 Kurti_Front</h3>
                                            <p class="prod-desc">
                                                Lorem ipsum dolor sit amet, consectetur adipisicing
                                                elit. Tenetur inventore velit et ratione eum,
                                                doloremque iste dicta excepturi illum nesciunt!
                                            </p>
                                            <div class="prod-price-wrap">
                                                <span class="prod-price prod-price-old">₹700</span>
                                                <span class="prod-price prod-price-new">₹600</span>
                                                <span class="prod-price prod-discount">(14% Off)</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                        <div class="btn-wrapper">
                            <a class="cust-btn" aria-label="View all Trending products" href="shop.php">View All</a>
                        </div>
                    </div>
                </section>

                <section class="slider-card-grid-sec bg-light">
                    <div class="container">
                        <div class="sec-head center">
                            <h2>New Arrivals</h2>
                            <p class="sec-sub-head">
                                Fresh styles just dropped. Explore the latest kurtis in
                                breathable cotton.
                            </p>
                        </div>
                        <div class="slider-card-grid-wrapper">
                            <div class="grid-card-col4 grid-card-wrapper slider-card-grid-inner-wrap">
                                <div class="grid-card">
                                    <div class="slider-card-body-wrapper">
                                        <div class="prod-card-doodle">
                                            <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none">
                                                        <path class="svg-bg-part" fill="currentColor"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                            opacity="1" />
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                    </g>
                                                </svg>
                                            </button>

                                            <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 256 256">
                                                    <g fill="currentColor">
                                                        <path class="cart-bg-path"
                                                            d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                            opacity=".2" />
                                                        <path
                                                            d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                    </g>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="single-details.php" class="prod-card">
                                            <div class="prod-card-body swiper img-card-slider-wrapper">
                                                <div class="new-prod-label">
                                                    <span>New</span>
                                                </div>
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ008/NJ008-Kurti_Front.jpeg"
                                                                    alt="Kurti_Front" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ008/NJ008-Kurti_Back.jpeg"
                                                                    alt="Kurti_Back" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ008/NJ008-Kurti_Left.jpeg"
                                                                    alt="Kurti_Left" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ008/NJ008-Kurti_Right.jpeg"
                                                                    alt="Kurti_Right" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                            <div class="prod-card-details">
                                                <h3 class="prod-title">#1 New Kurti</h3>
                                                <p class="prod-desc">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing
                                                    elit. Tenetur inventore velit et ratione eum,
                                                    doloremque iste dicta excepturi illum nesciunt!
                                                </p>
                                                <div class="prod-price-wrap">
                                                    <span class="prod-price prod-price-new">₹600</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="grid-card">
                                    <div class="slider-card-body-wrapper">
                                        <div class="prod-card-doodle">
                                            <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none">
                                                        <path class="svg-bg-part" fill="currentColor"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                            opacity="1" />
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                    </g>
                                                </svg>
                                            </button>

                                            <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 256 256">
                                                    <g fill="currentColor">
                                                        <path class="cart-bg-path"
                                                            d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                            opacity=".2" />
                                                        <path
                                                            d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                    </g>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="single-details.php" class="prod-card">
                                            <div class="prod-card-body swiper img-card-slider-wrapper">
                                                <div class="new-prod-label">
                                                    <span>New</span>
                                                </div>
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ009/NJ009-Kurti_Front.jpeg"
                                                                    alt="Kurti_Front" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ009/NJ009-Kurti_Back.jpeg"
                                                                    alt="Kurti_Back" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ009/NJ009-Kurti_Top.jpeg"
                                                                    alt="Kurti_Top" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ009/NJ009-Kurti_Bottom.jpeg"
                                                                    alt="Kurti_Bottom" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                            <div class="prod-card-details">
                                                <h3 class="prod-title">#2 New Kurti</h3>
                                                <p class="prod-desc">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing
                                                    elit. Tenetur inventore velit et ratione eum,
                                                    doloremque iste dicta excepturi illum nesciunt!
                                                </p>
                                                <div class="prod-price-wrap">
                                                    <span class="prod-price prod-price-new">₹650</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="grid-card">
                                    <div class="slider-card-body-wrapper">
                                        <div class="prod-card-doodle">
                                            <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none">
                                                        <path class="svg-bg-part" fill="currentColor"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                            opacity="1" />
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                    </g>
                                                </svg>
                                            </button>

                                            <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 256 256">
                                                    <g fill="currentColor">
                                                        <path class="cart-bg-path"
                                                            d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                            opacity=".2" />
                                                        <path
                                                            d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                    </g>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="single-details.php" class="prod-card">
                                            <div class="prod-card-body swiper img-card-slider-wrapper">
                                                <div class="new-prod-label">
                                                    <span>New</span>
                                                </div>
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ010/NJ0010-Kurti_Right.jpeg"
                                                                    alt="Kurti_Right" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ010/NJ0010-Kurti_Back.jpeg"
                                                                    alt="Kurti_Back" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ010/NJ0010-Kurti_Closeup_Back.jpeg"
                                                                    alt="Kurti_Right" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                            <div class="prod-card-details">
                                                <h3 class="prod-title">#3 New Kurti</h3>
                                                <p class="prod-desc">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing
                                                    elit. Tenetur inventore velit et ratione eum,
                                                    doloremque iste dicta excepturi illum nesciunt!
                                                </p>
                                                <div class="prod-price-wrap">
                                                    <span class="prod-price prod-price-new">₹700</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="grid-card">
                                    <div class="slider-card-body-wrapper">
                                        <div class="prod-card-doodle">
                                            <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none">
                                                        <path class="svg-bg-part" fill="currentColor"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                            opacity="1" />
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                    </g>
                                                </svg>
                                            </button>

                                            <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 256 256">
                                                    <g fill="currentColor">
                                                        <path class="cart-bg-path"
                                                            d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                            opacity=".2" />
                                                        <path
                                                            d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                    </g>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="single-details.php" class="prod-card">
                                            <div class="prod-card-body swiper img-card-slider-wrapper">
                                                <div class="new-prod-label">
                                                    <span>New</span>
                                                </div>
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ011/NJ0011-Kurti_Front.jpeg"
                                                                    alt="Kurti_Front" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ011/NJ0011-Kurti_Back.jpeg"
                                                                    alt="Kurti_Back" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ011/NJ0011-Kurti_Left.jpeg"
                                                                    alt="Kurti_Left" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ011/NJ0011-Kurti_Right.jpeg"
                                                                    alt="Kurti_Right" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                            <div class="prod-card-details">
                                                <h3 class="prod-title">#4 New Kurti</h3>
                                                <p class="prod-desc">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing
                                                    elit. Tenetur inventore velit et ratione eum,
                                                    doloremque iste dicta excepturi illum nesciunt!
                                                </p>
                                                <div class="prod-price-wrap">
                                                    <span class="prod-price prod-price-new">₹500</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="btn-wrapper">
                            <a class="cust-btn" aria-label="View all New Arrivals products" href="shop.php">View
                                All</a>
                        </div>
                    </div>
                </section>

                <section class="slider-card-grid-sec">
                    <div class="container">
                        <div class="sec-head center">
                            <h2>Big Sale</h2>
                            <p class="sec-sub-head">
                                Big Sale is live — extra discount at checkout
                            </p>
                        </div>
                        <div class="slider-card-grid-wrapper">
                            <div class="grid-card-col4 grid-card-wrapper slider-card-grid-inner-wrap">
                                <div class="grid-card">
                                    <div class="slider-card-body-wrapper">
                                        <div class="prod-card-doodle">
                                            <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none">
                                                        <path class="svg-bg-part" fill="currentColor"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                            opacity="1" />
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                    </g>
                                                </svg>
                                            </button>

                                            <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 256 256">
                                                    <g fill="currentColor">
                                                        <path class="cart-bg-path"
                                                            d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                            opacity=".2" />
                                                        <path
                                                            d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                    </g>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="single-details.php" class="prod-card">
                                            <div class="prod-card-body swiper img-card-slider-wrapper">
                                                <div class="new-prod-label">
                                                    <span>Sale</span>
                                                </div>
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ012/NJ0012-Kurti_Front.jpeg"
                                                                    alt="Kurti_Front" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ012/NJ0012-Kurti_Back.jpeg"
                                                                    alt="Kurti_Back" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ012/NJ0012-Kurti_Left.jpeg"
                                                                    alt="Kurti_Left" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                            <div class="prod-card-details">
                                                <h3 class="prod-title">#1 Sale Kurti</h3>
                                                <p class="prod-desc">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing
                                                    elit. Tenetur inventore velit et ratione eum,
                                                    doloremque iste dicta excepturi illum nesciunt!
                                                </p>
                                                <div class="prod-price-wrap">
                                                    <span class="prod-price prod-price-old">₹1000</span>
                                                    <span class="prod-price prod-price-new">₹850</span>
                                                    <span class="prod-price prod-discount">(15% Off)</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="grid-card">
                                    <div class="slider-card-body-wrapper">
                                        <div class="prod-card-doodle">
                                            <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none">
                                                        <path class="svg-bg-part" fill="currentColor"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                            opacity="1" />
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                    </g>
                                                </svg>
                                            </button>

                                            <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 256 256">
                                                    <g fill="currentColor">
                                                        <path class="cart-bg-path"
                                                            d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                            opacity=".2" />
                                                        <path
                                                            d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                    </g>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="single-details.php" class="prod-card">
                                            <div class="prod-card-body swiper img-card-slider-wrapper">
                                                <div class="new-prod-label">
                                                    <span>Sale</span>
                                                </div>
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ013/NJ0013-Kurti_Front.jpeg"
                                                                    alt="Kurti_Front" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ013/NJ0013-Kurti_Back.jpeg"
                                                                    alt="Kurti_Back" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ013/NJ0013-Kurti_Left.jpeg"
                                                                    alt="Kurti_Left" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ013/NJ0013-Kurti_Right.jpeg"
                                                                    alt="Kurti_Right" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                            <div class="prod-card-details">
                                                <h3 class="prod-title">#2 Sale Kurti</h3>
                                                <p class="prod-desc">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing
                                                    elit. Tenetur inventore velit et ratione eum,
                                                    doloremque iste dicta excepturi illum nesciunt!
                                                </p>
                                                <div class="prod-price-wrap">
                                                    <span class="prod-price prod-price-old">₹1000</span>
                                                    <span class="prod-price prod-price-new">₹700</span>
                                                    <span class="prod-price prod-discount">(30% Off)</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="grid-card">
                                    <div class="slider-card-body-wrapper">
                                        <div class="prod-card-doodle">
                                            <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none">
                                                        <path class="svg-bg-part" fill="currentColor"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                            opacity="1" />
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                    </g>
                                                </svg>
                                            </button>

                                            <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 256 256">
                                                    <g fill="currentColor">
                                                        <path class="cart-bg-path"
                                                            d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                            opacity=".2" />
                                                        <path
                                                            d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                    </g>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="single-details.php" class="prod-card">
                                            <div class="prod-card-body swiper img-card-slider-wrapper">
                                                <div class="new-prod-label">
                                                    <span>Sale</span>
                                                </div>
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ014/NJ0014-Kurti_Right.jpeg"
                                                                    alt="Kurti_Right" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ014/NJ0014-Kurti_Back.jpeg"
                                                                    alt="Kurti_Back" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ014/NJ0014-Kurti_Right.jpeg"
                                                                    alt="Kurti_Right" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ014/NJ0014-Kurti_Left.jpeg"
                                                                    alt="Kurti_Left" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                            <div class="prod-card-details">
                                                <h3 class="prod-title">#3 Sale Kurti</h3>
                                                <p class="prod-desc">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing
                                                    elit. Tenetur inventore velit et ratione eum,
                                                    doloremque iste dicta excepturi illum nesciunt!
                                                </p>
                                                <div class="prod-price-wrap">
                                                    <span class="prod-price prod-price-old">₹1000</span>
                                                    <span class="prod-price prod-price-new">₹800</span>
                                                    <span class="prod-price prod-discount">(20% Off)</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="grid-card">
                                    <div class="slider-card-body-wrapper">
                                        <div class="prod-card-doodle">
                                            <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Favorites" type="button"
                                                class="prod-doodle-btn add-to-favorites" title="Add to Favorites">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none">
                                                        <path class="svg-bg-part" fill="currentColor"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657A5 5 0 1 1 12 6.072a5 5 0 0 1 7.071 7.07"
                                                            opacity="1" />
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19.071 13.142L13.414 18.8a2 2 0 0 1-2.828 0l-5.657-5.657a5 5 0 0 1 7.07-7.071a5 5 0 0 1 7.072 7.071" />
                                                    </g>
                                                </svg>
                                            </button>

                                            <!-- Add/remove 'added-in-cart' class to indicate the item is in the CART on button click. -->
                                            <button aria-pressed="false" aria-label="Add to Cart" type="button"
                                                class="prod-doodle-btn add-to-cart" title="Add to Cart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                                    viewBox="0 0 256 256">
                                                    <g fill="currentColor">
                                                        <path class="cart-bg-path"
                                                            d="m224 64l-12.16 66.86A16 16 0 0 1 196.1 144H70.55L56 64Z"
                                                            opacity=".2" />
                                                        <path
                                                            d="M230.14 58.87A8 8 0 0 0 224 56H62.68L56.6 22.57A8 8 0 0 0 48.73 16H24a8 8 0 0 0 0 16h18l25.56 140.29a24 24 0 0 0 5.33 11.27a28 28 0 1 0 44.4 8.44h45.42a27.75 27.75 0 0 0-2.71 12a28 28 0 1 0 28-28H91.17a8 8 0 0 1-7.87-6.57L80.13 152h116a24 24 0 0 0 23.61-19.71l12.16-66.86a8 8 0 0 0-1.76-6.56M104 204a12 12 0 1 1-12-12a12 12 0 0 1 12 12m96 0a12 12 0 1 1-12-12a12 12 0 0 1 12 12m4-74.57a8 8 0 0 1-7.9 6.57H77.22L65.59 72h148.82Z" />
                                                    </g>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="single-details.php" class="prod-card">
                                            <div class="prod-card-body swiper img-card-slider-wrapper">
                                                <div class="new-prod-label">
                                                    <span>Sale</span>
                                                </div>
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ015/NJ0015-Kurti_Front.jpeg"
                                                                    alt="Kurti_Front" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ015/NJ0015-Kurti_Back.jpeg"
                                                                    alt="Kurti_Back" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ015/NJ0015-Kurti_Closeup-Front.jpeg"
                                                                    alt="Kurti_Closeup-Front" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div class="card-img-wrapper img-wrapper">
                                                            <div class="img-wrap">
                                                                <img src="images/Product/NJ015/NJ0015-Kurti_Right.jpeg"
                                                                    alt="Kurti_Right" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                            <div class="prod-card-details">
                                                <h3 class="prod-title">#4 Sale Kurti</h3>
                                                <p class="prod-desc">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing
                                                    elit. Tenetur inventore velit et ratione eum,
                                                    doloremque iste dicta excepturi illum nesciunt!
                                                </p>
                                                <div class="prod-price-wrap">
                                                    <span class="prod-price prod-price-old">₹1000</span>
                                                    <span class="prod-price prod-price-new">₹900</span>
                                                    <span class="prod-price prod-discount">(10% Off)</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="btn-wrapper">
                            <a class="cust-btn" aria-label="View all Big Sale products" href="shop.php">View All</a>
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