@extends('layouts.components')
@section('title', 'Certificate (Admin)')

@section('content')
<div class="container mx-auto px-4 py-10 min-h-screen">
    
    <!-- Main Card -->
    <div class="max-w-7xl mx-auto bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        
        <!-- Header & Toolbar -->
        <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/50">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-teal-50 text-[#006664] rounded-full flex items-center justify-center shadow-inner">
                    <i class="fas fa-certificate text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-800">Certificate Management</h1>
                    <p class="text-sm text-gray-500 font-medium">Search, download, or manage student certificates</p>
                </div>
            </div>

            <!-- Action Tools (Search & Buttons) -->
            <div class="flex flex-col lg:flex-row justify-between gap-4">
                
                <!-- Search Bar -->
                <form action="{{ route('admin.certificate.search') }}" method="GET" class="w-full lg:w-1/3 flex shadow-sm rounded-xl">
                    <div class="relative w-full">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" placeholder="Search by User ID..." value="{{ request('search') }}"
                            class="w-full pl-11 pr-4 py-2.5 border border-gray-200 rounded-l-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all bg-white text-sm font-medium">
                    </div>
                    <button type="submit" class="bg-[#006664] hover:bg-[#004d4d] text-white px-5 py-2.5 rounded-r-xl transition-colors font-bold text-sm">
                        Search
                    </button>
                </form>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-2 w-full lg:w-auto">
                    <form action="{{ route('admin.certificate.download') }}" method="GET">
                        <button type="submit" class="flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white px-5 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all font-bold text-sm w-full sm:w-auto">
                            <i class="fas fa-download"></i> Download All
                        </button>
                    </form>

                    <form action="{{ route('admin.certificate.reset') }}" method="POST" onsubmit="return confirm('⚠️ WARNING: Are you sure you want to reset all certificates? This action CANNOT be undone.');">
                        @csrf
                        @method('POST')
                        <button type="submit" class="flex items-center justify-center gap-2 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white border border-red-200 hover:border-red-500 px-5 py-2.5 rounded-xl transition-all font-bold text-sm w-full sm:w-auto group">
                            <i class="fas fa-sync-alt group-hover:animate-spin-once"></i> Reset All
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-extrabold text-gray-500 uppercase tracking-wider text-center">No.</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-gray-500 uppercase tracking-wider">User ID</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-gray-500 uppercase tracking-wider">User Name</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-gray-500 uppercase tracking-wider">Activity Name</th>
                        <th class="px-6 py-4 text-xs font-extrabold text-gray-500 uppercase tracking-wider text-center">Selected Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    <!-- ใช้ ->take(20) เพื่อจำกัดการแสดงผลแค่ 20 รายการบนหน้าจอ -->
                    @forelse ($certificate->take(20) as $index => $activity)
                    <tr class="hover:bg-teal-50/40 transition-colors duration-150">
                        <td class="px-6 py-4 text-sm font-medium text-gray-500 text-center">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#006664]">{{ $activity->student_id }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $activity->student->firstname_en ?? '-' }} {{ $activity->student->lastname_en ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $activity->activity->name ?? 'Unknown Activity' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 text-center">
                            <div class="inline-flex items-center gap-1.5 bg-gray-50 px-2.5 py-1 rounded-md border border-gray-100">
                                <i class="far fa-calendar-alt text-gray-400"></i>
                                {{ $activity->created_at->format('d M Y, H:i') }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 bg-gray-50/50">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-3 shadow-sm border border-gray-100">
                                    <i class="fas fa-folder-open text-2xl text-gray-300"></i>
                                </div>
                                <p class="text-base font-semibold text-gray-600">No certificates found</p>
                                <p class="text-sm mt-1">Try adjusting your search criteria.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            @if($certificate->count() > 20)
            <div class="p-4 text-center bg-gray-50 text-sm text-gray-500 border-t border-gray-100">
                Showing the first 20 results. Use the search function to find specific records.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection