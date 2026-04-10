<script setup>
defineProps({
  title: String,
  imageUrl: String,
  price: Number,
})
</script>

<template>
  <div class="flex items-center border p-4 border-slate-200 rounded-xl gap-4 mb-2">
    <img class="w-16 h-16 rounded-lg" :src="imageUrl" :alt="title" />
    <div class="flex-1 flex-col">
      <p>{{ title }}</p>
      <div class="flex justify-between mt-2">
        <b>{{ price }} uah.</b>
      </div>
    </div>
    <div class="flex items-end vertical-align-bottom">
      <img
        class="cursor-pointer transition opacity-40 hover:opacity-100"
        src="/close.svg"
        alt="Close"
      />
    </div>
  </div>
</template>
