{{-- header --}}
@include('front.layouts.partials.header')
{{-- header end --}}
<!-- Cart Offcanvas Sidebar Menu area Start here  -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvasSidebar"
        aria-labelledby="cartOffcanvasSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="cartOffcanvasSidebarLabel">Shopping Cart</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="cart-product-list" id="bodyData">

                <!-- Product item start -->
                <div class="product-item cart-product-item">
                    <div class="single-grid-product">
                        <div class="product-top">
                            <a href="javascript:void(0)"><img class="product-thumbnal"
                                    src="{{ asset('front/assets/images/products/tshirt.png') }}" alt="cart"></a>
                        </div>
                        <div class="product-info">
                            <div class="product-name-part">
                                <h3 class="product-name"><a class="product-link" href="javascript:void(0)">Plaid Cotton
                                        Shirt</a></h3>
                                <div class="cart-quantity input-group">
                                    <div class="increase-btn dec qtybutton btn qty_decrease"
                                        data-id="877875226d30b89ecef4738c7e2e9378">-</div>
                                    <input class="qty-input cart-plus-minus-box qty_value" type="text" name="qtybutton"
                                        id="qty_value" value="1" readonly />
                                    <div class="increase-btn inc qtybutton btn qty_increase"
                                        data-id="877875226d30b89ecef4738c7e2e9378">+</div>
                                </div>
                                <button class="cart-remove-btn deleteItem"
                                    data-id="877875226d30b89ecef4738c7e2e9378">Remove</button>
                            </div>
                            <div class="product-price">
                                <span class="regular-price me-0">
                                    $ 100
                                </span>
                                <span class="price">
                                    $ 90
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product item end -->
                <!-- Product item start -->
                <div class="product-item cart-product-item">
                    <div class="single-grid-product">
                        <div class="product-top">
                            <a href="javascript:void(0)"><img class="product-thumbnal"
                                    src="{{ asset('front/assets/images/products/tshirt.png') }}" alt="cart"></a>
                        </div>
                        <div class="product-info">
                            <div class="product-name-part">
                                <h3 class="product-name"><a class="product-link" href="javascript:void(0)">Rosmo
                                        Namino</a></h3>
                                <div class="cart-quantity input-group">
                                    <div class="increase-btn dec qtybutton btn qty_decrease"
                                        data-id="5fe6269ce66b4dd14584eb9b1b633eeb">-</div>
                                    <input class="qty-input cart-plus-minus-box qty_value" type="text" name="qtybutton"
                                        id="qty_value" value="1" readonly />
                                    <div class="increase-btn inc qtybutton btn qty_increase"
                                        data-id="5fe6269ce66b4dd14584eb9b1b633eeb">+</div>
                                </div>
                                <button class="cart-remove-btn deleteItem"
                                    data-id="5fe6269ce66b4dd14584eb9b1b633eeb">Remove</button>
                            </div>
                            <div class="product-price">
                                <span class="regular-price me-0">
                                    $ 500
                                </span>
                                <span class="price">
                                    $ 450
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product item end -->

            </div>

            <div class="total-bottom-part">
                <div class="total-count d-flex">
                    <h3>Total</h3>
                    <h4 class="totalAmount"> $ 540</h4>
                </div>
                <a href="{{route('checkout.index')}}" class="proceed-to-btn d-block text-center">
                    Proceed To Checkout
                </a>
                <div class="view-cart-go">
                    <a href="{{route('cart.index')}}">View Cart</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart Offcanvas Sidebar Menu area end here  -->
    <div id="CartDeleteFromSession" data-url="/cart/delete"></div>
    <div id="CartIncrementFromSession" data-url="/cart/increase"></div>
    <div id="CartDecrementFromSession" data-url="/cart/decrease"></div>

{{-- content --}}
@yield('content')
{{-- content end --}}

