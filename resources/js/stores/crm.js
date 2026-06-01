import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useCrmStore = defineStore('crm', () => {
    const user = ref(window.__APP__?.user || null);
    const clients = ref([]);
    const selectedClient = ref(null);
    const contacts = ref([]);
    const search = ref('');
    const stateFilter = ref('all');
    const clientForm = ref({ id: null, name: '', company_name: '', state: 'prospect', website: '', notes: '' });
    const contactForm = ref({ id: null, name: '', email: '', phone: '', title: '', is_primary: false });
    const loading = ref(false);
    const error = ref(null);

    const hasSelectedClient = computed(() => selectedClient.value !== null);

    function apiUrl(path) {
        return `/api/${path}`;
    }

    async function request(url, options = {}) {
        loading.value = true;
        error.value = null;

        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            ...options,
        });

        loading.value = false;

        if (!response.ok) {
            const payload = await response.json().catch(() => ({}));
            throw new Error(payload.message || response.statusText);
        }

        if (response.status === 204) {
            return null;
        }

        return response.json();
    }

    async function loadClients() {
        const params = new URLSearchParams();

        if (search.value) {
            params.set('search', search.value);
        }

        if (stateFilter.value && stateFilter.value !== 'all') {
            params.set('state', stateFilter.value);
        }

        const url = `/api/clients?${params.toString()}`;
        clients.value = await request(url);
    }

    async function loadContacts() {
        if (!selectedClient.value) {
            contacts.value = [];
            return;
        }

        contacts.value = await request(apiUrl(`clients/${selectedClient.value.id}/contacts`));
    }

    function resetClientForm() {
        clientForm.value = { id: null, name: '', company_name: '', state: 'prospect', website: '', notes: '' };
    }

    function editClient(client) {
        clientForm.value = { ...client };
        selectClient(client);
    }

    async function saveClient() {
        try {
            const payload = {
                name: clientForm.value.name,
                company_name: clientForm.value.company_name,
                state: clientForm.value.state,
                website: clientForm.value.website,
                notes: clientForm.value.notes,
            };

            if (clientForm.value.id) {
                await request(apiUrl(`clients/${clientForm.value.id}`), {
                    method: 'PUT',
                    body: JSON.stringify(payload),
                });
            } else {
                await request(apiUrl('clients'), {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });
            }

            await loadClients();
            resetClientForm();
        } catch (err) {
            error.value = err.message;
        }
    }

    async function deleteClient(client) {
        error.value = null;
        try {
            await request(apiUrl(`clients/${client.id}`), { method: 'DELETE' });

            if (selectedClient.value?.id === client.id) {
                selectedClient.value = null;
                contacts.value = [];
            }

            await loadClients();
        } catch (err) {
            error.value = err.message;
        }
    }

    function resetContactForm() {
        contactForm.value = { id: null, name: '', email: '', phone: '', title: '', is_primary: false };
    }

    function editContact(contact) {
        contactForm.value = { ...contact };
    }

    async function saveContact() {
        if (!selectedClient.value) {
            return;
        }

        const payload = {
            name: contactForm.value.name,
            email: contactForm.value.email,
            phone: contactForm.value.phone,
            title: contactForm.value.title,
            is_primary: contactForm.value.is_primary,
        };

        const isNewContact = !contactForm.value.id;
        error.value = null;

        try {
            if (contactForm.value.id) {
                await request(apiUrl(`contacts/${contactForm.value.id}`), {
                    method: 'PUT',
                    body: JSON.stringify(payload),
                });
            } else {
                await request(apiUrl(`clients/${selectedClient.value.id}/contacts`), {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });
            }

            if (isNewContact && selectedClient.value) {
                selectedClient.value = {
                    ...selectedClient.value,
                    contacts_count: (selectedClient.value.contacts_count || 0) + 1,
                };

                clients.value = clients.value.map((client) =>
                    client.id === selectedClient.value.id
                        ? { ...client, contacts_count: (client.contacts_count || 0) + 1 }
                        : client,
                );
            }

            await loadContacts();
            resetContactForm();
        } catch (err) {
            error.value = err.message;
        }
    }

    async function deleteContact(contact) {
        error.value = null;
        try {
            await request(apiUrl(`contacts/${contact.id}`), { method: 'DELETE' });
            await loadContacts();
        } catch (err) {
            error.value = err.message;
        }
    }

    async function selectClient(client) {
        selectedClient.value = client;
        resetContactForm();
        await loadContacts();
    }

    return {
        user,
        clients,
        selectedClient,
        contacts,
        search,
        stateFilter,
        clientForm,
        contactForm,
        loading,
        error,
        hasSelectedClient,
        loadClients,
        selectClient,
        resetClientForm,
        editClient,
        saveClient,
        deleteClient,
        resetContactForm,
        editContact,
        saveContact,
        deleteContact,
    };
});
