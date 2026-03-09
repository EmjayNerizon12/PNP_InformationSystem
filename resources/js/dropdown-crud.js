const initDropdownCrud = () => {
    const root = document.getElementById('dropdown-crud');

    if (!root || typeof window.axios === 'undefined') {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (csrfToken) {
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
    }

    const itemsUrl = root.dataset.itemsUrl;
    const storeUrl = root.dataset.storeUrl;
    const updateUrlTemplate = root.dataset.updateUrlTemplate;
    const destroyUrlTemplate = root.dataset.destroyUrlTemplate;
    const keyName = root.dataset.keyName;
    const label = root.dataset.label;

    const form = document.getElementById('dropdown-form');
    const idInput = document.getElementById('record-id');
    const nameInput = document.getElementById('record-name');
    const submitBtn = document.getElementById('submit-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const formError = document.getElementById('form-error');
    const flash = document.getElementById('flash-message');
    const table = document.getElementById('records-table');
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
    const deleteRecordName = document.getElementById('delete-record-name');

    let pendingDeleteId = null;

    const setFormMode = (editing) => {
        submitBtn.textContent = editing ? 'Update' : 'Save';
        cancelBtn.classList.toggle('hidden', !editing);
    };

    const clearError = () => {
        formError.classList.add('hidden');
        formError.textContent = '';
    };

    const showError = (message) => {
        formError.textContent = message;
        formError.classList.remove('hidden');
    };

    const showFlash = (message, type = 'success') => {
        flash.className = 'rounded-md px-3 py-2 text-sm';
        flash.classList.add(type === 'success' ? 'bg-green-50' : 'bg-red-50');
        flash.classList.add(type === 'success' ? 'text-green-700' : 'text-red-700');
        flash.textContent = message;
        flash.classList.remove('hidden');

        setTimeout(() => {
            flash.classList.add('hidden');
        }, 3000);
    };

    const resetForm = () => {
        idInput.value = '';
        nameInput.value = '';
        clearError();
        setFormMode(false);
    };

    const getUpdateUrl = (id) => updateUrlTemplate.replace('__ID__', id);
    const getDestroyUrl = (id) => destroyUrlTemplate.replace('__ID__', id);

    const renderRows = (items) => {
        if (!items.length) {
            table.innerHTML = '<tr><td colspan="2" class="px-4 py-4 text-sm text-gray-500">No records found.</td></tr>';
            return;
        }

        table.innerHTML = items
            .map((item) => {
                const id = item[keyName];
                const safeName = String(item.name ?? '').replaceAll('<', '&lt;').replaceAll('>', '&gt;');

                return `
                    <tr data-id="${id}" data-name="${safeName}">
                        <td class="px-4 py-3 text-sm text-gray-800">${safeName}</td>
                        <td class="px-4 py-3 text-right">
                            <button type="button" data-action="edit" data-id="${id}" class="mr-2 inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Edit</button>
                            <button type="button" data-action="delete" data-id="${id}" data-name="${safeName}" class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">Delete</button>
                        </td>
                    </tr>
                `;
            })
            .join('');
    };

    const loadItems = async () => {
        table.innerHTML = '<tr><td colspan="2" class="px-4 py-4 text-sm text-gray-500">Loading...</td></tr>';

        try {
            const response = await window.axios.get(itemsUrl);
            renderRows(response.data.data ?? []);
        } catch (error) {
            table.innerHTML = '<tr><td colspan="2" class="px-4 py-4 text-sm text-red-600">Failed to load records.</td></tr>';
        }
    };

    const closeDeleteModal = () => {
        window.dispatchEvent(new CustomEvent('close-modal', { detail: 'confirm-delete-dropdown' }));
    };

    const openDeleteModal = (id, name) => {
        pendingDeleteId = id;
        deleteRecordName.textContent = name || 'this record';
        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'confirm-delete-dropdown' }));
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearError();

        const id = idInput.value;
        const payload = { name: nameInput.value.trim() };

        if (!payload.name) {
            showError('Name is required.');
            return;
        }

        try {
            if (id) {
                await window.axios.put(getUpdateUrl(id), payload);
                showFlash(`${label} updated successfully.`);
            } else {
                await window.axios.post(storeUrl, payload);
                showFlash(`${label} created successfully.`);
            }

            resetForm();
            await loadItems();
        } catch (error) {
            const message = error?.response?.data?.errors?.name?.[0]
                ?? error?.response?.data?.message
                ?? 'Request failed. Please try again.';

            showError(message);
        }
    });

    cancelBtn.addEventListener('click', resetForm);

    table.addEventListener('click', async (event) => {
        const target = event.target;
        const action = target?.dataset?.action;
        const id = target?.dataset?.id;

        if (!action || !id) {
            return;
        }

        if (action === 'edit') {
            const row = target.closest('tr');
            idInput.value = id;
            nameInput.value = row?.dataset?.name ?? '';
            clearError();
            setFormMode(true);
            nameInput.focus();
            return;
        }

        if (action === 'delete') {
            const recordName = target?.dataset?.name || 'this record';
            openDeleteModal(id, recordName);
        }
    });

    confirmDeleteBtn?.addEventListener('click', async () => {
        if (!pendingDeleteId) {
            return;
        }

        try {
            await window.axios.delete(getDestroyUrl(pendingDeleteId));
            showFlash(`${label} deleted successfully.`);
            if (idInput.value === pendingDeleteId) {
                resetForm();
            }
            pendingDeleteId = null;
            closeDeleteModal();
            await loadItems();
        } catch (error) {
            const message = error?.response?.data?.message ?? 'Delete failed.';
            showFlash(message, 'error');
        }
    });

    window.addEventListener('close-modal', (event) => {
        if (event.detail === 'confirm-delete-dropdown') {
            pendingDeleteId = null;
        }
    });

    resetForm();
    loadItems();
};

document.addEventListener('DOMContentLoaded', initDropdownCrud);