{{-- footer --}}
@include('front.layouts.partials.footer')
{{-- footer end --}}
<div id="DoNotSubscribe" data-url="/do_not_subscribe"></div>
    <div id="SubscribeStore" data-url="/subscribe/store"></div>
    <div class="modal fade common-modal" id="trackOrderModal" tabindex="-1" aria-labelledby="trackOrderModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="exampleModalLabel">Track Order</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/order-track" method="POST">
                        <input type="hidden" name="_token" value="z8IzV1IjwBDBzh2xk5mWIRncryxtnW1G2NyKj67x">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Order Number</label>
                            <input type="text" class="form-control" id="exampleFormControlInput1" name="order_number"
                                placeholder="Enter order number">
                        </div>
                        <div class="modal-btn-wrap text-end">
                            <button type="submit" class="primary-btn">Track</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade common-modal" id="trackOrderModal" tabindex="-1" aria-labelledby="trackOrderModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="exampleModalLabel">Track Order</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/order-track" method="POST">
                        <input type="hidden" name="_token" value="z8IzV1IjwBDBzh2xk5mWIRncryxtnW1G2NyKj67x">
                        <div class="mb-3">
                            <label for="exampleFormControlInput2" class="form-label">Order Number</label>
                            <input type="text" class="form-control" id="exampleFormControlInput2" name="order_number"
                                placeholder="Enter order number">
                        </div>
                        <div class="modal-btn-wrap text-end">
                            <button type="submit" class="primary-btn">Track</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade common-modal" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="">Login</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/user/login-modal" method="POST">
                        <input type="hidden" name="_token" value="z8IzV1IjwBDBzh2xk5mWIRncryxtnW1G2NyKj67x">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Password">
                        </div>

                        <div class="modal-btn-wrap text-end">
                            <button type="submit" class="primary-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="DoNotSubscribe" data-url="/do_not_subscribe"></div>
    <div id="SubscribeStore" data-url="/subscribe/store"></div>

    <div id="AddToCompareItemUrl" data-url="compare.html/add"></div>
    <div id="AddToCartIntoSession" data-url="/cart/add"></div>
    <div id="productWishlistUrl" data-url="wishlist.html/add"></div>
    <div id="currency-price-url" data-url="/currency-price"></div>
    <div id="currency-symbol-url" data-url="/currency-symbol"></div>
    <div id="productImgAsset" data-url="/uploaded_files/product_image"></div>
{{-- js part --}}
<!-- Js file  -->
    <script src="{{asset('front/assets/js/jquery-3.6.0.min.js')}}"></script>
    <script src="{{asset('front/assets/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('front/assets/js/plugins.js')}}"></script>
    <script src="{{asset('front/assets/js/owl.carousel.min.js')}}"></script>
    <script src="{{asset('front/assets/js/main.js')}}"></script>
    <script src="{{asset('front/assets/js/front/custom.js')}}"></script>
    <script src="{{asset('front/assets/js/front/extra.js')}}"></script>
    <script src="{{asset('front/assets/js/front/sweat_aleart.js')}}"></script>
    <script src="{{asset('front/assets/js/common.js')}}"></script>

    <script src="{{asset('front/assets/js/toastr.min.js')}}"></script>
    <script>
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
    </script>

    <script>
        (function(window, document) {
            var loader = function() {
                var script = document.createElement("script"),
                    tag = document.getElementsByTagName("script")[0];
                script.src = "https://seamless-epay.sslcommerz.com/embed.min.js?" + Math.random().toString(36)
                    .substring(7);
                tag.parentNode.insertBefore(script, tag);
            };
            window.addEventListener ? window.addEventListener("load", loader, false) : window.attachEvent("onload",
                loader);
        })(window, document);
    </script>
    <script src="{{asset('front/assets/js/pages/home.js')}}"></script>
    <script src="{{asset('front/assets/js/pages/cart.js')}}"></script>
    @stack('scripts')
    {{-- js part end --}}

</body>

</html>
