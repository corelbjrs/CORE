<x-app-layout>
@php
    $jobTypes = [
        1 => 'Fulltime',
        2 => 'Parttime',
        3 => 'Contract/freelance',
        4 => 'Temporary/Seasonal',
    ];
    $hasActiveFilters = request()->hasAny(['job_type', 'skill', 'overseas_country', 'job_category']);
    $matchedOverseas = $jobs->where('rec_act', 'sra');
    $matchedOverseas = $jobs->where('rec_act', 'sra');
    $shownIds = $matchedOverseas->pluck('job_id')->filter()->unique()->all();

    $collabList = isset($collaborativeJobs)
        ? $collaborativeJobs->where('rec_act', 'sra')->whereNotIn('job_id', $shownIds)
        : collect();

    $mostSavedList = isset($mostSavedJobs)
        ? $mostSavedJobs->where('rec_act', 'sra')->whereNotIn('job_id', $shownIds)
        : collect();

    $newlyAddedList = isset($newlyAddedJobs)
        ? $newlyAddedJobs->where('rec_act', 'sra')->whereNotIn('job_id', $shownIds)
        : collect();
@endphp

<div class="container mx-auto px-4 py-8">
    <!-- Header with Toggle Button -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            @if(request()->has('show_all'))
                <h1 class="text-2xl font-bold text-gray-800">All Overseas Job Vacancies</h1>
                <p class="text-sm text-gray-600">
                    Showing the complete list of active overseas (SRA) vacancies with no search or skill filters applied.
                </p>
            @else
                <h1 class="text-2xl font-bold text-gray-800">Overseas Job Recommendations</h1>
                <p class="text-sm text-gray-600">
                    Showing active SRA overseas jobs matched to your skills profile alongside recommendations, latest postings, and top choices.
                </p>
            @endif
        </div>

        <!-- Filter Toggle and Reset Buttons -->
        <div class="flex items-center gap-2 self-start sm:self-center">
            @if(request()->has('show_all') || $hasActiveFilters)
                <a href="{{ route('overseas.jobs') }}" class="inline-flex items-center justify-center bg-gray-100 border border-gray-200 text-gray-700 py-2.5 px-4 rounded-xl hover:bg-gray-200 font-semibold text-sm transition duration-150 shadow-sm">
                    Reset View
                </a>
            @endif

            <button id="open-filter-btn" type="button" class="inline-flex items-center justify-center gap-2 bg-indigo-600 text-white py-2.5 px-5 rounded-xl hover:bg-indigo-700 font-semibold text-sm shadow-sm transition duration-150">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                </svg>
                Search &amp; Filter Jobs
                @if($hasActiveFilters)
                    <span class="ml-1 px-1.5 py-0.5 text-xs bg-indigo-800 rounded-full">Active</span>
                @endif
            </button>
        </div>
    </div>

    <!-- Backdrop Modal -->
    <div id="filter-modal" class="fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity">
        <div class="w-full max-w-xl rounded-xl bg-white p-6 text-gray-600 shadow-xl relative">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
                <h3 class="text-lg font-bold text-gray-800">Advanced Overseas Job Search</h3>
                <button id="close-filter-btn" type="button" class="text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Filter Form -->
            <form action="{{ route('overseas') }}" method="GET">
                @if(request()->has('show_all'))
                    <input type="hidden" name="show_all" value="1">
                @endif

                <div class="space-y-4 mb-6">
                    <div>
                        <label for="job_type" class="block text-sm font-medium text-gray-700 mb-1">Type of Job</label>
                        <select id="job_type" name="job_type" class="block w-full text-sm rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Types</option>
                            @foreach($jobTypes as $typeId => $typeLabel)
                                <option value="{{ $typeId }}" {{ (string) request('job_type') === (string) $typeId ? 'selected' : '' }}>
                                    {{ $typeLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="skill" class="block text-sm font-medium text-gray-700 mb-1">Filter by Skill</label>
                        <input
                            type="text"
                            id="skill"
                            name="skill"
                            value="{{ request('skill') }}"
                            placeholder="e.g., Welding, Nursing, Caregiver"
                            class="block w-full text-sm rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="job_category" class="block text-sm font-medium text-gray-700 mb-1">Job Category</label>
                        <select id="job_category" name="job_category" class="block w-full text-sm rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Categories</option>
                            @foreach($expertise ?? [] as $item)
                                <option value="{{ $item->id }}" {{ (string) request('job_category') === (string) $item->id ? 'selected' : '' }}>
                                    {{ $item->area_of_expertise }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="overseas_country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                        <input
                            type="text"
                            id="overseas_country"
                            name="overseas_country"
                            value="{{ request('overseas_country') }}"
                            placeholder="e.g., Japan, UAE, Canada"
                            class="block w-full text-sm rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100">
                    @if($hasActiveFilters)
                        <a href="{{ route('overseas.jobs', request()->only(['show_all'])) }}" class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-md transition">
                            Clear Filters
                        </a>
                    @endif
                    <button type="submit" class="bg-indigo-600 text-white py-2 px-5 rounded-md hover:bg-indigo-700 font-medium text-sm transition">
                        Filter Jobs
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MAIN 2-COLUMN GRID LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

        <!-- COLUMN 1: MATCHED OVERSEAS JOBS (BLUE SECTION) -->
        <div class="space-y-4">
            <div class="pb-2 border-b-2 border-blue-400">
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-blue-500 flex-shrink-0"></span>
                    Matched Overseas Jobs
                </h2>
                <p class="text-xs text-gray-500">Skills-matched SRA vacancies sorted by latest posting.</p>
            </div>

            @if($matchedOverseas->isEmpty())
                <div class="bg-gray-50 border border-gray-200 text-gray-500 p-4 rounded-xl text-sm">
                    No overseas skill matches found.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($matchedOverseas as $job)
                        <div class="bg-white border-l-4 border-blue-400 border-t border-r border-b rounded-r-xl p-4 shadow-sm hover:shadow transition">
                            <div class="flex items-start gap-3">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap mb-1 text-xs text-gray-500">
                                        <span class="inline-flex items-center rounded-full text-xs font-semibold bg-blue-50 text-blue-800 px-2 py-0.5">
                                            Overseas (SRA)
                                        </span>
                                        <span>•</span>
                                        <span class="font-semibold text-gray-700 truncate">
                                            {{ $job->overseas_country ?? 'Not Specified' }}
                                        </span>
                                    </div>
                                    <h3 class="text-base font-semibold text-gray-900 leading-snug mb-0.5 truncate">{{ $job->job_title }}</h3>
                                    <p class="text-xs font-semibold text-gray-700 mb-2 truncate">{{ $job->company_name ?? 'N/A' }}</p>

                                    <p class="text-xs text-gray-500 line-clamp-2">
                                        <span class="font-semibold text-gray-700">SUMMARY:</span>
                                        {{ !empty($job->job_summary) ? trim(strip_tags(html_entity_decode($job->job_summary))) : 'GENERAL' }}
                                    </p>
                                </div>
                                <div class="w-14 h-14 flex-shrink-0 rounded-lg overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center">
                                    @if(!empty($job->company_logo) && Storage::disk('public')->exists($job->company_logo))
                                        <img src="{{ Storage::url($job->company_logo) }}" alt="Logo" class="w-full h-full object-cover">
                                    @else
                                        <img src="{{ asset('images/company-logo/default-logo.jpg') }}" alt="Default Logo" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3 pt-2 border-t border-gray-100 flex justify-between items-center text-xs">
                                <span class="text-gray-400">{{ \Carbon\Carbon::parse($job->created_at)->diffForHumans() }}</span>
                                <a href="/recd/{{ $job->job_id }}" class="font-semibold text-blue-600 hover:text-blue-400">
                                    View &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- COLUMN 2: DISCOVERY & TRENDS (SRA ONLY) -->
        <div class="space-y-8">
            @if(isset($collaborativeJobs) && !$collaborativeJobs->where('rec_act', 'sra')->isEmpty())
                <div>
                    <div class="mb-4 pb-2 border-b-2 border-green-400">
                        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                            <span class="h-3 w-3 rounded-full bg-green-500 flex-shrink-0"></span>
                            People Also Viewed
                        </h2>
                        <p class="text-xs text-gray-500">Based on peer overseas activity.</p>
                    </div>
                    <div class="space-y-4">
                        @foreach($collaborativeJobs->where('rec_act', 'sra') as $job)
                            <div class="bg-white border-l-4 border-green-400 border-t border-r border-b rounded-r-xl p-4 shadow-sm hover:shadow transition">
                                <div class="flex justify-between items-start gap-2 mb-1">
                                    <h3 class="text-base font-semibold text-gray-900 leading-snug truncate">{{ $job->job_title }}</h3>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-50 text-green-800 flex-shrink-0">
                                        Peer Choice
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 line-clamp-2 mb-2">
                                    <span class="font-semibold text-gray-700">Summary:</span>
                                    {{ !empty($job->job_summary) ? trim(strip_tags(html_entity_decode($job->job_summary))) : 'GENERAL' }}
                                </p>
                                <div class="text-xs text-gray-500 space-y-0.5">
                                    <div><span class="font-medium text-gray-700">Type:</span> {{ $jobTypes[$job->job_type] ?? $job->job_type }}</div>
                                    <div class="truncate"><span class="font-medium text-gray-700">Country:</span> {{ $job->overseas_country ?? 'Not Specified' }}</div>
                                </div>
                                <div class="mt-3 pt-2 border-t border-gray-100 flex justify-between items-center text-xs">
                                    <span class="text-gray-400">{{ \Carbon\Carbon::parse($job->created_at)->diffForHumans() }}</span>
                                    <a href="/recd/{{ $job->job_id }}" class="font-semibold text-green-600 hover:text-green-800">
                                        View &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(isset($mostSavedJobs) && !$mostSavedJobs->where('rec_act', 'sra')->isEmpty())
                <div>
                    <div class="mb-4 pb-2 border-b-2 border-amber-400">
                        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                            <span class="h-3 w-3 rounded-full bg-amber-500 flex-shrink-0"></span>
                            Most Saved Overseas Jobs
                        </h2>
                        <p class="text-xs text-gray-500">Popular overseas vacancies bookmarked by applicants.</p>
                    </div>
                    <div class="space-y-4">
                        @foreach($mostSavedJobs->where('rec_act', 'sra') as $job)
                            <div class="bg-white border-l-4 border-amber-400 border-t border-r border-b rounded-r-xl p-4 shadow-sm hover:shadow transition">
                                <div class="flex justify-between items-start gap-2 mb-1">
                                    <h3 class="text-base font-semibold text-gray-900 leading-snug truncate">{{ $job->job_title }}</h3>
                                    @if(isset($job->saves_count))
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 flex-shrink-0">
                                            {{ $job->saves_count }} saves
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs font-medium text-gray-600 mb-1 truncate">{{ $job->company_name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500 line-clamp-2 mb-2">
                                    {{ !empty($job->job_summary) ? trim(strip_tags(html_entity_decode($job->job_summary))) : 'GENERAL' }}
                                </p>
                                <div class="text-xs text-gray-500 space-y-0.5">
                                    <div><span class="font-medium text-gray-700">Type:</span> {{ $jobTypes[$job->job_type] ?? $job->job_type }}</div>
                                    <div class="truncate"><span class="font-medium text-gray-700">Country:</span> {{ $job->overseas_country ?? 'Not Specified' }}</div>
                                </div>
                                <div class="mt-3 pt-2 border-t border-gray-100 flex justify-between items-center text-xs">
                                    <span class="text-gray-400">{{ \Carbon\Carbon::parse($job->created_at)->diffForHumans() }}</span>
                                    <a href="/recd/{{ $job->job_id }}" class="font-semibold text-amber-600 hover:text-amber-800">
                                        View &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(isset($newlyAddedJobs) && !$newlyAddedJobs->where('rec_act', 'sra')->isEmpty())
                <div>
                    <div class="mb-4 pb-2 border-b-2 border-purple-400">
                        <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                            <span class="h-3 w-3 rounded-full bg-purple-500 flex-shrink-0"></span>
                            Newly Added Overseas Jobs
                        </h2>
                        <p class="text-xs text-gray-500">Latest overseas postings updated recently.</p>
                    </div>
                    <div class="space-y-4">
                        @foreach($newlyAddedJobs->where('rec_act', 'sra') as $job)
                            <div class="bg-white border-l-4 border-purple-400 border-t border-r border-b rounded-r-xl p-4 shadow-sm hover:shadow transition">
                                <div class="flex justify-between items-start gap-2 mb-1">
                                    <h3 class="text-base font-semibold text-gray-900 leading-snug truncate">{{ $job->job_title }}</h3>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-800 flex-shrink-0">
                                        New
                                    </span>
                                </div>
                                <p class="text-xs font-medium text-gray-600 mb-1 truncate">{{ $job->company_name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500 line-clamp-2 mb-2">
                                    {{ !empty($job->job_summary) ? trim(strip_tags(html_entity_decode($job->job_summary))) : 'GENERAL' }}
                                </p>
                                <div class="text-xs text-gray-500 space-y-0.5">
                                    <div><span class="font-medium text-gray-700">Type:</span> {{ $jobTypes[$job->job_type] ?? $job->job_type }}</div>
                                    <div class="truncate"><span class="font-medium text-gray-700">Country:</span> {{ $job->overseas_country ?? 'Not Specified' }}</div>
                                </div>
                                <div class="mt-3 pt-2 border-t border-gray-100 flex justify-between items-center text-xs">
                                    <span class="text-purple-600 font-medium">{{ \Carbon\Carbon::parse($job->created_at)->diffForHumans() }}</span>
                                    <a href="/recd/{{ $job->job_id }}" class="font-semibold text-purple-600 hover:text-purple-800">
                                        View &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Script Block -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('filter-modal');
    const openBtn = document.getElementById('open-filter-btn');
    const closeBtn = document.getElementById('close-filter-btn');

    const openModal = () => modal.classList.remove('hidden');
    const closeModal = () => modal.classList.add('hidden');

    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
});
</script>
</x-app-layout>