<template>
  <div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <h2 class="text-lg font-semibold text-slate-900">Clientes</h2>
          <p class="mt-1 text-sm text-slate-500">Busca por nombre o filtra por estado.</p>
        </div>
        <Button @click="emit('new-client')" variant="default">
          Nuevo cliente
        </Button>
      </div>

      <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <Input
          :modelValue="search"
          placeholder="Buscar cliente..."
          @update:modelValue="emit('search', $event)"
        />
        <Select :modelValue="stateFilter" @update:modelValue="emit('filter', $event)">
          <SelectTrigger class="w-full justify-between">
            <SelectValue placeholder="Todos los estados" />
          </SelectTrigger>
          <SelectContent class="w-full max-w-[240px]">
            <SelectItem value="all">Todos los estados</SelectItem>
            <SelectItem value="active">Activo</SelectItem>
            <SelectItem value="inactive">Inactivo</SelectItem>
            <SelectItem value="prospect">Prospecto</SelectItem>
          </SelectContent>
        </Select>
      </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <h3 class="text-base font-semibold text-slate-900">Lista de clientes</h3>

      <div v-if="loading" class="mt-6 text-sm text-slate-500">
        Cargando clientes…
      </div>

      <div v-else-if="clients.length === 0" class="mt-6 text-sm text-slate-500">
        No hay clientes registrados.
      </div>

      <div v-else class="mt-6 space-y-3">
        <ClientCard
          v-for="client in clients"
          :key="client.id"
          :client="client"
          :selected="client.id === selectedClientId"
          @select="emit('select', client)"
          @new-contact="emit('new-contact', client)"
          @edit="emit('edit', client)"
          @delete="emit('delete', client)"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { Input } from '../ui/input';
import { Button } from '../ui/button';
import { Select, SelectTrigger, SelectValue, SelectContent, SelectItem } from '../ui/select';
import ClientCard from './ClientCard.vue';

defineProps({
  clients: {
    type: Array,
    required: true,
  },
  search: {
    type: String,
    default: '',
  },
  stateFilter: {
    type: String,
    default: 'all',
  },
  loading: {
    type: Boolean,
    default: false,
  },
  selectedClientId: {
    type: [Number, String],
    default: null,
  },
});

const emit = defineEmits(['new-client', 'search', 'filter', 'select', 'new-contact', 'edit', 'delete']);
</script>
