<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Personnel Information 
            </h2>
            <span class="text-sm text-gray-500">Management</span>
        </div>
    </x-slot>

    <div id="personnel-crud"
         class="max-w-7xl mx-auto space-y-6"
         data-items-url="{{ route('personnels.items') }}"
         data-store-url="{{ route('personnels.store') }}"
         data-update-url-template="{{ route('personnels.update', ['personnelId' => '__ID__']) }}"
         data-destroy-url-template="{{ route('personnels.destroy', ['personnelId' => '__ID__']) }}">

        <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6">
            <form id="personnel-form" class="space-y-6">
                <input type="hidden" id="personnel_id" value="">

                <div>
                    <h3 class="text-base font-semibold text-gray-900">Basic Information</h3>
                    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">First Name</label>
                            <input id="fname" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Middle Name</label>
                            <input id="mname" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Last Name</label>
                            <input id="lname" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Suffix Name (Optional)</label>
                            <input id="suffix_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Jr., Sr., III">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Birthday</label>
                            <input id="birthday" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Contact Number</label>
                            <input id="contact_number" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Weight (kg)</label>
                            <input id="weight" type="number" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-base font-semibold text-gray-900">Employment</h3>
                    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rank</label>
                            <select id="rank_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">Select rank</option>
                                @foreach($ranks as $rank)
                                    <option value="{{ $rank->rank_id }}">{{ $rank->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Badge No</label>
                            <input id="badge_no" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Payslip Account</label>
                            <input id="payslip_account" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date Entered Service</label>
                            <input id="date_entered_service" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Last Promotion Date</label>
                            <input id="last_promotion_date" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Highest Mandatory Training Date</label>
                            <input id="highest_mandatory_training_date" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Eligibility</label>
                            <select id="eligibility_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Select eligibility</option>
                                @foreach($eligibilities as $eligibility)
                                    <option value="{{ $eligibility->eligibility_id }}">{{ $eligibility->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-base font-semibold text-gray-900">Training (Optional)</h3>
                    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Course</label>
                            <select id="course_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Select course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->course_id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Completion Date</label>
                            <input id="completion_date" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-base font-semibold text-gray-900">Firearm (Optional)</h3>
                    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Firearm</label>
                            <select id="firearm_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Select firearm</option>
                                @foreach($firearms as $firearm)
                                    <option value="{{ $firearm->firearm_id }}">{{ $firearm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Serial Number</label>
                            <input id="serial_number" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>
                </div>

                <p id="personnel-form-error" class="text-sm text-red-600 hidden"></p>

                <div class="flex items-center gap-2">
                    <button type="submit" id="personnel-submit-btn" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Save Personnel</button>
                    <button type="button" id="personnel-cancel-btn" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 hidden">Cancel Edit</button>
                </div>
            </form>
        </div>

        <div id="personnel-flash-message" class="hidden rounded-md px-3 py-2 text-sm"></div>

        <div class="bg-white border border-gray-200 rounded-xl p-4 sm:p-6 overflow-x-auto">
            <div class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-6">
                <div class="lg:col-span-2">
                    <label for="table_search_name" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Search Name</label>
                    <input id="table_search_name" type="text" placeholder="Type full name..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label for="table_filter_rank" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Rank</label>
                    <select id="table_filter_rank" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">All ranks</option>
                        @foreach($ranks as $rank)
                            <option value="{{ $rank->rank_id }}">{{ $rank->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="table_filter_eligibility" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Eligibility</label>
                    <select id="table_filter_eligibility" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">All eligibilities</option>
                        @foreach($eligibilities as $eligibility)
                            <option value="{{ $eligibility->eligibility_id }}">{{ $eligibility->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="table_filter_firearm" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Firearm</label>
                    <select id="table_filter_firearm" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">All firearms</option>
                        @foreach($firearms as $firearm)
                            <option value="{{ $firearm->firearm_id }}">{{ $firearm->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="table_filter_course" class="block text-xs font-semibold uppercase tracking-wide text-gray-500">Course</label>
                    <select id="table_filter_course" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">All courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->course_id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <button type="button" id="table_filters_reset" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Reset Filters</button>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Badge</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Contact</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Eligibility</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Firearm</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Course</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="personnel-table" class="divide-y divide-gray-100 bg-white">
                    <tr>
                        <td colspan="8" class="px-4 py-4 text-sm text-gray-500">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <x-modal name="view-personnel" focusable maxWidth="2xl">
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900">Personnel Details</h2>

            <div class="mt-4 space-y-4">
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Basic Information</h3>
                    <dl class="mt-2 grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-2">
                        <div><dt class="text-xs font-medium text-gray-500">Full Name</dt><dd id="view_full_name" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">First Name</dt><dd id="view_fname" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Middle Name</dt><dd id="view_mname" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Last Name</dt><dd id="view_lname" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Suffix</dt><dd id="view_suffix_name" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Birthday</dt><dd id="view_birthday" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Contact Number</dt><dd id="view_contact_number" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Weight (kg)</dt><dd id="view_weight" class="text-sm text-gray-900">-</dd></div>
                    </dl>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Employment</h3>
                    <dl class="mt-2 grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-2">
                        <div><dt class="text-xs font-medium text-gray-500">Rank</dt><dd id="view_rank" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Badge No</dt><dd id="view_badge_no" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Payslip Account</dt><dd id="view_payslip_account" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Date Entered Service</dt><dd id="view_date_entered_service" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Last Promotion Date</dt><dd id="view_last_promotion_date" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Highest Mandatory Training Date</dt><dd id="view_highest_mandatory_training_date" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Eligibility</dt><dd id="view_eligibility" class="text-sm text-gray-900">-</dd></div>
                    </dl>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Training</h3>
                    <dl class="mt-2 grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-2">
                        <div><dt class="text-xs font-medium text-gray-500">Course</dt><dd id="view_course" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Completion Date</dt><dd id="view_completion_date" class="text-sm text-gray-900">-</dd></div>
                    </dl>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Firearm</h3>
                    <dl class="mt-2 grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-2">
                        <div><dt class="text-xs font-medium text-gray-500">Firearm</dt><dd id="view_firearm" class="text-sm text-gray-900">-</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Serial Number</dt><dd id="view_serial_number" class="text-sm text-gray-900">-</dd></div>
                    </dl>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'view-personnel')">Close</x-secondary-button>
            </div>
        </div>
    </x-modal>

    <x-modal name="confirm-delete-personnel" focusable maxWidth="md">
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900">Confirm Delete</h2>
            <p class="mt-2 text-sm text-gray-600">Delete personnel record: <span id="delete-personnel-name" class="font-semibold text-gray-800"></span>?</p>
            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'confirm-delete-personnel')">Cancel</x-secondary-button>
                <x-danger-button type="button" id="confirm-delete-personnel-btn">Delete</x-danger-button>
            </div>
        </div>
    </x-modal>
</x-app-layout>
