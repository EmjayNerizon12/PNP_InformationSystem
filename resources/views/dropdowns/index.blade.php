<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $label }} Management
            </h2>
            <span class="text-sm text-gray-500">Create and maintain {{ strtolower($label) }} records.</span>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-6">
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="flex flex-wrap gap-2">
                @foreach ($types as $key => $meta)
                    <a href="{{ route('dropdowns.index', ['type' => $key]) }}"
                       class="inline-flex items-center rounded-lg border px-3 py-2 text-sm font-medium transition {{ $type === $key ? 'border-gray-900 bg-gray-900 text-white' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                        {{ $meta['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div id="dropdown-crud"
             class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6"
             data-items-url="{{ route('dropdowns.items', ['type' => $type]) }}"
             data-store-url="{{ route('dropdowns.store', ['type' => $type]) }}"
             data-update-url-template="{{ route('dropdowns.update', ['type' => $type, 'id' => '__ID__']) }}"
             data-destroy-url-template="{{ route('dropdowns.destroy', ['type' => $type, 'id' => '__ID__']) }}"
             data-key-name="{{ (new ($types[$type]['model']))->getKeyName() }}"
             data-label="{{ $label }}">
            <div class="space-y-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $label }}</h3>
                    <p class="text-sm text-gray-500">Create and maintain {{ strtolower($label) }} records.</p>
                </div>

                <div class="rounded-lg border border-gray-200 p-4">
                    <form id="dropdown-form" class="flex flex-col sm:flex-row gap-3">
                        <input type="hidden" id="record-id" value="">
                        <div class="flex-1">
                            <label for="record-name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input id="record-name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900" placeholder="Enter name" required>
                            <p id="form-error" class="mt-1 text-sm text-red-600 hidden"></p>
                        </div>
                        <div class="flex items-end gap-2">
                            <button type="submit" id="submit-btn" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Save</button>
                            <button type="button" id="cancel-btn" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 hidden">Cancel</button>
                        </div>
                    </form>
                </div>

                <div id="flash-message" class="hidden rounded-md px-3 py-2 text-sm"></div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Name</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="records-table" class="divide-y divide-gray-100 bg-white">
                            <tr>
                                <td colspan="2" class="px-4 py-4 text-sm text-gray-500">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="confirm-delete-dropdown" focusable maxWidth="md">
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900">
                Confirm Delete
            </h2>

            <p class="mt-2 text-sm text-gray-600">
                Are you sure you want to delete <span id="delete-record-name" class="font-semibold text-gray-800"></span>?
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'confirm-delete-dropdown')">
                    Cancel
                </x-secondary-button>

                <x-danger-button type="button" id="confirm-delete-btn">
                    Delete
                </x-danger-button>
            </div>
        </div>
    </x-modal>
</x-app-layout>
