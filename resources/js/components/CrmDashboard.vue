<template>
  <div class="min-h-screen bg-slate-50">
    <Header />

    <main class="mx-auto max-w-full px-4 py-6 sm:px-6">
      <div class="grid gap-6 lg:grid-cols-3">
        <!-- SECCIÓN DE LA IZQUIERDA: Lista de Clientes -->
        <section ref="clientsSection" class="lg:col-span-1 space-y-6">
          <ClientsList
            :clients="store.clients"
            :search="store.search"
            :state-filter="store.stateFilter"
            :loading="store.loading"
            :selected-client-id="store.selectedClient?.id"
            @new-client="handleOpenClientDialog"
            @search="handleSearch"
            @filter="handleFilter"
            @select="handleSelectClient"
            @edit="handleEditClient"
            @delete="handleDeleteClient"
          />
        </section>

        <!-- SECCIÓN DE LA DERECHA: Detalle o Selector -->
        <section class="lg:col-span-2 space-y-6">
          <ClientDetail
            v-if="store.hasSelectedClient"
            :client="store.selectedClient"
            :contacts="store.contacts"
            :loading="store.loading"
            @back="handleDeselectClient"
            @new-contact="handleOpenContactDialog"
            @edit-contact="handleEditContact"
            @delete-contact="handleDeleteContact"
            @edit-client="handleEditClient"
            @delete-client="handleDeleteClient"
          />
          <div v-else class="rounded-3xl border border-dashed border-slate-200 bg-white p-12 text-center flex flex-col items-center justify-center min-h-[400px] shadow-sm animate-in fade-in duration-300">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-50 text-slate-400">
              <User class="h-6 w-6" />
            </div>
            <h3 class="mt-4 text-sm font-semibold text-slate-900">Ningún cliente seleccionado</h3>
            <p class="mt-1 text-xs text-slate-500 max-w-xs">
              Selecciona un cliente de la lista de la izquierda para ver sus detalles, notas y contactos asociados.
            </p>
          </div>
        </section>
      </div>
    </main>

    <!-- Dialogs -->
    <ClientFormDialog
      :open="showClientDialog"
      :form="store.clientForm"
      :error="store.error"
      @update:open="showClientDialog = $event"
      @update:form="store.clientForm = $event"
      @save="handleSaveClient"
    />

    <ContactFormDialog
      v-if="store.hasSelectedClient"
      :open="showContactDialog"
      :selected-client="store.selectedClient"
      :form="store.contactForm"
      :error="store.error"
      @update:open="showContactDialog = $event"
      @update:form="store.contactForm = $event"
      @save="handleSaveContact"
    />

    <ConfirmDialog
      :open="deleteDialogOpen"
      :title="deleteDialogTitle"
      :description="deleteDialogDescription"
      confirmText="Eliminar"
      @update:open="handleCloseDeleteDialog"
      @confirm="handleConfirmDelete"
    />
  </div>
</template>

<script setup>
import { computed, ref, onMounted, watch } from 'vue';
import { useCrmStore } from '../stores/crm';
import Header from './layout/Header.vue';
import ClientsList from './clients/ClientsList.vue';
import ClientFormDialog from './clients/ClientFormDialog.vue';
import ClientDetail from './clients/ClientDetail.vue';
import ContactFormDialog from './contacts/ContactFormDialog.vue';
import ConfirmDialog from './common/ConfirmDialog.vue';
import { User } from '@lucide/vue';
import { toast } from 'vue-sonner';

const store = useCrmStore();
const showClientDialog = ref(false);
const showContactDialog = ref(false);
const deleteDialogOpen = ref(false);
const pendingDelete = ref(null);
const pendingDeleteType = ref('client');
const clientsSection = ref(null);

const deleteTargetLabel = computed(() =>
  pendingDeleteType.value === 'client' ? 'cliente' : 'contacto',
);
const deleteDialogTitle = computed(() =>
  pendingDelete.value ? `Eliminar ${deleteTargetLabel.value}` : 'Confirmar eliminación',
);
const deleteDialogDescription = computed(() =>
  pendingDelete.value
    ? `¿Estás seguro que quieres eliminar el ${deleteTargetLabel.value} ${pendingDelete.value.name}? Esta acción no se puede deshacer.`
    : '¿Estás seguro que quieres continuar con esta acción? Esta operación no se puede deshacer.',
);

// Manejadores de Diálogos de Clientes
function handleOpenClientDialog() {
  store.error = null;
  store.resetClientForm();
  showClientDialog.value = true;
}

function handleEditClient(client) {
  store.error = null;
  store.editClient(client);
  showClientDialog.value = true;
}

async function handleSaveClient() {
  const isNew = !store.clientForm.id;
  const name = store.clientForm.name;
  await store.saveClient();
  if (!store.error) {
    showClientDialog.value = false;
    toast.success(isNew ? 'Cliente creado' : 'Cliente actualizado', {
      description: isNew
        ? `"${name}" se ha agregado a tu lista de clientes.`
        : `Los datos de "${name}" se han guardado correctamente.`,
    });
  }
}

// Manejadores de Búsqueda y Filtro
async function handleSearch(search) {
  store.search = search;
  await store.loadClients();
}

async function handleFilter(state) {
  store.stateFilter = state;
  await store.loadClients();
}

async function handleSelectClient(client) {
  await store.selectClient(client);

  const url = new URL(window.location.href);
  url.searchParams.set('client', client.id);
  window.history.replaceState({}, '', url.toString());
}

function handleDeselectClient() {
  store.selectedClient = null;
  store.contacts = [];

  const url = new URL(window.location.href);
  url.searchParams.delete('client');
  window.history.replaceState({}, '', url.toString());
}

function handleDeleteClient(client) {
  pendingDelete.value = client;
  pendingDeleteType.value = 'client';
  deleteDialogOpen.value = true;
}

function handleDeleteContact(contact) {
  pendingDelete.value = contact;
  pendingDeleteType.value = 'contact';
  deleteDialogOpen.value = true;
}

async function handleConfirmDelete() {
  if (!pendingDelete.value) return;

  const name = pendingDelete.value.name;

  if (pendingDeleteType.value === 'client') {
    await store.deleteClient(pendingDelete.value);

    if (store.error) {
      toast.error('Error al eliminar cliente', {
        description: store.error,
      });
      return;
    }

    toast.error('Cliente eliminado', {
      description: `"${name}" y sus contactos han sido eliminados permanentemente.`,
    });
  } else {
    await store.deleteContact(pendingDelete.value);
    if (store.error) {
      toast.error('Error al eliminar contacto', {
        description: store.error,
      });
      return;
    }
    toast.error('Contacto eliminado', {
      description: `"${name}" ha sido eliminado del cliente.`,
    });
  }

  pendingDelete.value = null;
  deleteDialogOpen.value = false;
}

function handleCloseDeleteDialog(value) {
  deleteDialogOpen.value = value;

  if (!value) {
    setTimeout(() => {
      if (!deleteDialogOpen.value) {
        pendingDelete.value = null;
      }
    }, 100);
  }
}

function handleShowClients() {
  if (clientsSection.value) {
    clientsSection.value.scrollIntoView({ behavior: 'smooth', block: 'start' });
    return;
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Ciclo de vida
onMounted(async () => {
  await store.loadClients();

  const params = new URLSearchParams(window.location.search);
  const clientId = params.get('client');

  if (clientId) {
    const client = store.clients.find((item) => String(item.id) === clientId);

    if (client) {
      await store.selectClient(client);
    }
  }
});

watch([() => store.search, () => store.stateFilter], async () => {
  await store.loadClients();
});
</script>
