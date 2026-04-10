<script setup>
import CartItem from './CartItem.vue'
</script>

<template>
  <div class="flex flex-col h-100 overflow-y-auto">
    <CartItem title="Sneaker 1" image-url="/sneakers/sneakers-2.jpg" :price="150" />
    <CartItem title="Sneaker 2" image-url="/sneakers/sneakers-3.jpg" :price="160" />
    <CartItem title="Sneaker 3" image-url="/sneakers/sneakers-4.jpg" :price="170" />
    <CartItem title="Sneaker 4" image-url="/sneakers/sneakers-5.jpg" :price="180" />
    <CartItem title="Sneaker 4" image-url="/sneakers/sneakers-5.jpg" :price="180" />
    <CartItem title="Sneaker 4" image-url="/sneakers/sneakers-5.jpg" :price="180" />
    <CartItem title="Sneaker 4" image-url="/sneakers/sneakers-5.jpg" :price="180" />
  </div>
</template>
