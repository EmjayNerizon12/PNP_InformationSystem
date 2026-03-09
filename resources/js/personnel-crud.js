const initPersonnelCrud = () => {
    const root = document.getElementById('personnel-crud');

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

    const form = document.getElementById('personnel-form');
    const table = document.getElementById('personnel-table');
    const flash = document.getElementById('personnel-flash-message');
    const formError = document.getElementById('personnel-form-error');
    const submitBtn = document.getElementById('personnel-submit-btn');
    const cancelBtn = document.getElementById('personnel-cancel-btn');

    const deleteName = document.getElementById('delete-personnel-name');
    const confirmDeleteBtn = document.getElementById('confirm-delete-personnel-btn');
    const searchNameInput = document.getElementById('table_search_name');
    const rankFilter = document.getElementById('table_filter_rank');
    const eligibilityFilter = document.getElementById('table_filter_eligibility');
    const firearmFilter = document.getElementById('table_filter_firearm');
    const courseFilter = document.getElementById('table_filter_course');
    const resetFiltersBtn = document.getElementById('table_filters_reset');

    let pendingDeleteId = null;

    const fields = [
        'personnel_id',
        'fname', 'mname', 'lname', 'suffix_name', 'birthday', 'contact_number', 'weight',
        'rank_id', 'badge_no', 'payslip_account', 'date_entered_service', 'last_promotion_date', 'highest_mandatory_training_date', 'eligibility_id',
        'course_id', 'completion_date', 'firearm_id', 'serial_number',
    ];

    const getEl = (id) => document.getElementById(id);

    const payloadFromForm = () => ({
        personnel_id: getEl('personnel_id').value,

        fname: getEl('fname').value.trim(),
        mname: getEl('mname').value.trim() || null,
        lname: getEl('lname').value.trim(),
        suffix_name: getEl('suffix_name').value.trim() || null,

        birthday: getEl('birthday').value || null,
        contact_number: getEl('contact_number').value.trim() || null,
        weight: getEl('weight').value || null,

        rank_id: getEl('rank_id').value || null,
        badge_no: getEl('badge_no').value.trim() || null,
        payslip_account: getEl('payslip_account').value.trim() || null,
        date_entered_service: getEl('date_entered_service').value || null,
        last_promotion_date: getEl('last_promotion_date').value || null,
        highest_mandatory_training_date: getEl('highest_mandatory_training_date').value || null,
        eligibility_id: getEl('eligibility_id').value || null,

        course_id: getEl('course_id').value || null,
        completion_date: getEl('completion_date').value || null,
        firearm_id: getEl('firearm_id').value || null,
        serial_number: getEl('serial_number').value.trim() || null,
    });

    const fillForm = (record) => {
        fields.forEach((key) => {
            if (!getEl(key)) return;
            getEl(key).value = record?.[key] ?? '';
        });

        submitBtn.textContent = 'Update Personnel';
        cancelBtn.classList.remove('hidden');
        formError.classList.add('hidden');
    };

    const resetForm = () => {
        form.reset();
        fields.forEach((key) => {
            if (getEl(key)?.type === 'hidden') {
                getEl(key).value = '';
            }
        });
        submitBtn.textContent = 'Save Personnel';
        cancelBtn.classList.add('hidden');
        formError.classList.add('hidden');
        formError.textContent = '';
    };

    const showFlash = (message, type = 'success') => {
        flash.className = 'rounded-md px-3 py-2 text-sm';
        flash.classList.add(type === 'success' ? 'bg-green-50' : 'bg-red-50');
        flash.classList.add(type === 'success' ? 'text-green-700' : 'text-red-700');
        flash.textContent = message;
        flash.classList.remove('hidden');

        setTimeout(() => flash.classList.add('hidden'), 3000);
    };

    const getUpdateUrl = (id) => updateUrlTemplate.replace('__ID__', id);
    const getDestroyUrl = (id) => destroyUrlTemplate.replace('__ID__', id);
    const displayValue = (value) => (value === null || value === undefined || value === '' ? '-' : String(value));

    const showViewDetails = (record) => {
        const set = (key, value) => {
            const el = getEl(`view_${key}`);
            if (el) {
                el.textContent = displayValue(value);
            }
        };

        set('full_name', record.full_name);
        set('fname', record.fname);
        set('mname', record.mname);
        set('lname', record.lname);
        set('suffix_name', record.suffix_name);
        set('birthday', record.birthday);
        set('contact_number', record.contact_number);
        set('weight', record.weight);

        set('rank', record.rank_name || record.rank_id);
        set('badge_no', record.badge_no);
        set('payslip_account', record.payslip_account);
        set('date_entered_service', record.date_entered_service);
        set('last_promotion_date', record.last_promotion_date);
        set('highest_mandatory_training_date', record.highest_mandatory_training_date);
        set('eligibility', record.eligibility_name || record.eligibility_id);

        set('course', record.course_name || record.course_id);
        set('completion_date', record.completion_date);

        set('firearm', record.firearm_name || record.firearm_id);
        set('serial_number', record.serial_number);

        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'view-personnel' }));
    };

    const renderRows = (records) => {
        if (!records.length) {
            table.innerHTML = '<tr><td colspan="8" class="px-4 py-4 text-sm text-gray-500">No personnel records found.</td></tr>';
            return;
        }

        table.innerHTML = records.map((record) => {
            const id = record.personnel_id;
            const displayName = (record.full_name || '').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
            const rank = (record.rank_name || record.rank_id || '').toString().replaceAll('<', '&lt;').replaceAll('>', '&gt;');
            const badge = (record.badge_no || '').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
            const contact = (record.contact_number || '').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
            const eligibility = (record.eligibility_name || record.eligibility_id || '').toString().replaceAll('<', '&lt;').replaceAll('>', '&gt;');
            const firearm = (record.firearm_name || record.firearm_id || '').toString().replaceAll('<', '&lt;').replaceAll('>', '&gt;');
            const course = (record.course_name || record.course_id || '').toString().replaceAll('<', '&lt;').replaceAll('>', '&gt;');

            return `
                <tr data-row-id="${id}">
                    <td class="px-4 py-3 text-sm text-gray-800">${displayName}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${rank}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${badge}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${contact}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${eligibility}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${firearm}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course}</td>
                    <td class="px-4 py-3 text-right">
                        <button type="button" data-action="view" data-id="${id}" class="mr-2 inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">View</button>
                        <button type="button" data-action="edit" data-id="${id}" class="mr-2 inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Edit</button>
                        <button type="button" data-action="delete" data-id="${id}" data-name="${displayName}" class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">Delete</button>
                    </td>
                </tr>
            `;
        }).join('');
    };

    let recordsCache = [];
    const filteredRecords = () => {
        const searchName = (searchNameInput?.value || '').trim().toLowerCase();
        const rankId = rankFilter?.value || '';
        const eligibilityId = eligibilityFilter?.value || '';
        const firearmId = firearmFilter?.value || '';
        const courseId = courseFilter?.value || '';

        return recordsCache.filter((record) => {
            const name = String(record.full_name || '').toLowerCase();
            const matchesName = !searchName || name.includes(searchName);
            const matchesRank = !rankId || String(record.rank_id || '') === rankId;
            const matchesEligibility = !eligibilityId || String(record.eligibility_id || '') === eligibilityId;
            const matchesFirearm = !firearmId || String(record.firearm_id || '') === firearmId;
            const matchesCourse = !courseId || String(record.course_id || '') === courseId;

            return matchesName && matchesRank && matchesEligibility && matchesFirearm && matchesCourse;
        });
    };

    const applyFilters = () => {
        renderRows(filteredRecords());
    };

    const applyFiltersFromQuery = () => {
        const params = new URLSearchParams(window.location.search);

        const name = params.get('name');
        const rankId = params.get('rank_id');
        const eligibilityId = params.get('eligibility_id');
        const firearmId = params.get('firearm_id');
        const courseId = params.get('course_id');

        if (searchNameInput && name) searchNameInput.value = name;
        if (rankFilter && rankId) rankFilter.value = rankId;
        if (eligibilityFilter && eligibilityId) eligibilityFilter.value = eligibilityId;
        if (firearmFilter && firearmId) firearmFilter.value = firearmId;
        if (courseFilter && courseId) courseFilter.value = courseId;
    };

    const loadItems = async () => {
        table.innerHTML = '<tr><td colspan="8" class="px-4 py-4 text-sm text-gray-500">Loading...</td></tr>';
        try {
            const response = await window.axios.get(itemsUrl);
            recordsCache = response.data.data || [];
            applyFilters();
        } catch (error) {
            table.innerHTML = '<tr><td colspan="8" class="px-4 py-4 text-sm text-red-600">Failed to load personnel.</td></tr>';
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        formError.classList.add('hidden');

        const payload = payloadFromForm();
        const id = payload.personnel_id;

        try {
            if (id) {
                await window.axios.put(getUpdateUrl(id), payload);
                showFlash('Personnel updated successfully.');
            } else {
                await window.axios.post(storeUrl, payload);
                showFlash('Personnel created successfully.');
            }

            resetForm();
            await loadItems();
        } catch (error) {
            const message = error?.response?.data?.message
                || Object.values(error?.response?.data?.errors || {})?.[0]?.[0]
                || 'Failed to save personnel record.';

            formError.textContent = message;
            formError.classList.remove('hidden');
        }
    });

    cancelBtn.addEventListener('click', resetForm);

    table.addEventListener('click', (event) => {
        const target = event.target;
        const action = target?.dataset?.action;
        const id = Number(target?.dataset?.id || 0);

        if (!action || !id) return;

        if (action === 'view') {
            const record = recordsCache.find((r) => Number(r.personnel_id) === id);
            if (record) {
                showViewDetails(record);
            }
            return;
        }

        if (action === 'edit') {
            const record = recordsCache.find((r) => Number(r.personnel_id) === id);
            if (record) {
                fillForm(record);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
            return;
        }

        if (action === 'delete') {
            pendingDeleteId = id;
            deleteName.textContent = target?.dataset?.name || 'selected personnel';
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'confirm-delete-personnel' }));
        }
    });

    confirmDeleteBtn?.addEventListener('click', async () => {
        if (!pendingDeleteId) return;

        try {
            await window.axios.delete(getDestroyUrl(pendingDeleteId));
            showFlash('Personnel deleted successfully.');
            if (String(pendingDeleteId) === getEl('personnel_id').value) {
                resetForm();
            }
            pendingDeleteId = null;
            window.dispatchEvent(new CustomEvent('close-modal', { detail: 'confirm-delete-personnel' }));
            await loadItems();
        } catch (error) {
            showFlash('Failed to delete personnel.', 'error');
        }
    });

    window.addEventListener('close-modal', (event) => {
        if (event.detail === 'confirm-delete-personnel') {
            pendingDeleteId = null;
        }
    });

    [searchNameInput, rankFilter, eligibilityFilter, firearmFilter, courseFilter].forEach((el) => {
        el?.addEventListener('input', applyFilters);
        el?.addEventListener('change', applyFilters);
    });

    resetFiltersBtn?.addEventListener('click', () => {
        if (searchNameInput) searchNameInput.value = '';
        if (rankFilter) rankFilter.value = '';
        if (eligibilityFilter) eligibilityFilter.value = '';
        if (firearmFilter) firearmFilter.value = '';
        if (courseFilter) courseFilter.value = '';
        applyFilters();
    });

    applyFiltersFromQuery();
    resetForm();
    loadItems();
};

document.addEventListener('DOMContentLoaded', initPersonnelCrud);



