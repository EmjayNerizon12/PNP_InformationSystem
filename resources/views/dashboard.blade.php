<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6">
                <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                    <p class="text-sm font-medium text-gray-500">Total Personnel</p>
                    <p class="mt-2 text-4xl font-bold text-gray-900">{{ number_format($totalPersonnel) }}</p>
                </div>

                <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                        <h3 class="text-base font-semibold text-gray-900">Personnel by Firearm</h3>
                        <div class="mt-4 space-y-3">
                            @forelse($firearmCounts as $item)
                                <div>
                                    <div class="mb-1 flex items-center justify-between gap-3">
                                        <p class="text-sm text-gray-700">{{ $item->name }}</p>
                                        <div class="flex items-center gap-3">
                                            <p class="text-sm font-semibold text-gray-900">{{ $item->total }}</p>
                                            <a href="{{ route('personnels.index', ['firearm_id' => $item->id]) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">View</a>
                                        </div>
                                    </div>
                                    <div class="h-2 rounded bg-gray-100">
                                        <div
                                            class="h-2 rounded bg-blue-600"
                                            style="width: {{ ($item->total / $maxFirearmCount) * 100 }}%"
                                        ></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No firearm data yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                        <h3 class="text-base font-semibold text-gray-900">Personnel by Rank</h3>
                        <div class="mt-4 space-y-3">
                            @forelse($rankCounts as $item)
                                <div>
                                    <div class="mb-1 flex items-center justify-between gap-3">
                                        <p class="text-sm text-gray-700">{{ $item->name }}</p>
                                        <div class="flex items-center gap-3">
                                            <p class="text-sm font-semibold text-gray-900">{{ $item->total }}</p>
                                            <a href="{{ route('personnels.index', ['rank_id' => $item->id]) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">View</a>
                                        </div>
                                    </div>
                                    <div class="h-2 rounded bg-gray-100">
                                        <div
                                            class="h-2 rounded bg-emerald-600"
                                            style="width: {{ ($item->total / $maxRankCount) * 100 }}%"
                                        ></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No rank data yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                        <h3 class="text-base font-semibold text-gray-900">Personnel by Eligibility</h3>
                        <div class="mt-4 space-y-3">
                            @forelse($eligibilityCounts as $item)
                                <div>
                                    <div class="mb-1 flex items-center justify-between gap-3">
                                        <p class="text-sm text-gray-700">{{ $item->name }}</p>
                                        <div class="flex items-center gap-3">
                                            <p class="text-sm font-semibold text-gray-900">{{ $item->total }}</p>
                                            <a href="{{ route('personnels.index', ['eligibility_id' => $item->id]) }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700">View</a>
                                        </div>
                                    </div>
                                    <div class="h-2 rounded bg-gray-100">
                                        <div
                                            class="h-2 rounded bg-amber-600"
                                            style="width: {{ ($item->total / $maxEligibilityCount) * 100 }}%"
                                        ></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No eligibility data yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                        <h3 class="text-base font-semibold text-gray-900">Personnel by Course</h3>
                        <div class="mt-4 space-y-3">
                            @forelse($courseCounts as $item)
                                <div>
                                    <div class="mb-1 flex items-center justify-between gap-3">
                                        <p class="text-sm text-gray-700">{{ $item->name }}</p>
                                        <div class="flex items-center gap-3">
                                            <p class="text-sm font-semibold text-gray-900">{{ $item->total }}</p>
                                            <a href="{{ route('personnels.index', ['course_id' => $item->id]) }}" class="text-xs font-semibold text-violet-600 hover:text-violet-700">View</a>
                                        </div>
                                    </div>
                                    <div class="h-2 rounded bg-gray-100">
                                        <div
                                            class="h-2 rounded bg-violet-600"
                                            style="width: {{ ($item->total / $maxCourseCount) * 100 }}%"
                                        ></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No course data yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
