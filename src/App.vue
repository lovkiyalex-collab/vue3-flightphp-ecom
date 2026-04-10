<script setup>
import { onMounted } from 'vue'
import axios from 'axios'

import Header from './components/Header.vue'
import CardList from './components/CardList.vue'
import Drawer from './components/Drawer.vue'

onMounted(async () => {
  try {
    const { data } = await axios.get('https://jsonplaceholder.typicode.com/albums')
    console.log(data)
  } catch (error) {
    console.error('Error fetching data:', error)
  }
})
</script>

<template>
  <!-- <Drawer /> -->
  <div class="bg-white w-4/5 m-auto rounded-xl shadow-xl mt-20">
    <Header />

    <div class="p-10">
      <div class="flex justify-between items-center">
        <h2 class="text-3xl font-bold mb-8">Products</h2>

        <div class="flex gap-4">
          <select
            class="py-3 px-5 border rounded-md border-slate-300 outline-none focus:border-green-500"
          >
            <option value="all">All</option>
            <option value="sneakers">Sneakers</option>
            <option value="clothing">Clothing</option>
            <option value="accessories">Accessories</option>
          </select>

          <div class="relative">
            <img class="absolute left-3 top-4" src="/search.svg" alt="Search" />
            <input
              type="text"
              placeholder="Search..."
              class="border border-slate-300 rounded-md pl-11 pr-4 py-3 outline-none focus:border-green-500"
            />
          </div>
        </div>
      </div>

      <CardList />
    </div>
  </div>
</template>

<style scoped></style>
