<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <title>Shop | Nirvi Collection</title>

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
                <section class="mini-banner-sec">
                    <div class="inner-sec">
                        <div class="mini-banner-inner-wrap">
                            <div class="img-wrapper">
                                <div class="img-wrap">
                                    <!-- Here we have to set 2 images, 
                     4:1 ratio image for desktop and 
                     3:4 ratio image for mobile -->
                                    <img src="images/banner5.jpg" alt="banner5" />
                                </div>
                            </div>
                            <div class="container">
                                <div class="sec-head">
                                    <h1 class="title">Shop</h1>
                                    <p class="text-md">
                                        Explore our full collection — from <br />
                                        latest arrivals to sale picks, all in one place.</p>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="cust-breadcrumb-sec">
                    <div class="container">
                        <nav class="cust-breadcrumb-nav" aria-label="Breadcrumb">
                            <a class="home-bread" href="index.php">
                                <img src="images/home_primary.svg" alt="Home Icon" /></a>
                            <span class="breadcrumb-separator">
                                <img src="images/keyboard_arrow_right-black.svg" alt="Arrow Icon" />
                            </span>
                            Shop
                        </nav>
                    </div>
                </section>

                <section class="shop-sec">
                    <div class="container">
                        <div class="inner-wrap">
                            <div class="shop-filter-aside">
                                <aside class="filter-sidebar">
                                    <div class="aside-head">
                                        <div class="aside-head-inner">
                                            <h2 class="title-h5">Filter</h2>
                                            <div class="icon">
                                                <img src="images/Filter.svg" alt="filter">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="filter-section-wrapper">
                                        <div class="filter-section">
                                            <h3 class="filter-title">Product List</h3>
                                            <div class="expand-wrap">
                                                <ul class="filter-categories">
                                                    <li>
                                                        <label>
                                                            <input type="checkbox" name="" value="Kurti's"
                                                                class="filter-input category-filter">
                                                            Kurti's
                                                            <span class="count">(3)</span>
                                                        </label>
                                                    </li>
                                                    <li>
                                                        <label>
                                                            <input type="checkbox" name="" value="Bag"
                                                                class="filter-input category-filter">
                                                            Bag
                                                            <span class="count">(6)</span>
                                                        </label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="filter-section">
                                            <h3 class="filter-title">Price</h3>
                                            <div class="expand-wrap">
                                                <input type="hidden" id="price-min" class="filter-input">
                                                <input type="hidden" id="price-max" class="filter-input">
                                                <!-- </div> -->
                                                <div id="price-slider"></div>
                                                <p class="price-wrap">Price:
                                                    <span id="price-label">
                                                        <span class="price-amount amount">
                                                            <bdi>
                                                                <span class="price-currencySymbol">&#36;</span>
                                                                10.00</bdi>
                                                        </span> — <span class="price-amount amount"><bdi>
                                                                <span class="price-currencySymbol">&#36;</span>
                                                                120.00</bdi>
                                                        </span>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="filter-section">
                                            <h3 class="filter-title">Shop by Price</h3>
                                            <div class="expand-wrap">
                                                <ul class="prod-filter-value">
                                                    <li>
                                                        <a href="#0"><span>Up to ₹700</span></a>
                                                    </li>
                                                    <li>
                                                        <a href="#0"><span>₹100 - ₹1000</span></a>
                                                    </li>
                                                    <li>
                                                        <a href="#0"><span>Over ₹1,000</span></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="filter-section">
                                            <h3 class="filter-title">Discount</h3>
                                            <div class="expand-wrap">
                                                <ul class="prod-filter-value">
                                                    <li>
                                                        <a href="#0"><span>10% Off or more</span></a>
                                                    </li>
                                                    <li>
                                                        <a href="#0"><span>20% Off or more</span></a>
                                                    </li>
                                                    <li>
                                                        <a href="#0"><span>30% Off or more</span></a>
                                                    </li>
                                                    <li>
                                                        <a href="#0"><span>40% Off or more</span></a>
                                                    </li>
                                                    <li>
                                                        <a href="#0"><span>50% Off or more</span></a>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                        <div class="filter-section">
                                            <h3 class="filter-title"> Pay On Delivery </h3>
                                            <div class="expand-wrap">
                                                <ul class="filter-categories">
                                                    <li>
                                                        <label>
                                                            <input type="checkbox" name=""
                                                                value="Eligible for Pay On Delivery"
                                                                class="filter-input category-filter">
                                                            Eligible for Pay On Delivery
                                                        </label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </aside>
                            </div>
                            <div class="shop-filter-wrapper">
                                <div class="prod-search-sort-wrap">
                                    <div class="prod-search-sort-item prod-sort-wrap">
                                        <form class="prod-sorting-form" action="">
                                            <div class="cust_dropdown_wrap input_field">
                                                <div class="drop-down">
                                                    <div class="selected">
                                                        <a href="javascript:void(0);"><span class="filter_title"> Select
                                                                Option </span></a>
                                                    </div>
                                                    <div class="options">
                                                        <div class="drop-options-wrapper hide_scrollbar">
                                                            <ul class="seasons-select" id="seasons-select">
                                                                <li><a data_value="1" href="#0"> Sort by popularity </a>
                                                                </li>
                                                                <li><a data_value="2" href="#0"> Sort by average rating
                                                                    </a></li>
                                                                <li><a data_value="3" href="#0"> Sort by latest </a>
                                                                </li>
                                                                <li><a data_value="4" href="#0"> Sort by price: low to
                                                                        high </a></li>
                                                                <li><a data_value="4" href="#0"> Sort by price: high to
                                                                        low </a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="prod-search-sort-item prod-search-wrap search_form ">
                                        <form class="prod-search-form" action="">
                                            <div class="input_field">
                                                <div class="input_box">
                                                    <input id="search" type="text" placeholder="Search..." />
                                                    <div class="search_icon_wrap">
                                                        <span class="search_svg">
                                                            <svg xmlns="http://www.w3.org/2000/svg" height="24px"
                                                                viewBox="0 -960 960 960" width="24px" fill="#000000">
                                                                <path
                                                                    d="M381.66-326q-106.13 0-179.65-73.45-73.51-73.46-73.51-179.5 0-106.05 73.45-179.55 73.46-73.5 179.5-73.5Q487.5-832 561-758.49q73.5 73.52 73.5 179.65 0 42.84-13.5 81.59T584-429l221.62 221.14Q816.5-197 816.5-181.5t-11 26.5q-11 11-26.5 11t-26.38-10.87L531.16-376.5q-29.66 24-68.16 37.25T381.66-326Zm-.16-75q74.5 0 126.25-51.75T559.5-579q0-74.5-51.75-126.25T381.5-757q-74.5 0-126.25 51.75T203.5-579q0 74.5 51.75 126.25T381.5-401Z" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                                <div class="product-results-area">
                                    <div class="slider-card-grid-wrapper">
                                        <div class="grid-card-col3 grid-card-wrapper slider-card-grid-inner-wrap">
                                            <div class="grid-card">
                                                <div class="slider-card-body-wrapper">
                                                    <div class="prod-card-doodle">
                                                        <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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
                                                            <!-- <div class="new-prod-label">
                                                                <span>Sale</span>
                                                            </div> -->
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
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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
                                                            <!-- <div class="new-prod-label">
                                  <span>New</span>
                                </div> -->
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
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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
                                                            <!-- <div class="new-prod-label">
                                  <span>Sale</span>
                                </div> -->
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
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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

                                            <div class="grid-card">
                                                <div class="slider-card-body-wrapper">
                                                    <div class="prod-card-doodle">
                                                        <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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

                                            <div class="grid-card">
                                                <div class="slider-card-body-wrapper">
                                                    <div class="prod-card-doodle">
                                                        <!-- Add/remove 'added-to-fav' class to indicate the item is FAVORITES on button click. -->
                                                        <button aria-pressed="false" aria-label="Add to Favorites"
                                                            type="button" class="prod-doodle-btn add-to-favorites"
                                                            title="Add to Favorites">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 24 24">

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
                                                        <button aria-pressed="false" aria-label="Add to Cart"
                                                            type="button" class="prod-doodle-btn add-to-cart"
                                                            title="Add to Cart">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="32"
                                                                height="32" viewBox="0 0 256 256">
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
                                                                            <img src="images/Product/NJ016/NJ0016-Kurti_Front.jpeg"
                                                                                alt="Kurti_Front" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="swiper-slide">
                                                                    <div class="card-img-wrapper img-wrapper">
                                                                        <div class="img-wrap">
                                                                            <img src="images/Product/NJ016/NJ0016-Kurti_Back.jpeg"
                                                                                alt="Kurti_Back" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="swiper-slide">
                                                                    <div class="card-img-wrapper img-wrapper">
                                                                        <div class="img-wrap">
                                                                            <img src="images/Product/NJ016/NJ0016-Kurti_Left.jpeg"
                                                                                alt="Kurti_Left" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="swiper-slide">
                                                                    <div class="card-img-wrapper img-wrapper">
                                                                        <div class="img-wrap">
                                                                            <img src="images/Product/NJ016/NJ0016-Kurti_Right.jpeg"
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