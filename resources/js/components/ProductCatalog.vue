<template>
  <div>
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Product Catalog</h1>
    
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
      <p class="mt-4 text-gray-600">Loading products...</p>
    </div>
    
    <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
      {{ error }}
    </div>
    
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      <div v-for="product in products" :key="product.id" class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <router-link :to="`/product/${product.id}`">
          <img :src="product.image" :alt="product.name" class="w-full h-48 object-cover">
        </router-link>
        <div class="p-4">
          <router-link :to="`/product/${product.id}`">
            <h2 class="text-xl font-semibold text-gray-800 mb-2 hover:text-indigo-600">{{ product.name }}</h2>
          </router-link>
          <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ product.description }}</p>
          <div class="flex justify-between items-center">
            <span class="text-2xl font-bold text-indigo-600">${{ product.price }}</span>
            <span class="text-sm text-gray-500">Stock: {{ product.stock }}</span>
          </div>
          <button 
            @click="addToCart(product)" 
            :disabled="product.stock === 0"
            class="mt-4 w-full bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors duration-200"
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
  name: 'ProductCatalog',
  data() {
    return {
      products: [],
      loading: true,
      error: null,
    };
  },
  methods: {
    async fetchProducts() {
      try {
        this.loading = true;
        const response = await axios.get('/api/products');
        this.products = response.data;
      } catch (err) {
        this.error = 'Failed to load products. Please try again later.';
        toast.error('Failed to load products. Please try again later.');
        console.error('Error fetching products:', err);
      } finally {
        this.loading = false;
      }
    },
    addToCart(product) {
      this.$emit('add-to-cart', product, 1);
      toast.success(`${product.name} added to cart!`, {
        position: 'top-right',
      });
    },
  },
  mounted() {
    this.fetchProducts();
  },
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>

