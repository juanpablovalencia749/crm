<template>
  <AlertDialog :open="open" @update:open="$emit('update:open', $event)">
    <AlertDialogContent>
      <AlertDialogHeader>
        <AlertDialogTitle>{{ title }}</AlertDialogTitle>
        <AlertDialogDescription>{{ description }}</AlertDialogDescription>
      </AlertDialogHeader>

      <AlertDialogFooter class="gap-3 pt-4">
        <AlertDialogCancel class="rounded-xl font-medium border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
          Cancelar
        </AlertDialogCancel>
        <AlertDialogAction
          class="bg-destructive text-white hover:bg-destructive/90 rounded-xl font-medium px-4 py-2 transition-colors"
          @click="handleConfirm"
        >
          {{ confirmText }}
        </AlertDialogAction>
      </AlertDialogFooter>
    </AlertDialogContent>
  </AlertDialog>
</template>

<script setup>
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
} from '../ui/alert-dialog';

const props = defineProps({
  open: { type: Boolean, required: true },
  title: { type: String, default: 'Confirmar eliminación' },
  description: {
    type: String,
    default: '¿Estás seguro que quieres continuar con esta acción? Esta operación no se puede deshacer.',
  },
  confirmText: { type: String, default: 'Eliminar' },
});

const emit = defineEmits(['update:open', 'confirm']);

function handleConfirm() {
  emit('confirm');
}
</script>
