<template>
  <div class="space-y-6 animate-in fade-in slide-in-from-bottom-2 duration-300">
    <!-- Botón de retorno -->
    <div class="flex items-center justify-between">
      <Button
        variant="ghost"
        class="group -ml-2 flex items-center gap-2 text-slate-600 hover:text-slate-900 transition-colors duration-200"
        @click="emit('back')"
      >
        <ArrowLeft class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-1" />
        <span>Volver a la lista de clientes</span>
      </Button>
    </div>

    <!-- Encabezado del Cliente -->
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-4">
          <!-- Avatar del cliente con gradiente -->
          <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 font-semibold text-lg text-white shadow-md">
            {{ initials }}
          </div>

          <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <h2 class="text-2xl font-bold text-slate-900 leading-tight">{{ client.name }}</h2>
              <Badge variant="outline" :class="['px-2.5 py-0.5 rounded-full font-medium text-xs', badgeColorClass]">
                {{ stateLabel }}
              </Badge>
            </div>
            <p class="text-slate-500 font-medium flex items-center gap-1.5">
              <Building class="h-4 w-4 text-slate-400" />
              {{ client.company_name }}
            </p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <Button variant="outline" class="flex items-center gap-2 shadow-sm" @click="emit('edit-client', client)">
            <Edit class="h-4 w-4" />
            Editar cliente
          </Button>
          <Button variant="destructive" class="flex items-center gap-2 shadow-sm" @click="emit('delete-client', client)">
            <Trash2 class="h-4 w-4" />
            Eliminar
          </Button>
        </div>
      </div>
    </div>

    <!-- Cuadrícula de Detalle y Contactos -->
    <div class="grid gap-6 lg:grid-cols-3">
      <!-- Columna de Información (1/3) -->
      <div class="space-y-6 lg:col-span-1">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm space-y-6">
          <h3 class="text-base font-semibold text-slate-900">Información general</h3>
          
          <div class="space-y-4">
            <!-- Sitio Web -->
            <div class="space-y-1.5">
              <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Sitio Web</span>
              <div v-if="client.website" class="flex items-center gap-2">
                <Globe class="h-4 w-4 text-slate-400" />
                <a
                  :href="formattedWebsite"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline break-all"
                >
                  {{ client.website }}
                </a>
              </div>
              <p v-else class="text-sm text-slate-400 italic">No especificado</p>
            </div>

            <Separator />

            <!-- Notas -->
            <div class="space-y-1.5">
              <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Notas / Observaciones</span>
              <div v-if="client.notes" class="flex items-start gap-2">
                <FileText class="h-4 w-4 text-slate-400 mt-0.5 shrink-0" />
                <p class="text-sm text-slate-600 whitespace-pre-line leading-relaxed">{{ client.notes }}</p>
              </div>
              <p v-else class="text-sm text-slate-400 italic">Sin notas registradas</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Columna de Contactos (2/3) -->
      <div class="space-y-6 lg:col-span-2">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
          <div class="flex items-center justify-between gap-4">
            <div>
              <h3 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                Contactos
                <Badge variant="secondary" class="rounded-full bg-slate-100 font-semibold px-2 text-slate-800">
                  {{ contacts.length }}
                </Badge>
              </h3>
              <p class="mt-1 text-sm text-slate-500">Personas asociadas a este cliente.</p>
            </div>
            
            <Button size="sm" class="flex items-center gap-1.5 shadow-sm" @click="emit('new-contact')">
              <Plus class="h-4 w-4" />
              Agregar contacto
            </Button>
          </div>

          <!-- Estado de carga -->
          <div v-if="loading" class="mt-6 flex justify-center py-8 text-sm text-slate-500">
            Cargando contactos...
          </div>

          <!-- Estado vacío -->
          <div v-else-if="contacts.length === 0" class="mt-6 flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 py-10 px-4 text-center">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
              <User class="h-6 w-6" />
            </div>
            <h4 class="mt-4 text-sm font-semibold text-slate-900">No hay contactos registrados</h4>
            <p class="mt-1 text-xs text-slate-500 max-w-sm">Este cliente aún no tiene personas de contacto asignadas. Agrega el primero ahora.</p>
            <Button size="sm" variant="outline" class="mt-4 flex items-center gap-1.5" @click="emit('new-contact')">
              <Plus class="h-4 w-4" />
              Agregar contacto
            </Button>
          </div>

          <!-- Lista de Contactos -->
          <div v-else class="mt-6 space-y-3">
            <ContactCard
              v-for="contact in contacts"
              :key="contact.id"
              :contact="contact"
              @edit="emit('edit-contact', contact)"
              @delete="emit('delete-contact', contact)"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Button } from '../ui/button';
import { Badge } from '../ui/badge';
import { Separator } from '../ui/separator';
import ContactCard from '../contacts/ContactCard.vue';
import {
  ArrowLeft,
  Building,
  Globe,
  FileText,
  Plus,
  Edit,
  Trash2,
  User,
} from '@lucide/vue';

const props = defineProps({
  client: {
    type: Object,
    required: true,
  },
  contacts: {
    type: Array,
    required: true,
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits([
  'back',
  'new-contact',
  'edit-contact',
  'delete-contact',
  'edit-client',
  'delete-client',
]);

const initials = computed(() => {
  const name = props.client?.name || 'Cliente';
  return name
    .split(' ')
    .filter(Boolean)
    .map((part) => part[0])
    .slice(0, 2)
    .join('')
    .toUpperCase();
});

const formattedWebsite = computed(() => {
  const website = props.client?.website;
  if (!website) return '';
  if (/^https?:\/\//i.test(website)) {
    return website;
  }
  return `https://${website}`;
});

const badgeColorClass = computed(() => {
  const state = props.client?.state;
  if (state === 'active') {
    return 'bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20';
  }
  if (state === 'inactive') {
    return 'bg-rose-50 text-rose-700 border-rose-200/60 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/20';
  }
  return 'bg-blue-50 text-blue-700 border-blue-200/60 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20';
});

const stateLabel = computed(() => {
  const state = props.client?.state;
  if (state === 'active') return 'Activo';
  if (state === 'inactive') return 'Inactivo';
  if (state === 'prospect') return 'Prospecto';
  return state;
});
</script>
