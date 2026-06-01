<template>
  <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
      <div>
        <h2 class="text-lg font-semibold text-slate-900">
          {{ hasSelectedClient ? 'Cliente' : 'Clientes' }}
        </h2>
        <p class="mt-1 text-sm text-slate-500">
          Selecciona un cliente para ver sus datos y todos sus contactos.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <Button variant="outline" size="sm" @click="emit('show-clients')">
          Ver lista de clientes
        </Button>

        <DropdownMenu>
          <DropdownMenuTrigger asChild>
            <Button variant="outline" size="sm">
              Cambiar cliente
            </Button>
          </DropdownMenuTrigger>
          <DropdownMenuContent align="end" side="bottom" class="w-56">
            <DropdownMenuLabel>Clientes recientes</DropdownMenuLabel>
            <DropdownMenuSeparator />
            <DropdownMenuItem
              v-for="client in firstClients"
              :key="client.id"
              @click="emit('select', client)"
            >
              {{ client.name }}
            </DropdownMenuItem>
            <DropdownMenuSeparator />
            <DropdownMenuItem @click="emit('show-clients')">
              Ver todos los clientes
            </DropdownMenuItem>
          </DropdownMenuContent>
        </DropdownMenu>

        <Button
          v-if="hasSelectedClient"
          variant="default"
          size="sm"
          @click="emit('new-contact')"
        >
          Agregar contacto
        </Button>
      </div>
    </div>

    <div v-if="hasSelectedClient" class="mt-6 rounded-3xl border border-slate-200 bg-slate-50 p-4">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="text-sm font-semibold text-slate-900">{{ selectedClient.name }}</p>
          <p class="text-sm text-slate-500">{{ selectedClient.company_name }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-sm text-slate-600">
          <Badge variant="secondary">{{ selectedClient.state }}</Badge>
          <span>Contactos: {{ selectedClient.contacts_count || 0 }}</span>
        </div>
      </div>
    </div>

    <div v-if="!hasSelectedClient" class="mt-6 rounded-3xl border border-dashed border-slate-200 bg-slate-50 p-6 text-sm text-slate-500">
      Selecciona un cliente en la parte superior para ver sus contactos y agregar uno nuevo.
    </div>

    <div v-if="hasSelectedClient" class="mt-6">
      <div v-if="loading" class="text-sm text-slate-500">
        Cargando contactos…
      </div>

      <div v-else-if="contacts.length === 0" class="rounded-3xl border border-slate-200 bg-white p-6 text-sm text-slate-500">
        No hay contactos registrados para este cliente.
      </div>

      <div v-else class="space-y-3">
        <ContactCard
          v-for="contact in contacts"
          :key="contact.id"
          :contact="contact"
          @edit="emit('edit', contact)"
          @delete="emit('delete', contact)"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Button } from '../ui/button';
import { Badge } from '../ui/badge';
import {
  DropdownMenu,
  DropdownMenuTrigger,
  DropdownMenuContent,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuItem,
} from '../ui/dropdown-menu';
import ContactCard from './ContactCard.vue';

defineProps({
  clients: {
    type: Array,
    required: true,
  },
  selectedClient: {
    type: Object,
    default: null,
  },
  contacts: {
    type: Array,
    required: true,
  },
  hasSelectedClient: {
    type: Boolean,
    default: false,
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['new-contact', 'edit', 'delete', 'select', 'show-clients']);

const firstClients = computed(() => clients.slice(0, 5));
</script>
