<div class="checkOut--modal">
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="checkout--wrapper">
                    <div class="cart--header">
                        <h3 class="ptoduct--details--right--header">
                            {{-- Your Cart --}}
                            Ihr Warenkorb
                        </h3>
                        <div class="items--product--check">
                            <h4>
                                (
                                <span id="cartItemCount">0</span>
                                {{-- Items --}}
                                Artikel
                                )
                            </h4>
                        </div>
                    </div>

                    <div class="addcard--item--wrappers">
                        {{-- Cart items will be inserted here dynamically --}}
                    </div>

                    <form action="{{ route('stripe.checkout') }}" method="POST" class="modal-body">
                        @csrf
                        <div class="checkOut--last">
                            <div class="total--balance--wrapper">
                                <h5 class="subtotal--text">
                                    {{-- Subtotal --}}
                                    Zwischensumme
                                </h5>
                                <h4 class="mainPriceText">
                                    $<span id="totalPrice">0.00</span>
                                </h4>
                            </div>
                            <p>
                                {{-- Any Notes For Your Order? --}}
                                Irgendwelche Anmerkungen zu Ihrer Bestellung?
                            </p>
                            <h6>
                                (
                                {{-- e.g. Private well? Optimized for different address? --}}
                                zB Privater Brunnen? Für andere Adresse optimiert?
                                )
                            </h6>

                            <div class="tatal--balance--write">
                                <div class="write--haree--wrapper">
                                    <div class="nr--company--input--main">
                                        <div class="nr--comapny--name--input customsTwo">
                                            <textarea placeholder="Schreiben Sie hier ..." name="notes" id="notes"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="checkout--btns--main">
                            <button type="submit">
                                {{-- Check Out Now --}}
                                Jetzt ansehen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Function to fetch and update cart items in the modal
        function fetchCartItems() {
            $.ajax({
                url: '{{ route('cart.items') }}',
                method: 'GET',
                success: function(response) {
                    let cartItemsHtml = '';

                    // Check if the cart has items
                    if (response.cartItems.length > 0) {
                        response.cartItems.forEach(item => {
                            const imageUrl = `{{ asset('${item.product.feature_image}') }}`;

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

                        $('#cartItemCount').text(response.cartItems.length);
                        $('#totalPrice').text(response.totalPrice.toFixed(2));
                    }

                    $('.addcard--item--wrappers').html(cartItemsHtml);
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON.message ||
                        'An error occurred while fetching the cart.');
                }
            });
        }

        // Call fetchCartItems when the modal is shown
        $('#exampleModal').on('shown.bs.modal', function() {
            fetchCartItems(); // Load the cart items when modal is opened
        });

    });
</script>
