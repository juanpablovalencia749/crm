<template>
  <Dialog :open="open" @update:open="$emit('update:open', $event)">
    <DialogContent class="max-w-md">
      <DialogHeader>
        <DialogTitle>
          {{ form.id ? 'Editar cliente' : 'Nuevo cliente' }}
        </DialogTitle>
        <DialogDescription>
          Los cambios se guardan con un solo clic.
        </DialogDescription>
      </DialogHeader>

      <form @submit.prevent="handleSubmit" class="space-y-4">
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

        <p v-if="error" class="text-sm text-red-600">{{ error }}</p>

        <DialogFooter class="gap-3 pt-4">
          <Button type="button" variant="outline" @click="handleCancel">
            Cancelar
          </Button>
          <Button type="submit" variant="default">
            {{ form.id ? 'Actualizar' : 'Guardar' }} cliente
          </Button>
        </DialogFooter>
      </form>
    </DialogContent>
  </Dialog>
</template>

<script setup>
import { computed } from 'vue';
import { Input } from '../ui/input';
import { Label } from '../ui/label';
import { Button } from '../ui/button';
import { Select, SelectTrigger, SelectValue, SelectContent, SelectItem } from '../ui/select';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '../ui/dialog';

const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  form: {
    type: Object,
    required: true,
  },
  error: {
    type: String,
    default: null,
  },
});

const emit = defineEmits(['update:open', 'save', 'update:form']);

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

function handleSubmit() {
  emit('save');
}

function handleCancel() {
  emit('update:open', false);
}
</script>
