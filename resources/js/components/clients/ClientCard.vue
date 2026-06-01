<template>
  <article @click="emit('select')"
    :class="[
      'cursor-pointer rounded-3xl border p-4 shadow-sm transition-colors',
      selected
        ? 'border-sky-400 bg-sky-50'
        : 'border-slate-200 bg-slate-50 hover:border-slate-300'
    ]">
    <div class="flex items-start justify-between gap-4">
      <div>
        <p class="text-sm font-semibold text-slate-900">{{ client.name }}</p>
        <p class="mt-1 text-sm text-slate-500">{{ client.company_name }}</p>
      </div>
      <Badge :variant="stateBadgeVariant">
        {{ stateLabel }}
      </Badge>
    </div>
    <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-slate-600">
      <span>{{ client.contacts_count || 0 }} contactos</span>
    </div>
  </article>
</template>

<script setup>
import { computed } from 'vue';
import { Badge } from '../ui/badge';

const props = defineProps({
  client: {
    type: Object,
    required: true,
  },
  selected: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['select', 'edit', 'delete']);

const stateLabels = { active: 'Activo', inactive: 'Inactivo', prospect: 'Prospecto' };

const stateLabel = computed(() => stateLabels[props.client.state] || props.client.state);

const stateBadgeVariant = computed(() => {
  const map = { active: 'active', inactive: 'inactive', prospect: 'prospect' };
  return map[props.client.state] || 'secondary';
});
</script>
