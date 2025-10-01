<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <title>Checkout | Nirvi Collection</title>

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
                                <img src="images/keyboard_arrow_right-black.svg" alt="Arrow Icon" /> </span>Checkout
                        </nav>
                        <div class="notices-wrapper notice-group-list">
                            <div class="action-message">
                                <div class="action-msg-info">
                                    <div class="msg-icon">
                                        <img src="images/info_circle_error.svg" alt="check" />
                                    </div>
                                    <ul class="error-list">
                                        <li>
                                            <strong>Billing First name</strong> is a required field.
                                        </li>
                                        <li>
                                            <strong>Billing Last name</strong> is a required field.
                                        </li>
                                        <li>
                                            <strong>Billing Street address</strong> is a required
                                            field.
                                        </li>
                                        <li>
                                            <strong>Billing Town / City</strong> is a required
                                            field.
                                        </li>
                                        <li>
                                            <strong>Billing Email address</strong> is a required
                                            field.
                                        </li>
                                        <li>
                                            <strong>Billing Postal code</strong> is a required
                                            field.
                                        </li>
                                        <li>
                                            No shipping method has been selected. Please double
                                            check your address, or contact us if you need any help.
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="checkout-sec">
                    <div class="container">
                        <div class="inner-wrap">
                            <form class="checkout-form" action="" name="checkout" method="post" aria-label="Checkout">
                                <div class="cust-details-form-col">
                                    <div class="sec-inner-head">
                                        <h1 class="title title-h4">Billing details</h1>
                                    </div>

                                    <div class="form-field-row-wrapper">
                                        <div class="form-field-row default-fields">
                                            <div class="form-field-wrap">
                                                <div class="input_field input_field_col3">
                                                    <div class="input_field">
                                                        <label for="" class="input_label"><span> First Name </span>
                                                            <span class="requred">*</span></label>
                                                        <input id="" type="text" placeholder="" />
                                                    </div>

                                                    <div class="input_field error">
                                                        <label for="" class="input_label"><span> Last Name </span>
                                                            <span class="requred">*</span></label>
                                                        <input id="" type="text" placeholder="" />
                                                        <p class="msg_box">This fiels is requried</p>
                                                    </div>

                                                    <div class="input_field">
                                                        <label for="" class="input_label"><span> Company name 
                                                            </span><span class="optional">(optional)</span></label>
                                                        <input id="" type="text" placeholder="" />
                                                    </div>
                                                </div>

                                                <div class="input_field">
                                                    <label for="" class="input_label"><span> Street address </span>
                                                        <span class="requred">*</span></label>
                                                    <input id="" type="text" placeholder="" />
                                                </div>

                                                <div class="input_field input_field_col3">
                                                    <div class="cust_dropdown_wrap input_field" style="z-index: 3">
                                                        <label for="" class="input_label"><span> Country / Region 
                                                            </span>
                                                            <span class="requred">*</span></label>
                                                        <div class="drop-down">
                                                            <div class="selected">
                                                                <a href="javascript:void(0);"><span
                                                                        class="filter_title">
                                                                        Select Country
                                                                    </span></a>
                                                            </div>
                                                            <div class="options">
                                                                <div class="drop-options-wrapper hide_scrollbar">
                                                                    <ul class="seasons-select country-select"
                                                                        id="country-select">
                                                                        <li>
                                                                            <a data_value="1" href="#0"> India </a>
                                                                        </li>
                                                                        <li>
                                                                            <a data_value="2" href="#0">
                                                                                Albania
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a data_value="3" href="#0"> Bhutan </a>
                                                                        </li>
                                                                        <li>
                                                                            <a data_value="4" href="#0"> Canada </a>
                                                                        </li>
                                                                        <li>
                                                                            <a data_value="4" href="#0">
                                                                                United States (US)
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="cust_dropdown_wrap input_field">
                                                        <label for="" class="input_label"><span> State </span>
                                                            <span class="requred">*</span></label>
                                                        <div class="drop-down">
                                                            <div class="selected">
                                                                <a href="javascript:void(0);"><span
                                                                        class="filter_title">
                                                                        Select State
                                                                    </span></a>
                                                            </div>
                                                            <div class="options">
                                                                <div class="drop-options-wrapper hide_scrollbar">
                                                                    <ul class="seasons-select" id="seasons-select">
                                                                        <li>
                                                                            <a data_value="1" href="#0">
                                                                                Gujarat
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a data_value="2" href="#0"> Berat </a>
                                                                        </li>
                                                                        <li>
                                                                            <a data_value="3" href="#0">
                                                                                Thimphu
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a data_value="4" href="#0">
                                                                                Manitoba
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a data_value="4" href="#0">
                                                                                California
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="input_field">
                                                        <label for="" class="input_label"><span> Town / City 
                                                            </span><span class="requred">*</span></label>
                                                        <input id="" type="text" placeholder="" />
                                                    </div>
                                                </div>

                                                <div class="input_field">
                                                    <label for="" class="input_label"><span> Email address  </span>
                                                        <span class="requred">*</span></label>
                                                    <input id="" type="email" placeholder="" />
                                                </div>

                                                <div class="input_field input_field_col2">
                                                    <div class="input_field">
                                                        <label for="" class="input_label"><span> Phone </span>
                                                            <span class="requred">*</span></label>
                                                        <input id="" type="tel" placeholder="" />
                                                    </div>

                                                    <div class="input_field">
                                                        <label for="" class="input_label"><span> Postcode / ZIP </span>
                                                            <span class="requred">*</span></label>
                                                        <input id="" type="text" placeholder="" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-field-row diffrent-address-fields">
                                            <div class="diffrent-inner-address">
                                                <div class="diffrent-address-checkbox">
                                                    <label class="checkbox-text-field">
                                                        <input id="ship-to-different-address" type="checkbox" name=""
                                                            value="Ship to a different address?"
                                                            class="filter-input diff-address-filter" />
                                                        Ship to a different address?
                                                    </label>
                                                </div>
                                                <div id="diff-address-field-list" class="form-field-wrap">
                                                    <div class="input_field input_field_col3">
                                                        <div class="input_field">
                                                            <label for="" class="input_label"><span> First Name </span>
                                                                <span class="requred">*</span></label>
                                                            <input id="" type="text" placeholder="" />
                                                        </div>

                                                        <div class="input_field error">
                                                            <label for="" class="input_label"><span> Last Name </span>
                                                                <span class="requred">*</span></label>
                                                            <input id="" type="text" placeholder="" />
                                                            <!-- <p class="msg_box">This fiels is requried</p> -->
                                                        </div>

                                                        <div class="input_field">
                                                            <label for="" class="input_label"><span> Company name 
                                                                </span><span class="optional">(optional)</span></label>
                                                            <input id="" type="text" placeholder="" />
                                                        </div>
                                                    </div>

                                                    <div class="input_field">
                                                        <label for="" class="input_label"><span> Street address </span>
                                                            <span class="requred">*</span></label>
                                                        <input id="" type="text" placeholder="" />
                                                    </div>

                                                    <div class="input_field input_field_col3">
                                                        <div class="cust_dropdown_wrap input_field" style="z-index: 3">
                                                            <label for="" class="input_label"><span> Country / Region 
                                                                </span>
                                                                <span class="requred">*</span></label>
                                                            <div class="drop-down">
                                                                <div class="selected">
                                                                    <a href="javascript:void(0);"><span
                                                                            class="filter_title">
                                                                            Select Country
                                                                        </span></a>
                                                                </div>
                                                                <div class="options">
                                                                    <div class="drop-options-wrapper hide_scrollbar">
                                                                        <ul class="seasons-select country-select"
                                                                            id="country-select">
                                                                            <li>
                                                                                <a data_value="1" href="#0">
                                                                                    India
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a data_value="2" href="#0">
                                                                                    Albania
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a data_value="3" href="#0">
                                                                                    Bhutan
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a data_value="4" href="#0">
                                                                                    Canada
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a data_value="4" href="#0">
                                                                                    United States (US)
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="cust_dropdown_wrap input_field">
                                                            <label for="" class="input_label"><span> State </span>
                                                                <span class="requred">*</span></label>
                                                            <div class="drop-down">
                                                                <div class="selected">
                                                                    <a href="javascript:void(0);"><span
                                                                            class="filter_title">
                                                                            Select State
                                                                        </span></a>
                                                                </div>
                                                                <div class="options">
                                                                    <div class="drop-options-wrapper hide_scrollbar">
                                                                        <ul class="seasons-select" id="seasons-select">
                                                                            <li>
                                                                                <a data_value="1" href="#0">
                                                                                    Gujarat
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a data_value="2" href="#0">
                                                                                    Berat
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a data_value="3" href="#0">
                                                                                    Thimphu
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a data_value="4" href="#0">
                                                                                    Manitoba
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a data_value="4" href="#0">
                                                                                    California
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="input_field">
                                                            <label for="" class="input_label"><span> Town / City 
                                                                </span><span class="requred">*</span></label>
                                                            <input id="" type="text" placeholder="" />
                                                        </div>
                                                    </div>

                                                    <div class="input_field">
                                                        <label for="" class="input_label"><span> Postcode / ZIP </span>
                                                            <span class="requred">*</span></label>
                                                        <input id="" type="text" placeholder="" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="additional-fields">
                                                <div class="sec-inner-head">
                                                    <h2 class="title title-h4">
                                                        Additional information
                                                    </h2>
                                                </div>
                                                <div class="additional-field-wrap">
                                                    <div class="input_field">
                                                        <label for="" class="input_label"><span>Order notes </span>
                                                            <span class="optional">(optional)</span></label>
                                                        <textarea name="" class="input-text" id=""
                                                            placeholder="Add any special instructions for your order here (Ex. special notes for delivery)."></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="order-review-col">
                                    <div class="sec-inner-head">
                                        <h2 class="title title-h4">Order Summery</h2>
                                    </div>
                                    <div class="checkout-review-order">
                                        <div class="tbl-inner-wrap hide_scrollbar">
                                            <table class="tbl-main shop-table order-summery-tbl">
                                                <tbody>
                                                    <tr class="cart-tbl-item">
                                                        <td class="product-name" data-title="Product">
                                                            <a class="product_thumbnail" href="single-details.php">
                                                                <div class="cart_prod_img">
                                                                    <img src="images/Product/NJ017/NJ0017-Kurti_Front.jpeg"
                                                                        alt="Banner" />
                                                                </div>
                                                            </a>
                                                            <p class="prod_name">
                                                                Utsa Beige Botanical Design A-Line Kurta
                                                                <span class="checkout-prod-qty">
                                                                    <span class="checkout-prod-qty-x">×</span>2</span>
                                                            </p>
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
                                                        <td class="product-subtotal" data-title="Subtotal">
                                                            <span class="prod-amount">₹600</span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr class="cart-subtotal">
                                                        <th>Subtotal</th>
                                                        <td class="product-subtotal" data-title="Subtotal">
                                                            <span class="prod-amount">₹2400</span>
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
                                                            <strong><span class="prod-amount">₹2400</span></strong>
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                        <div class="checkout-payment">
                                            <ul class="payment-methods-wrap">
                                                <li class="payment-method-item payment-method-cod">
                                                    <input id="payment-cod" type="radio" name="payment-method"
                                                        value="cod" class="filter-input cod-payment-filter" />
                                                    <label for="payment-cod" class="radio-field-text">Cash on
                                                        delivery</label>
                                                    <div class="payment-method-infobox cod-info-box">
                                                        <div class="payment-method-infobox-inner">
                                                            <p>Pay with cash when your order arrives.</p>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="payment-method-item payment-method-card">
                                                    <input id="payment-card" type="radio" name="payment-method"
                                                        value="cod" class="filter-input card-payment-filter" />
                                                    <label for="payment-card" class="radio-field-text">Your personal
                                                        information will be used to process
                                                        your order, support your shopping experience, and
                                                        for other purposes described in our
                                                        <a href="privacy-policy.php">Privacy Policy</a>.</label>
                                                    <div class="payment-method-infobox card-info-box">
                                                        <div class="payment-method-infobox-inner">
                                                            <p>Card Details</p>
                                                            <fieldset>
                                                                <div class="input_field">
                                                                    <input id="card-number" type="text"
                                                                        placeholder="Card Number" maxlength="16"
                                                                        class="card-input" />
                                                                </div>
                                                                <div class="input_field input_field_col2">
                                                                    <div
                                                                        class="month-year-field input_field input_field_col2">
                                                                        <div class="input_field">
                                                                            <input id="card-mm" type="text"
                                                                                placeholder="MM" maxlength="2"
                                                                                class="card-input" />
                                                                        </div>
                                                                        <div class="input_field">
                                                                            <input id="card-yyyy" type="text"
                                                                                placeholder="YYYY" maxlength="4"
                                                                                class="card-input" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="cvv-field input_field">
                                                                        <div class="input_field">
                                                                            <input id="card-cvv" type="text"
                                                                                placeholder="CVV" maxlength="3"
                                                                                class="card-input" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                            <div class="validation-box">
                                                                <ul class="validation-list"></ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="place-order-row">
                                            <button class="cust-btn" type="submit" name="" value="">
                                                Proceed to Payment
                                            </button>
                                        </div>
                                        <!-- Whenever anything gets updated, this class "loading" [EX:- class="loading loader-wrapper" ] needs to be added on click of the button and after the action is updated, the class needs to be removed also. -->
                                        <div class="loader-wrapper"></div>
                                    </div>
                                </div>
                            </form>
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