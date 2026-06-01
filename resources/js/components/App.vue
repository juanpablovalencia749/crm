<template>
  <CrmDashboard />
  <Toaster
    position="bottom-right"
    :richColors="true"
    :expand="true"
    :closeButton="true"
    :duration="4000"
    :offset="20"
    :gap="8"
  />
</template>

<script setup>
import CrmDashboard from './CrmDashboard.vue';
import { Toaster } from './ui/sonner';
</script>
