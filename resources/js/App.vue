<script setup>
import { useRoute } from 'vue-router';
import AppShell from './components/AppShell.vue';
import UiHost from './components/UiHost.vue';

const route = useRoute();
</script>

<template>
  <RouterView v-if="route.path === '/login'" />
  <AppShell v-else><RouterView /></AppShell>
  <UiHost />
</template>
