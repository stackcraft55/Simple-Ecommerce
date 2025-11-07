<template>
  <div>
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
      <p class="mt-4 text-gray-600">Loading order details...</p>
    </div>
    
    <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
      {{ error }}
    </div>
    
    <div v-else-if="order" class="max-w-3xl mx-auto">
      <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h1 class="text-3xl font-bold mb-2">Order Placed Successfully!</h1>
        <p class="text-lg">Thank you for your order, {{ order.customer_name }}!</p>
      </div>
      
      <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold mb-4">Order Details</h2>
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <p class="text-sm text-gray-600">Order Number</p>
            <p class="font-semibold">#{{ order.id }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Order Date</p>
            <p class="font-semibold">{{ formatDate(order.created_at) }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Status</p>
            <p class="font-semibold capitalize">{{ order.status }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Total Amount</p>
            <p class="font-semibold text-indigo-600 text-xl">${{ order.total_amount }}</p>
          </div>
        </div>
        
        <div class="border-t border-gray-200 pt-4">
          <h3 class="font-semibold mb-2">Shipping Address</h3>
          <p class="text-gray-600">{{ order.customer_address }}</p>
        </div>
        
        <div class="border-t border-gray-200 pt-4 mt-4">
          <h3 class="font-semibold mb-2">Email Confirmation</h3>
          <p class="text-gray-600">A confirmation email has been sent to <span class="font-semibold">{{ order.customer_email }}</span></p>
        </div>
      </div>
      
      <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold mb-4">Order Items</h2>
        <div v-for="item in order.items" :key="item.id" class="flex items-center border-b border-gray-200 py-4 last:border-b-0">
          <img :src="item.product.image" :alt="item.product.name" class="w-20 h-20 object-cover rounded">
          <div class="flex-1 ml-4">
            <h3 class="font-semibold text-gray-800">{{ item.product.name }}</h3>
            <p class="text-gray-600">Quantity: {{ item.quantity }}</p>
          </div>
          <div class="text-right">
            <p class="text-gray-600">${{ item.price }} each</p>
            <p class="font-semibold text-gray-800">${{ (item.price * item.quantity).toFixed(2) }}</p>
          </div>
        </div>
      </div>
      
      <div class="text-center">
        <router-link to="/" class="inline-block bg-indigo-600 text-white py-3 px-8 rounded-lg hover:bg-indigo-700 transition-colors duration-200 font-semibold">
          Continue Shopping
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'OrderConfirmation',
  data() {
    return {
      order: null,
      loading: true,
      error: null,
    };
  },
  methods: {
    async fetchOrder() {
      try {
        this.loading = true;
        const response = await axios.get(`/api/orders/${this.$route.params.id}`);
        this.order = response.data;
      } catch (err) {
        this.error = 'Failed to load order details. Please try again later.';
        console.error('Error fetching order:', err);
      } finally {
        this.loading = false;
      }
    },
    formatDate(dateString) {
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    },
  },
  mounted() {
    this.fetchOrder();
  },
};
</script>

