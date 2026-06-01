<template>
  <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <h3 class="text-base font-semibold text-slate-900">
      {{ form.id ? 'Editar contacto' : 'Nuevo contacto' }}
    </h3>

    <form @submit.prevent="emit('save')" class="mt-6 space-y-4">
      <div class="space-y-2">
        <Label for="contact-name">Nombre</Label>
        <Input
          id="contact-name"
          v-model="name"
          placeholder="Nombre completo"
          required
        />
      </div>

      <div class="space-y-2">
        <Label for="contact-email">Correo electrónico</Label>
        <Input
          id="contact-email"
          v-model="email"
          type="email"
          placeholder="correo@ejemplo.com"
          required
        />
      </div>

      <div class="grid gap-4 sm:grid-cols-2">
        <div class="space-y-2">
          <Label for="contact-title">Cargo</Label>
          <Input
            id="contact-title"
            v-model="title"
            placeholder="Ej: Gerente"
          />
        </div>
        <div class="space-y-2">
          <Label for="contact-phone">Teléfono</Label>
          <Input
            id="contact-phone"
            v-model="phone"
            placeholder="+1 (555) 000-0000"
          />
        </div>
      </div>

      <div class="flex items-center gap-2">
        <input
          id="is-primary"
          v-model="is_primary"
          type="checkbox"
          class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-sky-400"
        />
        <Label for="is-primary" class="mb-0 cursor-pointer">
          Marcar como contacto primario
        </Label>
      </div>

      <div class="flex flex-wrap gap-3">
        <Button type="submit" variant="default">
          Guardar contacto
        </Button>
        <Button type="button" variant="outline" @click="emit('reset')">
          Limpiar
        </Button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Input } from '../ui/input';
import { Label } from '../ui/label';
import { Button } from '../ui/button';

const props = defineProps({
  form: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['save', 'reset', 'update:form']);

const name = computed({
  get: () => props.form.name,
  set: (value) => emit('update:form', { ...props.form, name: value }),
});

const email = computed({
  get: () => props.form.email,
  set: (value) => emit('update:form', { ...props.form, email: value }),
});

const title = computed({
  get: () => props.form.title,
  set: (value) => emit('update:form', { ...props.form, title: value }),
});

const phone = computed({
  get: () => props.form.phone,
  set: (value) => emit('update:form', { ...props.form, phone: value }),
});

const is_primary = computed({
  get: () => props.form.is_primary,
  set: (value) => emit('update:form', { ...props.form, is_primary: value }),
});
</script>
