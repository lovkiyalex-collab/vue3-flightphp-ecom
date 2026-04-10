<script setup>
import CartItemList from './CartItemList.vue';
import DrawerHeader from './DrawerHeader.vue';

</script>

<template>
  <div class="fixed top-0 left-0 h-full w-full bg-black z-10 opacity-70"></div>
  <div class="bg-white w-96 h-full fixed right-0 top-0 z-20 p-8">
    <DrawerHeader />
    <CartItemList />

    <div class="flex flex-col gap-4 my-7">
      <div class="flex gap-2 items-end">
        <span class="text-slate-400">Total:</span>
        <div class="flex-1 border-bottom border-dashed"></div>
        <b>660 uah.</b>
      </div>

      <div class="flex gap-2 items-end">
        <span class="text-slate-400">Tax:</span>
        <div class="flex-1 border-bottom border-dashed"></div>
        <b>5%</b>
      </div>

      <button disabled="" class="bg-lime-500 w-full text-white py-3
          rounded-xl py-3 disabled:opacity-50 bottom-0
          disabled:cursor-not-allowed bg-slate-300
          hover:bg-lime-600 transition-colors active:bg-lime-700">
        Place Order
      </button>
    </div>



  </div>
</template>
