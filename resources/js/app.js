import './bootstrap';
import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import Vue3Toastify from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';
import App from './App.vue';
import ProductCatalog from './components/ProductCatalog.vue';
import ProductDetail from './components/ProductDetail.vue';
import Checkout from './components/Checkout.vue';
import OrderConfirmation from './components/OrderConfirmation.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', component: ProductCatalog, name: 'catalog' },
        { path: '/product/:id', component: ProductDetail, name: 'product-detail' },
        { path: '/checkout', component: Checkout, name: 'checkout' },
        { path: '/order/:id', component: OrderConfirmation, name: 'order-confirmation' },
    ],
});

const app = createApp(App);
app.use(router);
app.use(Vue3Toastify, {
    autoClose: 3000,
    position: 'top-right',
});
app.mount('#app');
