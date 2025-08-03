<script src="{{ asset('frontend/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('frontend/js/plugins.js') }}"></script>
<script src="{{ asset('frontend/js/main.js') }}"></script>
{{-- toaster js --}}
<script src="{{ asset('backend/js/toastr.min.js') }}"></script>

{{-- toastr start --}}
<script>
    $(document).ready(function() {
        toastr.options.timeOut = 10000;
        toastr.options.positionClass = 'toast-top-right';

        @if (Session::has('t-success'))
            toastr.options = {
                'closeButton': true,
                'debug': false,
                'newestOnTop': true,
                'progressBar': true,
                'positionClass': 'toast-top-right',
                'preventDuplicates': false,
                'showDuration': '1000',
                'hideDuration': '1000',
                'timeOut': '5000',
                'extendedTimeOut': '1000',
                'showEasing': 'swing',
                'hideEasing': 'linear',
                'showMethod': 'fadeIn',
                'hideMethod': 'fadeOut',
            };
            toastr.success("{{ session('t-success') }}");
        @endif

        @if (Session::has('t-error'))
            toastr.options = {
                'closeButton': true,
                'debug': false,
                'newestOnTop': true,
                'progressBar': true,
                'positionClass': 'toast-top-right',
                'preventDuplicates': false,
                'showDuration': '1000',
                'hideDuration': '1000',
                'timeOut': '5000',
                'extendedTimeOut': '1000',
                'showEasing': 'swing',
                'hideEasing': 'linear',
                'showMethod': 'fadeIn',
                'hideMethod': 'fadeOut',
            };
            toastr.error("{{ session('t-error') }}");
        @endif

        @if (Session::has('t-info'))
            toastr.options = {
                'closeButton': true,
                'debug': false,
                'newestOnTop': true,
                'progressBar': true,
                'positionClass': 'toast-top-right',
                'preventDuplicates': false,
                'showDuration': '1000',
                'hideDuration': '1000',
                'timeOut': '5000',
                'extendedTimeOut': '1000',
                'showEasing': 'swing',
                'hideEasing': 'linear',
                'showMethod': 'fadeIn',
                'hideMethod': 'fadeOut',
            };
            toastr.info("{{ session('t-info') }}");
        @endif

        @if (Session::has('t-warning'))
            toastr.options = {
                'closeButton': true,
                'debug': false,
                'newestOnTop': true,
                'progressBar': true,
                'positionClass': 'toast-top-right',
                'preventDuplicates': false,
                'showDuration': '1000',
                'hideDuration': '1000',
                'timeOut': '5000',
                'extendedTimeOut': '1000',
                'showEasing': 'swing',
                'hideEasing': 'linear',
                'showMethod': 'fadeIn',
                'hideMethod': 'fadeOut',
            };
            toastr.warning("{{ session('t-warning') }}");
        @endif
    });
</script>
{{-- toastr end --}}


