<template>
  <div>
    <router-link to="/" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 mb-6">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
      </svg>
      Back to Products
    </router-link>
    
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
      <p class="mt-4 text-gray-600">Loading product...</p>
    </div>
    
    <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
      {{ error }}
    </div>
    
    <div v-else-if="product" class="bg-white rounded-lg shadow-lg overflow-hidden">
      <div class="md:flex">
        <div class="md:w-1/2">
          <img :src="product.image" :alt="product.name" class="w-full h-96 object-cover">
        </div>
        <div class="md:w-1/2 p-8">
          <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ product.name }}</h1>
          <p class="text-gray-600 mb-6">{{ product.description }}</p>
          
          <div class="mb-6">
            <span class="text-4xl font-bold text-indigo-600">${{ product.price }}</span>
          </div>
          
          <div class="mb-6">
            <span class="text-sm text-gray-500">
              Stock: <span :class="product.stock > 0 ? 'text-green-600' : 'text-red-600'">
                {{ product.stock > 0 ? `${product.stock} available` : 'Out of stock' }}
              </span>
            </span>
          </div>
          
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
            <input 
              v-model.number="quantity" 
              type="number" 
              min="1" 
              :max="product.stock"
              class="w-24 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
          </div>
          
          <button 
            @click="addToCart" 
            :disabled="product.stock === 0"
            class="w-full bg-indigo-600 text-white py-3 px-6 rounded-lg hover:bg-indigo-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors duration-200 text-lg font-semibold"
          >
            {{ product.stock === 0 ? 'Out of Stock' : 'Add to Cart' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import { toast } from 'vue3-toastify';

export default {
  name: 'ProductDetail',
  data() {
    return {
      product: null,
      loading: true,
      error: null,
      quantity: 1,
    };
  },
  methods: {
    async fetchProduct() {
      try {
        this.loading = true;
        const response = await axios.get(`/api/products/${this.$route.params.id}`);
        this.product = response.data;
      } catch (err) {
        this.error = 'Failed to load product. Please try again later.';
        toast.error('Failed to load product. Please try again later.');
        console.error('Error fetching product:', err);
      } finally {
        this.loading = false;
      }
    },
    addToCart() {
      if (this.quantity > this.product.stock) {
        toast.warning('Quantity exceeds available stock!');
        return;
      }
      this.$emit('add-to-cart', this.product, this.quantity);
      toast.success(`${this.quantity} x ${this.product.name} added to cart!`);
      this.quantity = 1;
    },
  },
  mounted() {
    this.fetchProduct();
  },
  watch: {
    '$route.params.id'() {
      this.fetchProduct();
    },
  },
};
</script>

