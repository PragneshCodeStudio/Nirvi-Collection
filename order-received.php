<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <title>Order Rreceived | Nirvi Collection</title>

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
                            <a href="checkout.php">Checkout</a>
                            <span class="breadcrumb-separator">
                                <img src="images/keyboard_arrow_right-black.svg" alt="Arrow Icon" />
                            </span>Order-Received
                        </nav>
                    </div>
                </section>

                <section class="thankyou-sec">
                    <div class="container">
                        <div class="sec-head center order-notice-head">
                            <h1 class="title title-h2">
                                Thank you. <br />
                                Your order has been received.
                            </h1>
                        </div>
                        <div class="order-details-wrap">
                            <ul class="order-details-list">
                                <li class="order-details-item">
                                    Order number:
                                    <p><strong>1478</strong></p>
                                </li>
                                <li class="order-details-item">
                                    Date:
                                    <p><strong>14 September, 2025</strong></p>
                                </li>
                                <li class="order-details-item">
                                    Total:
                                    <p><strong>₹2400</strong></p>
                                </li>
                                <li class="order-details-item">
                                    Payment method:
                                    <p><strong>Cash on delivery</strong></p>
                                </li>
                            </ul>
                        </div>
                        <div class="order-sub-notice">
                            <p>Pay with cash when your order arrives.</p>
                        </div>
                        <div class="order-info-wrapper">
                            <div class="sec-head center">
                                <h2>Order Details</h2>
                            </div>
                            <div class="order-summary-grid">
                                <div class="order-details-address-block">
                                    <div class="order-summary-box address-block">
                                        <div class="order-summary-box-inner">
                                            <div class="order-summary-box-head">
                                                <h3 class="title title-h5">Billing Address</h3>
                                            </div>
                                            <div class="order-address-info">
                                                <div class="name-address">
                                                    <p class="cust-name">Demon Hunter</p>
                                                    <p class="address-data">
                                                        A-07, Naheru Nagar, Surat 395005
                                                    </p>
                                                </div>
                                                <div class="order-data">
                                                    <p>
                                                        <strong>Email:</strong>
                                                        <span>test@gmail.com</span>
                                                    </p>
                                                    <p>
                                                        <strong>Phone:</strong> <span>9879879870</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="order-summary-box address-block">
                                        <div class="order-summary-box-inner">
                                            <div class="order-summary-box-head">
                                                <h3 class="title title-h5">Shipping Address</h3>
                                            </div>
                                            <div class="order-address-info">
                                                <div class="name-address">
                                                    <p class="cust-name">Demon Hunter</p>
                                                    <p class="address-data">
                                                        A-07, Naheru Nagar, Surat 395005
                                                    </p>
                                                </div>
                                                <div class="order-data">
                                                    <p>
                                                        <strong>Email:</strong>
                                                        <span>test@gmail.com</span>
                                                    </p>
                                                    <p>
                                                        <strong>Phone:</strong> <span>9879879870</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="order-meta-block">
                                    <div class="order-summary-box-inner">
                                        <div class="order-data">
                                            <div class="order-data-head">
                                                <div class="order-id">
                                                    <strong>Order ID:</strong> <span> #1478</span>
                                                </div>

                                                <div class="payment-method">
                                                    <strong>Payment Method:</strong>
                                                    <span>Cash on delivery</span>
                                                </div>
                                            </div>

                                            <div class="order-data-list">
                                                <p>
                                                    <strong>Subtotal:</strong>
                                                    <span class="prod-price">₹2400</span>
                                                </p>

                                                <p>
                                                    <strong>Discount:</strong>
                                                    <span><span class="woocommerce-Price-amount amount"><bdi><span
                                                                    class="woocommerce-Price-currencySymbol">$</span>0.00</bdi></span></span>
                                                </p>

                                                <p><strong>Shipping:</strong> <span>Free</span></p>
                                                <p class="total-amount">
                                                    <strong>Total:</strong>
                                                    <span class="prod-price">₹2400</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="order-status-tracker">
                                <div class="status-step active">
                                    <span>01</span>
                                    <p>Order received</p>
                                </div>
                                <div class="status-step active">
                                    <span>02</span>
                                    <p>Processing</p>
                                </div>
                                <div class="status-step">
                                    <span>03</span>
                                    <p>On the way</p>
                                </div>
                                <div class="status-step">
                                    <span>04</span>
                                    <p>Delivered</p>
                                </div>
                            </div>
                            <div class="tbl-inner-wrap hide_scrollbar">
                                <table class="tbl-main shop-table">
                                    <thead>
                                        <tr>
                                            <th class="product-name">Product</th>
                                            <th class="product-price">Price</th>
                                            <th class="product-quantity">Quantity</th>
                                            <th class="product-subtotal">Subtotal</th>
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
                                                <span class="checkout-prod-qty">
                                                    <span class="checkout-prod-qty-x">×</span>2</span>
                                            </td>

                                            <td class="product-subtotal" data-title="Subtotal">
                                                <span class="prod-amount">₹1200</span>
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
                                                <span class="checkout-prod-qty">
                                                    <span class="checkout-prod-qty-x">×</span>1</span>
                                            </td>

                                            <td class="product-subtotal" data-title="Subtotal">
                                                <span class="prod-amount">₹600</span>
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
                                                <span class="checkout-prod-qty">
                                                    <span class="checkout-prod-qty-x">×</span>1</span>
                                            </td>

                                            <td class="product-subtotal" data-title="Subtotal">
                                                <span class="prod-amount">₹600</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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