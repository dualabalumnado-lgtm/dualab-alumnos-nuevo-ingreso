<template>
    <header class="fixed top-0 left-0 w-full z-50 p-4 flex justify-between items-center">
        <img src="../../assets/logo_dualab.png" alt="Dualab" class="h-10" />
      <nav class="flex gap-4 text-sm font-medium">
        <RouterLink
          to="/"
          class="hover:text-green-300 transition"
          active-class="text-green-300 font-bold"
        >
          Inicio
        </RouterLink>
        <RouterLink
          to="/calendario"
          class="hover:text-green-300 transition"
          active-class="text-green-300 font-bold"
        >
          Calendario
        </RouterLink>
        <RouterLink
          to="/mentor"
          class="hover:text-green-300 transition"
          active-class="text-green-300 font-bold"
        >
          Mentor
        </RouterLink>
      </nav>
    </header>
  </template>