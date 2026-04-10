<template>
  <header class="flex items-center justify-between p-5 border-b-2 border-slate-200 px-10 py-8">
    <div class="flex items-center gap-4">
      <img class="w-10" src="/logo.png" alt="Logo">
      <div>
        <h2 class="text-lg font-bold uppercase">Vue Snikers</h2>
        <p class="text-slate-400">Best Vue shoes in the world</p>
      </div>
    </div>

    <nav>
      <ul class="flex items-center gap-10 text-gray-500">
        <li><a href="#">Home</a></li>
        <li><a href="#">Products</a></li>
        <li><a href="#">Contact</a></li>

        <li class="flex items-center gap-2 hover:text-gray-700 cursor-pointer">
          <img src="/cart.svg" alt="Cart">
          <b>100 usd.</b>
        </li>

        <li class="flex items-center gap-2 hover:text-gray-700 cursor-pointer">
          <img src="/heart.svg" alt="Wishlist">
          <b>Wishlist</b>
        </li>

        <li class="flex items-center gap-2 hover:text-gray-700 cursor-pointer">
          <img src="/profile.svg" alt="User">
          <b>Login</b>
        </li>
      </ul>
    </nav>

  </header>
</template>
