<template>
  <div id="app" class="min-h-screen bg-gray-50">
    <nav class="bg-indigo-600 text-white shadow-lg">
      <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
          <router-link to="/" class="text-2xl font-bold">E-Commerce Store</router-link>
          <div class="flex items-center space-x-4">
            <router-link to="/" class="hover:text-indigo-200">Products</router-link>
            <router-link to="/checkout" class="relative hover:text-indigo-200">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
              <span v-if="cartItemCount > 0" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">
                {{ cartItemCount }}
              </span>
            </router-link>
          </div>
        </div>
      </div>
    </nav>
    
    <main class="container mx-auto px-4 py-8">
      <router-view @add-to-cart="addToCart" :cart="cart" @update-cart="updateCart" @clear-cart="clearCart"></router-view>
    </main>
    
    <footer class="bg-gray-800 text-white mt-16">
      <div class="container mx-auto px-4 py-8 text-center">
        <p>&copy; 2025 E-Commerce Store. All rights reserved.</p>
      </div>
    </footer>
  </div>
</template>

<script>
export default {
  name: 'App',
  data() {
    return {
      cart: [],
    };
  },
  computed: {
    cartItemCount() {
      return this.cart.reduce((total, item) => total + item.quantity, 0);
    },
  },
  methods: {
    addToCart(product, quantity = 1) {
      const existingItem = this.cart.find(item => item.product.id === product.id);
      if (existingItem) {
        existingItem.quantity += quantity;
      } else {
        this.cart.push({ product, quantity });
      }
      this.saveCart();
    },
    updateCart(newCart) {
      this.cart = newCart;
      this.saveCart();
    },
    clearCart() {
      this.cart = [];
      this.saveCart();
    },
    saveCart() {
      localStorage.setItem('cart', JSON.stringify(this.cart));
    },
    loadCart() {
      const savedCart = localStorage.getItem('cart');
      if (savedCart) {
        this.cart = JSON.parse(savedCart);
      }
    },
  },
  mounted() {
    this.loadCart();
  },
};
</script>

