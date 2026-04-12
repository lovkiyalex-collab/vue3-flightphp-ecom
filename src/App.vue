<script setup>
import { onMounted, ref, reactive, provide, watch } from 'vue'
import axios from 'axios'

import Header from './components/Header.vue'
import CardList from './components/CardList.vue'
import Drawer from './components/Drawer.vue'

const items = ref([])
const filters = reactive({
  sortBy: 'all',
  searchQuery: '',
})

const drawerOpen = ref(false)

const fetchData = async () => {
  try {
    const params = {
      sortBy: filters.sortBy,
      searchQuery: filters.searchQuery,
    }

    if (filters.searchQuery) {
      params.title = filters.searchQuery
    }

    const { data } = await axios.get('https://shop.my/', {
      params,
    })
    items.value = data
    console.log(data)
  } catch (error) {
    console.error('Error fetching data:', error)
  }
}

const onChangeSelect = (event) => {
  console.log(event.target.value)
  filters.sortBy = event.target.value
}
const onChangeSearch = (event) => {
  filters.searchQuery = event.target.value
}

const fetchFavoriteItems = async () => {
  try {
    const { data: favoriteItems } = await axios.get('https://shop.my/')

    items.value = items.value.map((item) => {
      const favorite = favoriteItems.find((fav) => fav.id === item.id)

      if (!favorite) {
        return item
      }

      return {
        ...item,
        isFavorite: true,
        favoriteId: favorite.id,
      }
    }) // Update isFavorite based on favoriteItems

    console.log(favoriteItems)
  } catch (error) {
    console.error('Error fetching favorite items:', error)
  }
}

const addToFavorites = async (itemId) => {
  try {
    itemId.isFavorite = true
    // const { data: favoriteItem } = await axios.post('https://shop.my/favorites', {
    //   itemId,
    // })

    // items.value = items.value.map((item) => {
    //   if (item.id === itemId) {
    //     return {
    //       ...item,
    //       isFavorite: true,
    //       favoriteId: favoriteItem.id,
    //     }
    //   }
    //   return item
    // })
  } catch (error) {
    console.error('Error adding to favorites:', error)
  }
}

onMounted(async () => {
  await fetchData()
  // await fetchFavoriteItems()
})

// watch(filters, fetchData)

// provide('addToFavorites', addToFavorites)
</script>

<template>
  <Drawer v-if="drawerOpen" />

  <div class="bg-white w-4/5 m-auto rounded-xl shadow-xl mt-20">
    <Header />

    <div class="p-10">
      <div class="flex justify-between items-center">
        <h2 class="text-3xl font-bold mb-8">Products</h2>

        <div class="flex gap-4">
          <select
            @change="onChangeSelect"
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
              @input="onChangeSearch"
              type="text"
              placeholder="Search..."
              class="border border-slate-300 rounded-md pl-11 pr-4 py-3 outline-none focus:border-green-500"
            />
          </div>
        </div>
      </div>

      <CardList :items="items" />
    </div>
  </div>
</template>

<style scoped></style>
