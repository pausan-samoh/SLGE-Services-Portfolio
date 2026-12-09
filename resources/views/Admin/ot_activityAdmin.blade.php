@extends('layouts.components')
@section('title', 'OT Activity (Admin)')

@section('content')
<div class="container mx-auto px-4 py-8 min-h-screen max-w-7xl">
    
    <!-- Create OT Activity Form -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-[#006664] to-[#008f8c] px-6 md:px-8 py-5 text-white flex items-center gap-3">
            <i class="fas fa-plus-circle text-xl"></i>
            <h2 class="text-xl font-bold tracking-wide">Create New OT Activity</h2>
        </div>
        
        <form action="{{ route('admin.otactivity.add') }}" method="POST" class="p-6 md:p-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Activity Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" placeholder="Enter activity name" required 
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                    <input type="text" name="description" placeholder="Short description" 
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all">
                </div>
            </div>

            <!-- Point Allocation -->
            <div class="bg-gray-50 p-5 rounded-2xl border border-gray-100 mb-6">
                <label class="block text-sm font-bold text-[#006664] mb-3"><i class="fas fa-star mr-1"></i> Point Allocation</label>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <div>
                        <input type="number" step="0.01" name="gratitude_points" placeholder="Gratitude" class="w-full px-3 py-2 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-sm">
                    </div>
                    <div>
                        <input type="number" step="0.01" name="discipline_points" placeholder="Discipline" class="w-full px-3 py-2 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-sm">
                    </div>
                    <div>
                        <input type="number" step="0.01" name="volunteer_points" placeholder="Volunteer" class="w-full px-3 py-2 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-sm">
                    </div>
                    <div>
                        <input type="number" step="0.01" name="leadership_points" placeholder="Leadership" class="w-full px-3 py-2 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-sm">
                    </div>
                    <div>
                        <input type="number" step="0.01" name="patriotism_points" placeholder="Patriotism" class="w-full px-3 py-2 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-sm">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="start_time" class="block text-sm font-bold text-gray-700 mb-2">Start Time <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="start_time" required class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664]">
                </div>
                <div>
                    <label for="end_time" class="block text-sm font-bold text-gray-700 mb-2">End Time <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="end_time" required class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664]">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-3 px-8 rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Activity
                </button>
            </div>
        </form>
    </div>

    <!-- OT Activities List -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex flex-col lg:flex-row justify-between items-center gap-4">
            <div class="w-full lg:w-1/3 relative">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input id="activity-search" type="text" placeholder="Search OT activity name..." 
                    class="w-full pl-11 pr-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664] transition-all">
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-end">
                <form action="{{ route('admin.otactivity.reset') }}" method="POST" onsubmit="return confirm('⚠️ WARNING: Are you sure you want to reset the OT Activities table? This action CANNOT be undone.');">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white border border-red-200 px-4 py-2.5 rounded-xl font-semibold transition-colors text-sm">
                        <i class="fas fa-sync-alt"></i> Reset Table
                    </button>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[1200px]">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center w-12">ID</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase">OT Activity Name</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center">Points (G/D/V/L/P)</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase">Schedule</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center">All Time</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center">Status</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-500 uppercase text-center">Manage</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($activities as $index => $activity)
                    <tr class="hover:bg-teal-50/40 transition-colors">
                        <td class="px-4 py-4 text-sm font-medium text-gray-500 text-center">{{ $index + 1 }}</td>
                        
                        <td class="px-4 py-4">
                            <p class="text-sm font-bold text-[#006664]">{{ \Illuminate\Support\Str::limit($activity->name, 40) }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ \Illuminate\Support\Str::limit($activity->description, 50) }}</p>
                        </td>
                        
                        <td class="px-4 py-4 text-xs text-gray-600 text-center font-medium">
                            <div class="bg-gray-50 inline-flex px-2 py-1 rounded border border-gray-100 tracking-wider">
                                {{ floatval($activity->gratitude_points) }} / 
                                {{ floatval($activity->discipline_points) }} / 
                                {{ floatval($activity->volunteer_points) }} / 
                                {{ floatval($activity->leadership_points) }} / 
                                {{ floatval($activity->patriotism_points) }}
                            </div>
                        </td>

                        <td class="px-4 py-4 text-xs text-gray-600 whitespace-nowrap">
                            <p><span class="font-semibold text-green-600">Start:</span> {{ \Carbon\Carbon::parse($activity->start_time)->format('d M Y, H:i') }}</p>
                            <p class="mt-1"><span class="font-semibold text-red-500">End:</span> {{ \Carbon\Carbon::parse($activity->end_time)->format('d M Y, H:i') }}</p>
                        </td>

                        <td class="px-4 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-100">
                                <i class="far fa-clock mr-1.5"></i>
                                {{ \Carbon\Carbon::parse($activity->end_time)->diffForHumans(\Carbon\Carbon::parse($activity->start_time), true) }}
                            </span>
                        </td>

                        <td class="px-4 py-4 text-center">
                            <form action="{{ route('admin.otactivity.toggle', $activity->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                @if($activity->is_active)
                                    <button type="submit" title="Click to disable" class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 hover:bg-green-200 rounded-full text-xs font-bold transition-colors">
                                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> Active
                                    </button>
                                @else
                                    <button type="submit" title="Click to enable" class="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-full text-xs font-bold transition-colors">
                                        <span class="w-2 h-2 rounded-full bg-gray-400"></span> Inactive
                                    </button>
                                @endif
                            </form>
                        </td>

                        <td class="px-4 py-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('admin.otactivity.edit', $activity->id) }}" method="GET" class="inline">
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white flex items-center justify-center transition-colors" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.otactivity.delete', $activity->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this activity?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-colors" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-folder-open text-2xl text-gray-300"></i>
                                </div>
                                <p class="text-base font-semibold text-gray-600">No OT activities found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('activity-search');
        input.addEventListener('input', function() {
            const filter = input.value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                const activityCell = row.querySelectorAll('td')[1]; 
                if (activityCell) {
                    const activityName = activityCell.textContent || activityCell.innerText;
                    row.style.display = activityName.toLowerCase().includes(filter) ? '' : 'none';
                }
            });
        });
    });
</script>
@endsection