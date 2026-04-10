<script setup>
import Card from './Card.vue'

const onClickAdd = () => {
  console.log('Add to cart')
}

const onClickFavorite = () => {
  console.log('Toggle favorite')
}
</script>

<template>
  <div class="grid grid-cols-4 gap-8">
    <Card title="Sneaker 1" image-url="/sneakers/sneakers-2.jpg" :price="150" :is-favorite="true" />
    <Card
      title="Sneaker 2"
      image-url="/sneakers/sneakers-3.jpg"
      :price="160"
      :is-added="true"
      v-on:click-add="onClickAdd"
      v-on:click-favorite="onClickFavorite"
    />
    <Card title="Sneaker 3" image-url="/sneakers/sneakers-4.jpg" :price="170" />
    <Card title="Sneaker 4" image-url="/sneakers/sneakers-5.jpg" :price="180" />
  </div>
</template>
