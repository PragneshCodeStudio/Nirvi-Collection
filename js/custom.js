jQuery(document).ready(function ($) {
  /* ==== START FAQ SECTION CODE ==== */
  function initFAQ() {
    const faqItems = document.querySelectorAll(".faq-item");

    // If no elements found, just exit silently
    if (!faqItems.length) {
      return;
    }

    faqItems.forEach((item) => {
      item.addEventListener("click", () => {
        // Remove 'active' class from all items except the clicked one
        faqItems.forEach((el) => {
          if (el !== item) {
            el.classList.remove("active");
          }
        });

        // Toggle 'active' class on the clicked item
        item.classList.toggle("active");
      });
    });
  }
  /* ==== END FAQ SECTION CODE ==== */

  /* ==== START CARD INPUT VALIDATION ==== */
  function initCardValidation() {
    const $validationBox = $(".validation-box");
    const $validationList = $(".validation-box ul");

    // Hide validation box by default
    $validationBox.hide();

    // Store errors
    let validationErrors = {};

    function updateValidationBox() {
      const errors = Object.values(validationErrors).filter(
        (msg) => msg !== ""
      );
      if (errors.length > 0) {
        $validationList.html(errors.map((msg) => `<li>${msg}</li>`).join(""));
        $validationBox.stop(true, true).fadeIn(200);
      } else {
        $validationBox.fadeOut(200, function () {
          $validationList.empty();
        });
      }
    }

    function setError(field, msg) {
      validationErrors[field] = msg;
      updateValidationBox();
    }

    function clearError(field) {
      validationErrors[field] = "";
      updateValidationBox();
    }

    // Card number - only numbers, max 16
    if ($("#card-number").length) {
      $("#card-number").on("input blur", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 16);

        if ($(this).val().length < 16) {
          setError("card-number", "Card number must be 16 digits.");
        } else {
          clearError("card-number");
        }
      });
    }

    // Expiry MM - only numbers, max 2, value 01-12
    if ($("#card-mm").length) {
      $("#card-mm").on("input blur", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 2);
        const mm = parseInt(this.value, 10);

        if (mm > 12) this.value = "12";

        if (!this.value || mm < 1 || mm > 12) {
          setError("card-mm", "Enter a valid month (01–12).");
        } else {
          clearError("card-mm");
        }

        validateExpiry();
      });
    }

    // Expiry YYYY - only numbers, max 4, not less than current year
    if ($("#card-yyyy").length) {
      $("#card-yyyy").on("input blur", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 4);

        const currentYear = new Date().getFullYear();
        const yyyy = parseInt(this.value, 10);

        if (this.value.length === 4 && yyyy < currentYear) {
          setError("card-yyyy", "Expiry year cannot be in the past.");
        } else if (this.value.length < 4) {
          setError("card-yyyy", "Enter a valid 4-digit year.");
        } else {
          clearError("card-yyyy");
        }

        validateExpiry();
      });
    }

    // CVV - only numbers, max 3
    if ($("#card-cvv").length) {
      $("#card-cvv").on("input blur", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 3);

        if ($(this).val().length < 3) {
          setError("card-cvv", "CVV must be 3 digits.");
        } else {
          clearError("card-cvv");
        }
      });
    }

    // Optional: auto focus to next input
    $(".card-input").on("input", function () {
      if (this.value.length === this.maxLength) {
        $(this).closest(".input_field").next().find("input").focus();
      }

      if ($(this).attr("id") === "card-mm") {
        validateExpiry();
      }
    });

    /* ==== Helper: Expiry Month + Year Combined Validation ==== */
    function validateExpiry() {
      const mm = parseInt($("#card-mm").val(), 10);
      const yyyy = parseInt($("#card-yyyy").val(), 10);

      if (!isNaN(mm) && !isNaN(yyyy) && mm > 0 && yyyy > 0) {
        const now = new Date();
        const currentMonth = now.getMonth() + 1;
        const currentYear = now.getFullYear();

        if (yyyy < currentYear || (yyyy === currentYear && mm < currentMonth)) {
          setError("card-expiry", "Expiry date cannot be in the past.");
        } else {
          clearError("card-expiry");
        }
      }
    }
  }
  /* ==== END CARD INPUT VALIDATION ==== */

  /* ==== START SHOW/HIDE PAYMENT METHOD INFOBOX BASED ON RADIO ==== */
  function initPaymentMethodToggle() {
    if (
      $(".payment-methods-wrap input[type=radio][name=payment-method]")
        .length &&
      $(".payment-method-infobox").length
    ) {
      const $radios = $(
        ".payment-methods-wrap input[type=radio][name=payment-method]"
      );
      const $infoBoxes = $(".payment-method-infobox");

      // Hide all infoboxes by default
      $infoBoxes.hide().css("width", "100%");

      // Show infobox if any radio is already checked (on page load/refresh)
      const $checked = $radios.filter(":checked");
      if ($checked.length) {
        $checked
          .siblings(".payment-method-infobox")
          .show() // show instantly (no animation on load)
          .css("width", "100%");
      }

      // On radio change
      $radios.on("change", function () {
        $infoBoxes.stop(true, true).slideUp("slow").css("width", "100%"); // hide all
        $(this)
          .siblings(".payment-method-infobox")
          .stop(true, true)
          .slideDown("slow")
          .css("width", "100%"); // show selected
      });
    }
  }
  /* ==== END SHOW/HIDE PAYMENT METHOD INFOBOX BASED ON RADIO ==== */

  /* ==== START HIDE/SHOW DIFFERENT ADDRESS FIELD ON CHECKBOX ==== */
  function initDifferentAddressToggle() {
    if (
      $("#ship-to-different-address").length &&
      $("#diff-address-field-list").length
    ) {
      const $checkbox = $("#ship-to-different-address");
      const $fields = $("#diff-address-field-list");

      // Always reset to hidden first
      $fields.hide().css("width", "100%");

      // On page load: if already checked, show instantly
      if ($checkbox.is(":checked")) {
        $fields.show().css("width", "100%");
      }

      // Toggle on checkbox change
      $checkbox.on("change", function () {
        if ($checkbox.is(":checked")) {
          $fields.stop(true, true).slideDown("slow").css("width", "100%");
        } else {
          $fields.stop(true, true).slideUp("slow").css("width", "100%");
        }
      });
    }
  }
  /* ==== END HIDE/SHOW DIFFERENT ADDRESS FIELD ON CHECKBOX ==== */

  /* =====  START PRODUCT ZOOM EFFECT JS CODE ===== */
  function initProductZoom() {
    // toggle zoom ON/OFF by button
    $(document).on("click", ".zoom-in-out-btn", function (e) {
      e.preventDefault();
      const $btn = $(this);
      const $slider = $btn.closest(".single-product-details-slider");

      // toggle container class
      $slider.toggleClass("active-zoom");
      const isOn = $slider.hasClass("active-zoom");

      // if turning OFF → reset transforms
      if (!isOn) {
        $slider.find(".img-wrap").removeClass("zoom-active");
        $slider.find(".img-wrap img").css({
          transform: "scale(1)",
          "transform-origin": "center center",
        });
      }
    });

    // hover handlers (run only if slider has active-zoom)
    $(".single-product-details-slider .img-wrap").each(function () {
      const $wrap = $(this);
      const $img = $wrap.find("img");
      let isZoomed = false;

      $wrap.on("mouseenter", function () {
        const $slider = $wrap.closest(".single-product-details-slider");
        if (!$slider.hasClass("active-zoom")) return;
        isZoomed = true;
        $wrap.addClass("zoom-active");
        $img.css("transform", "scale(2)"); // zoom factor
      });

      $wrap.on("mousemove", function (e) {
        if (!isZoomed) return;
        const $slider = $wrap.closest(".single-product-details-slider");
        if (!$slider.hasClass("active-zoom")) return;

        const rect = this.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        $img.css("transform-origin", `${x}% ${y}%`);
      });

      $wrap.on("mouseleave", function () {
        if (!isZoomed) return;
        const $slider = $wrap.closest(".single-product-details-slider");
        if (!$slider.hasClass("active-zoom")) return;

        isZoomed = false;
        $wrap.removeClass("zoom-active");
        $img.css({
          transform: "scale(1)",
          "transform-origin": "center center",
        });
      });
    });
  }
  /* =====  END PRODUCT ZOOM EFFECT JS CODE ===== */

  /* =====  START QTY-PLUS-MINUS JS CODE ===== */
  function initQtyButtons() {
    const num = (v, fallback) => {
      const n = parseInt(v, 10);
      return Number.isFinite(n) ? n : fallback;
    };

    document.querySelectorAll(".qty-inner-wrap").forEach((wrap) => {
      const input = wrap.querySelector("input.qty");
      const minus = wrap.querySelector(".btn-minus");
      const plus = wrap.querySelector(".btn-plus");

      // Defaults if attributes are missing
      const min = num(input.getAttribute("min"), 1);
      const step = num(input.getAttribute("step"), 1);
      const hasMaxAttr = input.hasAttribute("max");
      const max = hasMaxAttr
        ? num(input.getAttribute("max"), Infinity)
        : Infinity;

      const parseVal = () => {
        const n = num(input.value, NaN);
        return Number.isFinite(n) ? n : min;
      };

      const clamp = (n) => Math.min(Math.max(n, min), max);

      const setVal = (n, trigger = true) => {
        const v = clamp(n);
        input.value = String(v);
        if (trigger)
          input.dispatchEvent(new Event("change", { bubbles: true }));
        updateDisabled();
      };

      function updateDisabled() {
        const v = parseVal();
        minus.classList.toggle("is-disabled", v <= min);
        plus.classList.toggle("is-disabled", v >= max && Number.isFinite(max));
      }

      // Click handlers
      minus.addEventListener("click", () => setVal(parseVal() - step));
      plus.addEventListener("click", () => setVal(parseVal() + step));

      // 1) Block non-digits on keydown (allow navigation keys)
      input.addEventListener("keydown", (e) => {
        const allowKeys = [
          "Backspace",
          "Delete",
          "Tab",
          "Escape",
          "Enter",
          "ArrowLeft",
          "ArrowRight",
          "Home",
          "End",
        ];
        if (allowKeys.includes(e.key)) return;
        if (/^\d$/.test(e.key)) return; // only 0-9
        e.preventDefault();
      });

      // 2) Sanitize pasted/dragged text
      input.addEventListener("input", () => {
        // keep only digits
        const cleaned = input.value.replace(/\D+/g, "");
        input.value = cleaned;
      });

      // 3) On blur, normalize to min if empty/invalid and clamp to bounds
      input.addEventListener("blur", () => setVal(parseVal()));

      // Init state
      if (!input.value) input.value = String(min);
      updateDisabled();
    });
  }
  /* =====  END QTY-PLUS-MINUS JS CODE ===== */

  /* =====  START CUSTOM DROPDOWN CODE ===== */
  function initCustomDropdown() {
    if ($(".drop-down").length) {
      // Toggle dropdown on click
      $(".drop-down .selected a").on("click", function (e) {
        e.preventDefault();
        $(this).parents(".drop-down").toggleClass("show");
      });

      // Select option and update text
      $(".drop-down .options ul li a").on("click", function (e) {
        e.preventDefault();
        var text = $(this).html();
        $(this).closest(".drop-down").find(".selected a span").html(text);
        $(this).closest(".drop-down").removeClass("show");
      });

      // Hide if clicked outside
      $(document).on("click", function (e) {
        if (!$(e.target).closest(".drop-down").length) {
          $(".drop-down").removeClass("show");
        }
      });
    }
  }
  /* =====  END CUSTOM DROPDOWN CODE ===== */

  /* =====  START PRICE RANGE SLIDER CODE ===== */
  function initPriceRangeSlider() {
    if ($("#price-slider").length) {
      const priceSlider = document.getElementById("price-slider");

      noUiSlider.create(priceSlider, {
        start: [10, 120],
        connect: true,
        range: { min: 0, max: 250 },
        step: 1,
        tooltips: true,
        format: {
          to: (v) => Math.round(v),
          from: (v) => Math.round(v),
        },
      });

      priceSlider.noUiSlider.on("update", function (values) {
        $("#price-min").val(values[0]);
        $("#price-max").val(values[1]);
        $("#price-label").text(`₹${values[0]} — ₹${values[1]}`);
      });
    }
  }
  /* ===== END PRICE RANGE SLIDER CODE =====  */

  /* ===== START FILTER DROPDOWN OPEN/CLOSE CODE ===== */
  function initFilterDropdown() {
    const filterToggles = document.querySelectorAll(
      ".filter-sidebar .filter-title"
    );

    if (!filterToggles.length) return;

    // Toggle on click
    filterToggles.forEach((filterToggle) => {
      const parent = filterToggle.parentElement;

      if (parent) {
        filterToggle.addEventListener("click", () => {
          const isMobile = window.innerWidth <= 767;

          if (isMobile) {
            // Accordion style → close others first
            filterToggles.forEach((otherToggle) => {
              const otherParent = otherToggle.parentElement;
              if (otherParent && otherParent !== parent) {
                otherParent.classList.remove("show-option");
              }
            });
          }

          // Toggle clicked one
          parent.classList.toggle("show-option");
        });
      }
    });
  }
  /* ===== END FILTER DROPDOWN OPEN/CLOSE CODE ===== */

  /* ===== START ACTIVE LINK HIGHLIGHT ===== */
  function initActiveLinkHighlight() {
    let url =
      window.location.pathname === "/"
        ? "/index.php"
        : window.location.pathname;
    const urlRegExp = new RegExp(url.replace(/\/$/, "") + "$");

    jQuery(".navigation ul li a, .menu_link li a").each(function () {
      if (urlRegExp.test(this.href.replace(/\/$/, ""))) {
        jQuery(this).parent("li").addClass("active");
      }
    });
  }
  /* ===== END ACTIVE LINK HIGHLIGHT ===== */

  /* ===== START HEADER STICKY ON SCROLL ===== */
  function initStickyHeader() {
    jQuery(window).on("scroll", function () {
      jQuery(".header").toggleClass("fixed", jQuery(this).scrollTop() > 50);
    });
  }
  /* ===== END HEADER STICKY ON SCROLL ===== */

  /* ===== START DRAWERS (MENU/SEARCH/CART) + MULTI-MODAL ===== */
  function initDrawersAndModals() {
    /* ---------- Drawer mapping ---------- */
    const drawerMap = {
      open_drower: ".navigation", // hamburger/menu
      show_drower: ".search_drower", // search
      show_cart_drower: ".cart_drower", // cart
    };

    /* ---------- Utils ---------- */
    function getActiveDrawer($header, toggleClass) {
      const sel = drawerMap[toggleClass];
      const $el = sel ? jQuery(sel) : $header;
      return $el && $el.length ? $el : $header;
    }

    function anyDrawerOpen($header) {
      return (
        $header.hasClass("open_drower") ||
        $header.hasClass("show_drower") ||
        $header.hasClass("show_cart_drower")
      );
    }

    /* ---------- Drawers: toggle handlers ---------- */
    function bindDrawer(triggerSelector, toggleClass) {
      jQuery(document).on("click", triggerSelector, function (e) {
        e.preventDefault();
        const $header = jQuery(this).parents(".header");
        $header.toggleClass(toggleClass);

        if ($header.hasClass(toggleClass)) {
          jQuery("body").addClass("no_scroll"); // ✅ body scroll lock
        } else {
          if (!anyDrawerOpen($header)) {
            jQuery("body").removeClass("no_scroll"); // ✅ body scroll unlock
          }
        }
      });
    }

    bindDrawer(".hamberger a", "open_drower");
    bindDrawer(".search", "show_drower");
    bindDrawer(".cart_link a", "show_cart_drower");

    // Common drawer close buttons
    jQuery(document).on("click", ".close", function () {
      const $header = jQuery(this).closest(".header");
      $header.removeClass("open_drower show_drower show_cart_drower");
      jQuery("body").removeClass("no_scroll"); // ✅ unlock on close
    });

    // Outside click closes specific drawers
    jQuery(document).on("click", function (e) {
      const $target = jQuery(e.target);
      const $header = jQuery(".header");

      if ($target.hasClass("navigation")) {
        $header.removeClass("open_drower");
      }
      if ($target.hasClass("main-wrap")) {
        $header.removeClass("show_cart_drower");
      }

      if (!anyDrawerOpen($header)) {
        jQuery("body").removeClass("no_scroll"); // ✅ unlock when nothing open
      }
    });

    /* ---------- Multi-Modal: open/close ---------- */
    function openModal($modal) {
      if (!$modal || !$modal.length) return;
      $modal.addClass("show-modal").attr("aria-hidden", "false");
      jQuery("body").addClass("no_scroll"); // ✅ lock
    }

    function closeModal($modal) {
      if (!$modal || !$modal.length) return;
      $modal.removeClass("show-modal").attr("aria-hidden", "true");
      jQuery("body").removeClass("no_scroll"); // ✅ unlock
    }

    // OPEN via generic triggers
    jQuery(document).on("click", ".modal-trigger", function (e) {
      e.preventDefault();
      const sel = jQuery(this).data("target");
      const $modal = jQuery(sel);
      openModal($modal);
    });

    // (Optional) Backward-compat: specific trigger for size guide
    jQuery(document).on("click", ".size-guide-trigger", function (e) {
      e.preventDefault();
      const $modal = jQuery(".prod-size-guide-modal");
      openModal($modal);
    });

    // CLOSE: close button & overlay
    jQuery(document).on(
      "click",
      ".modal .modal-close, .modal .modal-overlay",
      function (e) {
        e.preventDefault();
        closeModal(jQuery(this).closest(".modal"));
      }
    );

    // Prevent overlay-close when clicking inside modal content
    jQuery(document).on("click", ".modal .modal-inner", function (e) {
      e.stopPropagation();
    });

    // CLOSE: Esc key closes all open modals
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") {
        jQuery(".modal.show-modal").each(function () {
          closeModal(jQuery(this));
        });
      }
    });
  }
  /* ===== END DRAWERS (MENU/SEARCH/CART) + MULTI-MODAL ===== */

  /* START ALL TYPE SLIDER CODE */
  function initSliders() {
    var swiper = new Swiper(".hero-slider", {
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      loop: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
    });

    var swiper2 = new Swiper(".card-slider", {
      slidesPerView: 5,
      spaceBetween: 8,
      loop: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      breakpoints: {
        0: {
          slidesPerView: 1,
        },
        376: {
          slidesPerView: 2,
        },
        768: {
          slidesPerView: 3,
        },
        992: {
          slidesPerView: 4,
        },
        1440: {
          slidesPerView: 5,
        },
      },
    });

    var swiper3 = new Swiper(".img-card-slider-wrapper", {
      slidesPerView: 1,
      spaceBetween: 0,
      loop: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      // autoplay: {
      //   delay: 2500,
      //   disableOnInteraction: false,
      // },
    });

    var swiper3b = new Swiper(".single-product-details-slider", {
      slidesPerView: 1,
      spaceBetween: 0,
      loop: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });

    var swiper4 = new Swiper(".single-product-thumbs-slider", {
      loop: false,
      spaceBetween: 8,
      slidesPerView: 4,
      freeMode: true,
      watchSlidesProgress: true,
      slideToClickedSlide: true,
      pagination: {
        el: ".thumbs-pagination",
        clickable: true,
      },
      breakpoints: {
        0: {
          slidesPerView: 3,
        },
        376: {
          slidesPerView: 4,
        },
        768: {
          slidesPerView: 3,
        },
        992: {
          slidesPerView: 4,
        },
      },
    });

    var swiper5 = new Swiper(".single-product-details-slider", {
      loop: true,
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      thumbs: { swiper: swiper4 },
    });
  }
  /* END ALL TYPE SLIDER CODE */

  /* ==== START TOGGLE BUTTON HANDLER ==== */
  function initToggleButtons() {
    /* These are the classes for which a toast should be shown.*/
    const TOAST_ACTIVE_CLASSES = new Set(["added-to-fav", "added-in-cart"]);

    /**
     * Timer reference for toast auto-hide.
     * We store it to reset when multiple clicks happen quickly.
     */
    let toastTimer = null;

    /**
     * Show a toast notification.
     * @param {string} msg - Optional message text to show inside .toast-message element.
     */
    function showToast(msg) {
      const toast = document.querySelector(".toast-wrapper");

      // If .toast-wrapper not found, throw error and exit
      if (!toast) {
        console.error("Error: .toast-wrapper element not found in DOM.");
        return;
      }

      const msgEl = toast.querySelector(".toast-message");
      if (msgEl && msg) msgEl.textContent = msg;

      toast.classList.add("show-toast");

      // Reset the timer if user clicks rapidly
      if (toastTimer) clearTimeout(toastTimer);

      // Remove the toast after 2 seconds
      toastTimer = setTimeout(() => {
        toast.classList.remove("show-toast");
        toastTimer = null;
      }, 2000);
    }

    /**
     * Initializes toggle button behavior for a given selector.
     * Adds/removes an active class, sets aria-pressed state,
     * and triggers toast when activated.
     *
     * @param {string} selector - The CSS selector for buttons.
     * @param {string} activeClass - The class to toggle on click.
     */
    function initToggleButton(selector, activeClass) {
      const buttons = document.querySelectorAll(selector);

      // If no matching elements are found, log error and exit
      if (!buttons.length) {
        console.error(`Error: No elements found for selector "${selector}".`);
        return;
      }

      buttons.forEach((btn) => {
        btn.addEventListener("click", () => {
          const wasActive = btn.classList.contains(activeClass);

          // Toggle the active class
          btn.classList.toggle(activeClass);

          const isActive = btn.classList.contains(activeClass);
          btn.setAttribute("aria-pressed", isActive);

          // Only show toast if the button has just been activated
          if (!wasActive && isActive && TOAST_ACTIVE_CLASSES.has(activeClass)) {
            showToast();
          }
        });
      });
    }

    /* Use for Favorites */
    initToggleButton(".add-to-favorites", "added-to-fav");

    /* Use for Cart */
    initToggleButton(".add-to-cart", "added-in-cart");
  }
  /* ==== END TOGGLE BUTTON HANDLER ==== */

  /* ========= Init App ========= */
  function initApp() {
    initFAQ();
    initCardValidation();
    initPaymentMethodToggle();
    initDifferentAddressToggle();
    initProductZoom();
    initQtyButtons();
    initCustomDropdown();
    initPriceRangeSlider();
    initFilterDropdown();
    initActiveLinkHighlight();
    initStickyHeader();
    initDrawersAndModals();
    initSliders();
    initToggleButtons();
  }

  // ✅ Always call at the very end
  initApp();
});
