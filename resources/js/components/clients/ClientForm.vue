<template>
  <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="mb-6">
      <h2 class="text-lg font-semibold text-slate-900">
        {{ form.id ? 'Editar cliente' : 'Nuevo cliente' }}
      </h2>
      <p class="mt-1 text-sm text-slate-500">Los cambios se guardan con un solo clic.</p>
    </div>

    <form @submit.prevent="emit('save')" class="space-y-4">
      <div class="space-y-2">
        <Label for="name">Nombre del cliente</Label>
        <Input
          id="name"
          v-model="name"
          placeholder="Nombre completo"
          required
        />
      </div>

      <div class="space-y-2">
        <Label for="company">Razón social</Label>
        <Input
          id="company"
          v-model="company_name"
          placeholder="Empresa"
          required
        />
      </div>

      <div class="grid gap-4 sm:grid-cols-2">
        <div class="space-y-2">
          <Label for="state">Estado</Label>
          <Select v-model="state">
            <SelectTrigger class="w-full justify-between">
              <SelectValue placeholder="Selecciona un estado" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="active">Activo</SelectItem>
              <SelectItem value="inactive">Inactivo</SelectItem>
              <SelectItem value="prospect">Prospecto</SelectItem>
            </SelectContent>
          </Select>
        </div>
        <div class="space-y-2">
          <Label for="website">Sitio web</Label>
          <Input
            id="website"
            v-model="website"
            placeholder="https://ejemplo.com"
          />
        </div>
      </div>

      <div class="space-y-2">
        <Label for="notes">Notas</Label>
        <textarea
          id="notes"
          v-model="notes"
          rows="4"
          placeholder="Notas adicionales..."
          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-100"
        ></textarea>
      </div>

      <div class="flex flex-wrap gap-3">
        <Button type="submit" variant="default">
          Guardar cliente
        </Button>
        <Button type="button" variant="outline" @click="emit('reset')">
          Limpiar
        </Button>
      </div>

      <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
    </form>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Input } from '../ui/input';
import { Label } from '../ui/label';
import { Button } from '../ui/button';
import { Select, SelectTrigger, SelectValue, SelectContent, SelectItem } from '../ui/select';

const props = defineProps({
  form: {
    type: Object,
    required: true,
  },
  error: {
    type: String,
    default: null,
  },
});

const emit = defineEmits(['save', 'reset', 'update:form']);

const formData = computed({
  get: () => props.form,
  set: (newValue) => emit('update:form', newValue),
});

const name = computed({
  get: () => props.form.name,
  set: (value) => emit('update:form', { ...props.form, name: value }),
});

const company_name = computed({
  get: () => props.form.company_name,
  set: (value) => emit('update:form', { ...props.form, company_name: value }),
});

const state = computed({
  get: () => props.form.state,
  set: (value) => emit('update:form', { ...props.form, state: value }),
});

const website = computed({
  get: () => props.form.website,
  set: (value) => emit('update:form', { ...props.form, website: value }),
});

const notes = computed({
  get: () => props.form.notes,
  set: (value) => emit('update:form', { ...props.form, notes: value }),
});
</script>
