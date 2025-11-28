<script setup>
import NavBar from "./components/NavBar.vue";
</script>

<template>
  <NavBar />
  <router-view />
</template>

<style scoped>
.navbar {
  background-color: rgb(28, 34, 39) !important;
}
.nav-link {
  color: white !important;
  font-weight: 500;
}
.nav-link:hover {
  text-decoration: underline;
}
</style>
