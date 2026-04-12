<script setup>
defineProps({
  items: {
    type: Array,
    required: true,
  },
})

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
    <Card
      v-for="item in items"
      :key="item.id"
      :id="item.id"
      :title="item.title"
      :image-url="item.imageUrl"
      :price="item.price"
      :is-favorite="item.isFavorite"
      :is-added="item.isAdded"
    />
  </div>
</template>
