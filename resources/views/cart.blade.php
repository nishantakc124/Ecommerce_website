@extends('layout.master')
@section('main')
    <!-- Cart -->
    <section id="cart-page" class="bg-white py-16">
        <div class="container mx-auto px-4">
            <h1 class="text-2xl font-semibold mb-4">Shopping Cart</h1>
            <div class="flex flex-col md:flex-row gap-4">
                <div class="md:w-3/4">
                    <div class="bg-white rounded-lg shadow-md p-6 mb-4">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr>
                                        <th class="text-center md:text-left font-semibold">Product</th>
                                        <th class="text-center font-semibold">Price</th>
                                        <th class="text-center font-semibold">Quantity</th>
                                        <th class="text-center md:text-right font-semibold">Total</th>
                                        <th class="text-center font-semibold">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="cart-items">
                                @forelse(Session::get('cart', []) as $id => $item)
                                    <tr id="cart-item-{{ $id }}" class="cart-item border-b border-gray-line" data-price="{{ $item['price'] }}">
                                        <td class="px-1 py-4">
                                            <div class="flex items-center flex-col sm:flex-row text-center sm:text-left">
                                                <img class="h-16 w-16 md:h-24 md:w-24 sm:mr-8 mb-4 sm:mb-0"
                                                    src="{{ $item['image'] }}" alt="{{ $item['title'] }}">
                                                <p class="text-sm md:text-base md:font-semibold">{{ $item['title'] }}</p>
                                            </div>
                                        </td>
                                        <td class="px-1 py-4 text-center">
                                            ${{ number_format(floatval($item['price']), 2) }}
                                        </td>
                                        <td class="px-1 py-4 text-center">
                                            <div class="flex items-center justify-center">
                                                <button onclick="updateQuantity('{{ $id }}', -1)"
                                                    class="cart-decrement border border-primary bg-primary text-white hover:bg-transparent hover:text-primary rounded-full w-10 h-10 flex items-center justify-center">-</button>
                                                <p id="quantity-{{ $id }}" class="quantity text-center w-8">{{ $item['quantity'] }}</p>
                                                <button onclick="updateQuantity('{{ $id }}', 1)"
                                                    class="cart-increment border border-primary bg-primary text-white hover:bg-transparent hover:text-primary rounded-full w-10 h-10 flex items-center justify-center">+</button>
                                            </div>
                                        </td>
                                        <td class="px-1 py-4 text-right item-total">
                                            ${{ number_format(floatval($item['price']) * intval($item['quantity']), 2) }}
                                        </td>
                                        <td class="px-1 py-4 text-center">
                                            <button onclick="removeFromCart('{{ $id }}')"
                                                class="text-red-500 hover:text-red-700">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-8">
                                            <p class="text-gray-500 mb-4">Your cart is empty</p>
                                            <a href="{{ route('shop') }}" 
                                                class="bg-primary text-white border border-primary hover:bg-transparent hover:text-primary rounded-full py-2 px-6">
                                                Continue Shopping
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                            @if(count(Session::get('cart', [])) > 0)
                                <div class="px-1 flex flex-col lg:flex-row justify-between items-center mt-10">
                                    <div class="flex items-center">
                                        <input type="text" placeholder="Coupon code"
                                            class="border border-gray-300 rounded-l-full py-2 px-4 focus:outline-none">
                                        <button
                                            class="bg-primary text-white border border-primary hover:bg-transparent hover:text-primary rounded-r-full py-2 px-4">
                                            Apply Coupon
                                        </button>
                                    </div>
                                    <div class="mt-4 lg:mt-0 flex space-x-2">
                                        <button onclick="emptyCart()"
                                            class="bg-primary text-white border border-primary hover:bg-transparent hover:text-primary rounded-full py-2 px-4">
                                            Empty Cart
                                        </button>
                                        <button onclick="window.location.reload()"
                                            class="bg-primary text-white border border-primary hover:bg-transparent hover:text-primary rounded-full py-2 px-4">
                                            Update Cart
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @if(count(Session::get('cart', [])) > 0)
                    <div class="md:w-1/4">
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h2 class="text-lg font-semibold mb-4">Order Summary</h2>
                                @php
                                    $subtotal = array_reduce(Session::get('cart', []), function($carry, $item) {
                                        $price = floatval($item['price']);
                                        $quantity = intval($item['quantity']);
                                        return $carry + ($price * $quantity);
                                    }, 0);
                                    $tax = $subtotal * 0.10;
                                    $total = $subtotal + $tax;
                                @endphp
                            <div class="flex justify-between mb-4">
                                <p class="text-gray-600">Subtotal</p>
                                <p id="cart-subtotal" class="font-semibold">${{ number_format($subtotal, 2) }}</p>
                            </div>
                            <div class="flex justify-between mb-4">
                                <p class="text-gray-600">Tax (10%)</p>
                                <p id="cart-tax" class="font-semibold">${{ number_format($tax, 2) }}</p>
                            </div>
                            <div class="flex justify-between mb-4 pb-4 border-b border-gray-300">
                                <p class="text-gray-600">Shipping</p>
                                <p class="font-semibold">Free</p>
                            </div>
                            <div class="flex justify-between mb-4">
                                <p class="text-lg font-bold">Total</p>
                                <p id="cart-total" class="text-lg font-bold text-primary">
                                    ${{ number_format($total, 2) }}
                                </p>
                            </div>
                            <a href="{{ route('checkout') }}"
                                class="block w-full text-center bg-primary border border-primary text-white hover:bg-transparent hover:text-primary rounded-full py-2 px-4 font-semibold transition duration-300">
                                Proceed to Checkout
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection