<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold leading-tight text-gray-800">
            {{ __('List of Posted Announcements') }}
        </h2>
    </x-slot>

@csrf
<!-- Added w-full and max-w-5xl to the table wrapper -->
<div class="bg-gray-100 min-h-screen p-6">
    <div class="flex justify-between items-center max-w-7xl mx-auto mb-4">
        <div class="flex items-center space-x-3">
            <h1 class="text-xl font-bold text-gray-900 tracking-tight">Announcements</h1>
            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                Total: {{ $totalAnnouncements }}
            </span>
        </div>
        <a href="{{ route('add_ann') }}" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-500 transition-colors">
            <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add Announcement
        </a>
    </div>

    <div class="max-w-7xl mx-auto bg-white shadow-sm rounded-xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-orange-50/40 border-b border-gray-100 text-[11px] font-bold tracking-wider text-amber-900 uppercase">
                        <th class="py-4 px-6 w-16">No.</th>
                        <th class="py-4 px-6">Title</th>
                        <th class="py-4 px-6">Description</th>
                        <th class="py-4 px-6 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($announcements as $index => $announcement)
                        <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                            <td class="py-4 px-6 text-gray-400 font-medium">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-900">
                                {{ $announcement->title }}
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-900 font-mono">
                                {{ $announcement->details }}
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="{{ route('announcementDetails', $announcement->id) }}" class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-medium text-xs px-4 py-2 rounded-lg transition-colors shadow-sm">
                                    Details...
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-6 text-center text-gray-400 bg-gray-50/50">
                                No active announcements found inside the database structure.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</x-app-layout>
