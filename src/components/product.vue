<!-- eslint-disable vue/multi-word-component-names -->
<script setup>

defineProps({
  title: String,
  price: Number
})

</script>

<template>
  <h1 class="text-3xl font-bold underline">
    Hello world!
  </h1>
  <div class="product">
    <h2>{{ title }}</h2>
    <p>Price: ${{ price }}</p>
    <h3>Product Name</h3>
    <p>Product Description</p>
  </div>
</template>

<style scoped>
.product {
  border: 1px solid #5112db;
  background-color: #f0ea2a;
  padding: 10px;
  margin-bottom: 10px;
}
</style>
