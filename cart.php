<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <title>Cart | Nirvi Collection</title>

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
                <section class="cust-breadcrumb-sec">
                    <div class="container">
                        <nav class="cust-breadcrumb-nav" aria-label="Breadcrumb">
                            <a class="home-bread" href="index.php">
                                <img src="images/home_primary.svg" alt="Home Icon" /></a>
                            <span class="breadcrumb-separator">
                                <img src="images/keyboard_arrow_right-black.svg" alt="Arrow Icon" />
                            </span>
                            <a href="shop.php">Shop</a>
                            <span class="breadcrumb-separator">
                                <img src="images/keyboard_arrow_right-black.svg" alt="Arrow Icon" />
                            </span>
                            <a href="single-details.php">Product Details</a>
                            <span class="breadcrumb-separator">
                                <img src="images/keyboard_arrow_right-black.svg" alt="Arrow Icon" />
                            </span>
                            Cart
                        </nav>
                        <div class="notices-wrapper">
                            <div class="action-message">
                                <div class="action-msg-info">
                                    <div class="msg-icon">
                                        <img src="images/cancel_circle_success.svg" alt="check" />
                                    </div>
                                    <p>Cart updated.</p>
                                </div>
                            </div>
                            <div class="action-message">
                                <div class="action-msg-info">
                                    <div class="msg-icon">
                                        <img src="images/cancel_circle_success.svg" alt="check" />
                                    </div>
                                    <p>“Utsa Beige Botanical Design A-Line Kurta” removed.</p>
                                </div>
                                <a class="cust-btn restore-item" href="#0">Undo?</a>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="cart-sec">
                    <div class="container">
                        <div class="sec-head">
                            <h1 class="title-h3">My Shopping Cart</h1>
                        </div>
                        <div class="inner-wrap">
                            <div class="product-tbl-data-col">
                                <div class="cart-form-wrapper">
                                    <form class="cart-form" action="">
                                        <div class="tbl-inner-wrap hide_scrollbar">
                                            <table class="tbl-main shop-table">
                                                <thead>
                                                    <tr>
                                                        <th class="product-name">Product</th>
                                                        <th class="product-price">Price</th>
                                                        <th class="product-quantity">Quantity</th>
                                                        <th class="product-subtotal">Subtotal</th>
                                                        <th class="product-remove"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="cart-tbl-item">
                                                        <td class="product-name" data-title="Product">
                                                            <a class="product_thumbnail" href="single-details.php">
                                                                <div class="cart_prod_img">
                                                                    <img src="images/Product/NJ017/NJ0017-Kurti_Front.jpeg"
                                                                        alt="Banner" />
                                                                </div>
                                                            </a>
                                                            <a class="prod_name" href="single-details.php">
                                                                Utsa Beige Botanical Design A-Line Kurta
                                                            </a>
                                                        </td>

                                                        <td class="product-price" data-title="Price">
                                                            <div class="prod-price-wrap">
                                                                <span class="prod-price prod-price-new">₹600</span>
                                                            </div>
                                                        </td>

                                                        <td class="product-quantity" data-title="Quantity">
                                                            <div class="prod-qty-wrap">
                                                                <div class="qty-inner-wrap">
                                                                    <div class="qty-btn btn-minus">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            height="24px" viewBox="0 -960 960 960"
                                                                            width="24px" fill="#000000">
                                                                            <path
                                                                                d="M280-440q-17 0-28.5-11.5T240-480q0-17 11.5-28.5T280-520h400q17 0 28.5 11.5T720-480q0 17-11.5 28.5T680-440H280Z" />
                                                                        </svg>
                                                                    </div>
                                                                    <div class="quantity">
                                                                        <input type="number" id=""
                                                                            class="input-text qty" name="" value="1"
                                                                            aria-label="" min="" max="" step=""
                                                                            placeholder="" inputmode=""
                                                                            autocomplete="" />
                                                                    </div>
                                                                    <div class="qty-btn btn-plus">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            height="24px" viewBox="0 -960 960 960"
                                                                            width="24px" fill="#000000">
                                                                            <path
                                                                                d="M440-440H240q-17 0-28.5-11.5T200-480q0-17 11.5-28.5T240-520h200v-200q0-17 11.5-28.5T480-760q17 0 28.5 11.5T520-720v200h200q17 0 28.5 11.5T760-480q0 17-11.5 28.5T720-440H520v200q0 17-11.5 28.5T480-200q-17 0-28.5-11.5T440-240v-200Z" />
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td class="product-subtotal" data-title="Subtotal">
                                                            <span class="prod-amount">₹600</span>
                                                        </td>

                                                        <td class="product-remove">
                                                            <a href="#0" class="remove" aria-label="" data-product_id=""
                                                                data-product_sku="">
                                                                <div class="icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#000000">
                                                                        <path
                                                                            d="M480-427 285.5-232.5q-11 11-26.5 10.75T232.5-233q-10.5-11-10.25-26.25T233-285l194-195-194-195q-10.5-10.5-10.5-25.75T233-727q10.5-11 26-11.25t26.5 10.75L480-533l194.5-194.5q11-11 26.5-10.75T727.5-727q10.5 11 10.25 26.25T727-675L533-480l194 195q10.5 10.5 10.5 25.75T727-233q-10.5 11-26 11.25t-26.5-10.75L480-427Z" />
                                                                    </svg>
                                                                </div>
                                                                <span class="btn-text">
                                                                    Remove <span> </span></span>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <tr class="cart-tbl-item">
                                                        <td class="product-name" data-title="Product">
                                                            <a class="product_thumbnail" href="single-details.php">
                                                                <div class="cart_prod_img">
                                                                    <img src="images/Product/NJ017/NJ0017-Kurti_Front.jpeg"
                                                                        alt="Banner" />
                                                                </div>
                                                            </a>
                                                            <a class="prod_name" href="single-details.php">
                                                                Utsa Beige Botanical Design A-Line Kurta
                                                            </a>
                                                        </td>

                                                        <td class="product-price" data-title="Price">
                                                            <div class="prod-price-wrap">
                                                                <span class="prod-price prod-price-new">₹600</span>
                                                            </div>
                                                        </td>

                                                        <td class="product-quantity" data-title="Quantity">
                                                            <div class="prod-qty-wrap">
                                                                <div class="qty-inner-wrap">
                                                                    <div class="qty-btn btn-minus">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            height="24px" viewBox="0 -960 960 960"
                                                                            width="24px" fill="#000000">
                                                                            <path
                                                                                d="M280-440q-17 0-28.5-11.5T240-480q0-17 11.5-28.5T280-520h400q17 0 28.5 11.5T720-480q0 17-11.5 28.5T680-440H280Z" />
                                                                        </svg>
                                                                    </div>
                                                                    <div class="quantity">
                                                                        <input type="number" id=""
                                                                            class="input-text qty" name="" value="1"
                                                                            aria-label="" min="" max="" step=""
                                                                            placeholder="" inputmode=""
                                                                            autocomplete="" />
                                                                    </div>
                                                                    <div class="qty-btn btn-plus">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            height="24px" viewBox="0 -960 960 960"
                                                                            width="24px" fill="#000000">
                                                                            <path
                                                                                d="M440-440H240q-17 0-28.5-11.5T200-480q0-17 11.5-28.5T240-520h200v-200q0-17 11.5-28.5T480-760q17 0 28.5 11.5T520-720v200h200q17 0 28.5 11.5T760-480q0 17-11.5 28.5T720-440H520v200q0 17-11.5 28.5T480-200q-17 0-28.5-11.5T440-240v-200Z" />
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td class="product-subtotal" data-title="Subtotal">
                                                            <span class="prod-amount">₹600</span>
                                                        </td>

                                                        <td class="product-remove">
                                                            <a href="#0" class="remove" aria-label="" data-product_id=""
                                                                data-product_sku="">
                                                                <div class="icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#000000">
                                                                        <path
                                                                            d="M480-427 285.5-232.5q-11 11-26.5 10.75T232.5-233q-10.5-11-10.25-26.25T233-285l194-195-194-195q-10.5-10.5-10.5-25.75T233-727q10.5-11 26-11.25t26.5 10.75L480-533l194.5-194.5q11-11 26.5-10.75T727.5-727q10.5 11 10.25 26.25T727-675L533-480l194 195q10.5 10.5 10.5 25.75T727-233q-10.5 11-26 11.25t-26.5-10.75L480-427Z" />
                                                                    </svg>
                                                                </div>
                                                                <span class="btn-text">
                                                                    Remove <span> </span></span>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <tr class="cart-tbl-item">
                                                        <td class="product-name" data-title="Product">
                                                            <a class="product_thumbnail" href="single-details.php">
                                                                <div class="cart_prod_img">
                                                                    <img src="images/Product/NJ017/NJ0017-Kurti_Front.jpeg"
                                                                        alt="Banner" />
                                                                </div>
                                                            </a>
                                                            <a class="prod_name" href="single-details.php">
                                                                Utsa Beige Botanical Design A-Line Kurta
                                                            </a>
                                                        </td>

                                                        <td class="product-price" data-title="Price">
                                                            <div class="prod-price-wrap">
                                                                <span class="prod-price prod-price-new">₹600</span>
                                                            </div>
                                                        </td>

                                                        <td class="product-quantity" data-title="Quantity">
                                                            <div class="prod-qty-wrap">
                                                                <div class="qty-inner-wrap">
                                                                    <div class="qty-btn btn-minus">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            height="24px" viewBox="0 -960 960 960"
                                                                            width="24px" fill="#000000">
                                                                            <path
                                                                                d="M280-440q-17 0-28.5-11.5T240-480q0-17 11.5-28.5T280-520h400q17 0 28.5 11.5T720-480q0 17-11.5 28.5T680-440H280Z" />
                                                                        </svg>
                                                                    </div>
                                                                    <div class="quantity">
                                                                        <input type="number" id=""
                                                                            class="input-text qty" name="" value="1"
                                                                            aria-label="" min="" max="" step=""
                                                                            placeholder="" inputmode=""
                                                                            autocomplete="" />
                                                                    </div>
                                                                    <div class="qty-btn btn-plus">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            height="24px" viewBox="0 -960 960 960"
                                                                            width="24px" fill="#000000">
                                                                            <path
                                                                                d="M440-440H240q-17 0-28.5-11.5T200-480q0-17 11.5-28.5T240-520h200v-200q0-17 11.5-28.5T480-760q17 0 28.5 11.5T520-720v200h200q17 0 28.5 11.5T760-480q0 17-11.5 28.5T720-440H520v200q0 17-11.5 28.5T480-200q-17 0-28.5-11.5T440-240v-200Z" />
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td class="product-subtotal" data-title="Subtotal">
                                                            <span class="prod-amount">₹600</span>
                                                        </td>

                                                        <td class="product-remove">
                                                            <a href="#0" class="remove" aria-label="" data-product_id=""
                                                                data-product_sku="">
                                                                <div class="icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        height="24px" viewBox="0 -960 960 960"
                                                                        width="24px" fill="#000000">
                                                                        <path
                                                                            d="M480-427 285.5-232.5q-11 11-26.5 10.75T232.5-233q-10.5-11-10.25-26.25T233-285l194-195-194-195q-10.5-10.5-10.5-25.75T233-727q10.5-11 26-11.25t26.5 10.75L480-533l194.5-194.5q11-11 26.5-10.75T727.5-727q10.5 11 10.25 26.25T727-675L533-480l194 195q10.5 10.5 10.5 25.75T727-233q-10.5 11-26 11.25t-26.5-10.75L480-427Z" />
                                                                    </svg>
                                                                </div>
                                                                <span class="btn-text">
                                                                    Remove <span> </span></span>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td class="cart-tbl-actions" colspan="5">
                                                            <div class="tbl-action-wrap">
                                                                <a class="cust-btn" href="shop.php">Return to Shop</a>
                                                                <button class="update-cart cust-btn" disabled>
                                                                    Update cart
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <!-- Whenever anything gets updated, this class "loading" [EX:- class="loading loader-wrapper" ] needs to be added on click of the button and after the action is updated, the class needs to be removed also. -->
                                            <div class="loader-wrapper"></div>
                                        </div>
                                        <div class="coupon-wrapper">
                                            <div class="coupon-head">
                                                <p class="title title-h5">Coupon Code</p>
                                            </div>
                                            <div class="coupon-inner-wrap">
                                                <div class="input_field">
                                                    <input type="text" name="coupon-code" class="input-text"
                                                        id="coupon-code" value="" placeholder="Enter code" />
                                                </div>
                                                <div class="btn-wrap">
                                                    <button type="submit" name="apply-coupon" class="cust-btn">
                                                        Apply coupon
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- When the coupon code is not correct then this "coupon-validation-wrap" structure block must be shown, otherwise it will not be displayed -->
                                            <div class="coupon-validation-wrap">
                                                <p class="coupon-error-notice">
                                                    Coupon "123" does not exist!
                                                </p>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="product-cart-total-data-col">
                                <div class="cart-collaterals">
                                    <div class="cart_totals">
                                        <h2 class="title title-h4">Cart totals</h2>
                                        <div class="tbl-inner-wrap hide_scrollbar">
                                            <table class="tbl-main cart-total-tbl">
                                                <tbody>
                                                    <tr class="cart-subtotal">
                                                        <th>Subtotal</th>
                                                        <td class="product-subtotal" data-title="Subtotal">
                                                            <span class="prod-amount">₹1800</span>
                                                        </td>
                                                    </tr>
                                                    <tr class="shipping-totals">
                                                        <th>Shipping</th>
                                                        <td class="shipping-subtotal" data-title="Shipping">
                                                            <span class="shipping-amount">Free shipping</span>
                                                        </td>
                                                    </tr>
                                                    <tr class="order-total">
                                                        <th>Total</th>
                                                        <td data-title="Total">
                                                            <strong><span class="prod-amount">₹1800</span></strong>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="proceed-to-checkout">
                                            <a href="checkout.php" class="checkout-button cust-btn">
                                                Proceed to checkout</a>
                                        </div>
                                        <!-- Whenever anything gets updated, this class "loading" [EX:- class="loading loader-wrapper" ] needs to be added on click of the button and after the action is updated, the class needs to be removed also. -->
                                        <div class="loader-wrapper"></div>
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