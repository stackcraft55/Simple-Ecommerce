<template>
  <div>
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Checkout</h1>
    
    <div v-if="cart.length === 0" class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
      <p>Your cart is empty. <router-link to="/" class="underline font-semibold">Continue shopping</router-link></p>
    </div>
    
    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Cart Items -->
      <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
          <h2 class="text-2xl font-semibold mb-4">Cart Items</h2>
          <div v-for="(item, index) in cart" :key="index" class="flex items-center border-b border-gray-200 py-4 last:border-b-0">
            <img :src="item.product.image" :alt="item.product.name" class="w-20 h-20 object-cover rounded">
            <div class="flex-1 ml-4">
              <h3 class="font-semibold text-gray-800">{{ item.product.name }}</h3>
              <p class="text-gray-600">${{ item.product.price }}</p>
            </div>
            <div class="flex items-center space-x-4">
              <input 
                v-model.number="item.quantity" 
                type="number" 
                min="1" 
                :max="item.product.stock"
                @change="updateCartItem(index, item.quantity)"
                class="w-16 px-2 py-1 border border-gray-300 rounded"
              >
              <button @click="removeItem(index)" class="text-red-600 hover:text-red-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
              <span class="font-semibold text-gray-800 w-24 text-right">
                ${{ (item.product.price * item.quantity).toFixed(2) }}
              </span>
            </div>
          </div>
        </div>
        
        <!-- Customer Information Form -->
        <div class="bg-white rounded-lg shadow-md p-6">
          <h2 class="text-2xl font-semibold mb-4">Customer Information</h2>
          <form @submit.prevent="placeOrder">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
              <input 
                v-model="customerInfo.name" 
                type="text" 
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
              >
            </div>
            
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
              <input 
                v-model="customerInfo.email" 
                type="email" 
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
              >
            </div>
            
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">Shipping Address *</label>
              <textarea 
                v-model="customerInfo.address" 
                required
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
              ></textarea>
            </div>
          </form>
        </div>
      </div>
      
      <!-- Order Summary -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
          <h2 class="text-2xl font-semibold mb-4">Order Summary</h2>
          
          <div class="space-y-2 mb-4">
            <div class="flex justify-between text-gray-600">
              <span>Subtotal</span>
              <span>${{ subtotal.toFixed(2) }}</span>
            </div>
            <div class="flex justify-between text-gray-600">
              <span>Shipping</span>
              <span>Free</span>
            </div>
            <div class="border-t border-gray-200 pt-2 mt-2">
              <div class="flex justify-between text-xl font-bold text-gray-800">
                <span>Total</span>
                <span>${{ subtotal.toFixed(2) }}</span>
              </div>
            </div>
          </div>
          
          <button 
            @click="placeOrder"
            :disabled="processing || cart.length === 0"
            class="w-full bg-indigo-600 text-white py-3 px-6 rounded-lg hover:bg-indigo-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors duration-200 font-semibold"
          >
            {{ processing ? 'Processing...' : 'Place Order' }}
          </button>
          
          <div v-if="orderError" class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
            {{ orderError }}
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import { toast } from 'vue3-toastify';

export default {
  name: 'Checkout',
  props: ['cart'],
  data() {
    return {
      customerInfo: {
        name: '',
        email: '',
        address: '',
      },
      processing: false,
      orderError: null,
    };
  },
  computed: {
    subtotal() {
      return this.cart.reduce((total, item) => total + (item.product.price * item.quantity), 0);
    },
  },
  methods: {
    updateCartItem(index, quantity) {
      const newCart = [...this.cart];
      newCart[index].quantity = quantity;
      this.$emit('update-cart', newCart);
      toast.info('Cart updated');
    },
    removeItem(index) {
      const itemName = this.cart[index].product.name;
      const newCart = this.cart.filter((_, i) => i !== index);
      this.$emit('update-cart', newCart);
      toast.success(`${itemName} removed from cart`);
    },
    async placeOrder() {
      if (!this.customerInfo.name || !this.customerInfo.email || !this.customerInfo.address) {
        this.orderError = 'Please fill in all required fields.';
        toast.error('Please fill in all required fields.');
        return;
      }

      this.processing = true;
      this.orderError = null;

      try {
        const orderData = {
          customer_name: this.customerInfo.name,
          customer_email: this.customerInfo.email,
          customer_address: this.customerInfo.address,
          items: this.cart.map(item => ({
            product_id: item.product.id,
            quantity: item.quantity,
          })),
        };

        const response = await axios.post('/api/orders', orderData);

        // Clear cart
        this.$emit('clear-cart');

        toast.success('Order placed successfully! Check your email for confirmation.');

        // Redirect to order confirmation
        this.$router.push({ name: 'order-confirmation', params: { id: response.data.order.id } });
      } catch (err) {
        this.orderError = err.response?.data?.message || 'Failed to place order. Please try again.';
        toast.error(this.orderError);
        console.error('Error placing order:', err);
      } finally {
        this.processing = false;
      }
    },
  },
};
</script>

