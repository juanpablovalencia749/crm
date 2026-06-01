<template>
  <article class="rounded-3xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
    <div class="flex items-start justify-between gap-4">
      <div>
        <p class="text-sm font-semibold text-slate-900">{{ contact.name }}</p>
        <p class="mt-1 text-sm text-slate-500">
          {{ contact.email }} · {{ contact.title || 'Sin cargo' }}
        </p>
      </div>
      <Badge variant="secondary">
        {{ contact.is_primary ? 'Primario' : 'Contacto' }}
      </Badge>
    </div>
    <div class="mt-4 flex flex-wrap gap-2 text-sm text-slate-600">
      <span>{{ contact.phone || 'Sin teléfono' }}</span>
      <Button variant="outline" size="sm" @click="emit('edit')">
        Editar
      </Button>
      <Button variant="destructive" size="sm" @click="emit('delete')">
        Eliminar
      </Button>
    </div>
  </article>
</template>

<script setup>
import { Badge } from '../ui/badge';
import { Button } from '../ui/button';

defineProps({
  contact: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['edit', 'delete']);
</script>