{{-- Cart Modal Start --}}
<script>
    $(document).ready(function() {
        // Handle add to cart form submission
        $('#cart-form').on('submit', function(e) {
            e.preventDefault(); // Prevent the default form submission

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    // Show success message
                    toastr.success(response.message);

                    // Update the cart modal content
                    updateCartModal(response);
                },
                error: function(xhr) {
                    // Handle the error
                    toastr.error(xhr.responseJSON.message || 'An error occurred');
                }
            });
        });

        // Use event delegation to handle increase quantity
        $(document).on('click', '.counter--up', function() {
            const cartId = $(this).closest('.addcard--item').data('cart-id');

            if (!cartId) {
                // toastr.error('Cart ID is missing!');
                return;
            }

            $.ajax({
                url: '{{ route('cart.increase') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    cart_id: cartId
                },
                success: function(response) {
                    // Show success message
                    toastr.success('Product quantity increased successfully.');
                    updateCartModal(response);
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON.message || 'An error occurred');
                }
            });
        });

        // Use event delegation to handle decrease quantity
        $(document).on('click', '.counter--down', function() {
            const cartId = $(this).closest('.addcard--item').data('cart-id');

            if (!cartId) {
                // toastr.error('Cart ID is missing!');
                return;
            }

            $.ajax({
                url: '{{ route('cart.decrease') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    cart_id: cartId
                },
                success: function(response) {
                    // Show success message
                    toastr.success('Product quantity decreased successfully.');
                    updateCartModal(response);
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON.message || 'An error occurred');
                }
            });
        });

        // Handle remove item
        $(document).on('click', '.cartdelete', function() {
            const cartId = $(this).closest('.addcard--item').data('cart-id');

            $.ajax({
                url: '{{ route('cart.remove') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    cart_id: cartId
                },
                success: function(response) {
                    // Show success message
                    toastr.success('Product removed from cart successfully.');
                    updateCartModal(response);
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON.message || 'An error occurred');
                }
            });
        });

        // Update the cart modal content
        function updateCartModal(response) {
            let cartItemsHtml = '';

            if (response.cartItems.length > 0) {
                response.cartItems.forEach(item => {
                    const imageUrl =
                        `{{ asset('${item.product.feature_image}') }}?t=${new Date().getTime()}`;
                    cartItemsHtml += `
                <div class="addcard--item" data-cart-id="${item.id}">
                    <div class="cartphoto">
                        <img src="${imageUrl}" alt="Product Image">
                    </div>
                    <div class="cartquantity">
                        <h4 class="addcartTexts">${item.product.title}</h4>
                        <div class="product--details--right--details--counter">
                            <button class="counter--down">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M21.375 12C21.375 12.2984 21.2565 12.5845 21.0455 12.7955C20.8345 13.0065 20.5484 13.125 20.25 13.125H3.75C3.45163 13.125 3.16548 13.0065 2.9545 12.7955C2.74353 12.5845 2.625 12.2984 2.625 12C2.625 11.7016 2.74353 11.4155 2.9545 11.2045C3.16548 10.9935 3.45163 10.875 3.75 10.875H20.25C20.5484 10.875 20.8345 10.9935 21.0455 11.2045C21.2565 11.4155 21.375 11.7016 21.375 12Z" fill="#637381" />
                                </svg>
                            </button>
                            <div class="counter--output">
                                <input readonly class="counterValue" type="number" value="${item.quantity}">
                            </div>
                            <button class="counter--up">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M21.375 12C21.375 12.2984 21.2565 12.5845 21.0455 12.7955C20.8345 13.0065 20.5484 13.125 20.25 13.125H13.125V20.25C13.125 20.5484 13.0065 20.8345 12.7955 21.0455C12.5845 21.2565 12.2984 21.375 12 21.375C11.7016 21.375 11.4155 21.2565 11.2045 21.0455C10.9935 20.8345 10.875 20.5484 10.875 20.25V13.125H3.75C3.45163 13.125 3.16548 13.0065 2.9545 12.7955C2.74353 12.5845 2.625 12.2984 2.625 12C2.625 11.7016 2.74353 11.4155 2.9545 11.2045C3.16548 10.9935 3.45163 10.875 3.75 10.875H10.875V3.75C10.875 3.45163 10.9935 3.16548 11.2045 2.9545C11.4155 2.74353 11.7016 2.625 12 2.625C12.2984 2.625 12.5845 2.74353 12.7955 2.9545C13.0065 3.16548 13.125 3.45163 13.125 3.75V10.875H20.25C20.5484 10.875 20.8345 10.9935 21.0455 11.2045C21.2565 11.4155 21.375 11.7016 21.375 12Z" fill="black" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="cartprice">
                        <h3 class="ptoduct--details--right--header">$${item.total_price}</h3>
                    </div>
                    <div class="cartdelete">
                        <div class="catr--delete--svg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="21" viewBox="0 0 18 21" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.2871 3.74297C17.6761 3.74297 18 4.06596 18 4.47696V4.85696C18 5.25795 17.6761 5.59095 17.2871 5.59095H0.713853C0.32386 5.59095 0 5.25795 0 4.85696V4.47696C0 4.06596 0.32386 3.74297 0.713853 3.74297H3.62957C4.22185 3.74297 4.7373 3.32197 4.87054 2.72798L5.02323 2.04598C5.26054 1.11699 6.0415 0.5 6.93527 0.5H11.0647C11.9488 0.5 12.7385 1.11699 12.967 1.99699L13.1304 2.72698C13.2627 3.32197 13.7781 3.74297 14.3714 3.74297H17.2871ZM15.8058 17.634C16.1102 14.7971 16.6432 8.05712 16.6432 7.98913C16.6626 7.78313 16.5955 7.58813 16.4623 7.43113C16.3193 7.28413 16.1384 7.19713 15.9391 7.19713H2.06852C1.86818 7.19713 1.67756 7.28413 1.54529 7.43113C1.41108 7.58813 1.34494 7.78313 1.35467 7.98913C1.35646 8.00162 1.37558 8.23903 1.40755 8.63594C1.54958 10.3992 1.94517 15.3102 2.20079 17.634C2.38168 19.346 3.50498 20.422 5.13206 20.461C6.38763 20.49 7.68112 20.5 9.00379 20.5C10.2496 20.5 11.5149 20.49 12.8094 20.461C14.4929 20.432 15.6152 19.375 15.8058 17.634Z" fill="#C4CDD5" />
                            </svg>
                        </div>
                    </div>
                </div>
                `;
                });
            }

            //check if the cart is empty and enable notification icon
            if (response.cartItems.length > 0) {
                $('#notification-dot').show();
            } else {
                $('#notification-dot').hide();
            }

            $('.addcard--item--wrappers').html(cartItemsHtml);
            $('.items--product--check h4').text(`(${response.cartItems.length} Items)`);
            $('.mainPriceText').text(`$${response.totalPrice.toFixed(2)}`);
        }
    });
</script>
{{-- Cart Modal End --}}

@stack('scripts')
