@extends('layouts.components')
@section('title', 'Evaluations (Admin)')

@section('content')
<div class="container mx-auto px-4 py-8 min-h-screen max-w-7xl">
    
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/50">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 bg-teal-50 text-[#006664] rounded-2xl flex items-center justify-center shadow-inner">
                    <i class="fas fa-star text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800">Evaluations Management</h1>
                    <p class="text-sm text-gray-500 font-medium mt-1">Review student feedback and activity evaluations</p>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row justify-between items-center gap-4">
                
                <div class="flex flex-col sm:flex-row items-center gap-2 w-full lg:w-auto">
                    <form action="{{ route('admin.evaluate.search') }}" method="GET" class="w-full sm:w-80 flex shadow-sm rounded-xl">
                        <div class="relative w-full">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="search" placeholder="Search ID or Name..." value="{{ request('search') }}"
                                class="w-full pl-11 pr-4 py-2.5 border border-gray-200 rounded-l-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all bg-white text-sm font-medium">
                        </div>
                        <button type="submit" class="bg-[#006664] hover:bg-[#004d4d] text-white px-5 py-2.5 rounded-r-xl transition-colors font-bold text-sm">
                            Search
                        </button>
                    </form>

                    <form action="{{ route('admin.evaluate.reset') }}" method="GET" class="w-full sm:w-auto">
                        <button type="submit" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2.5 rounded-xl transition-colors font-semibold text-sm shadow-sm">
                            <i class="fas fa-sync-alt"></i> Reset
                        </button>
                    </form>
                </div>

                <div class="w-full lg:w-auto">
                    <form action="{{ route('admin.evaluate.export') }}" method="GET">
                        <button type="submit" class="flex items-center justify-center gap-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent px-5 py-2.5 rounded-xl transition-all font-semibold text-sm w-full sm:w-auto shadow-sm">
                            <i class="fas fa-file-export"></i> Export All
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">No.</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Activity Name</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Student Info</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Date Submitted</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($evaluates as $index => $evaluate)
                    <tr class="hover:bg-teal-50/40 transition-colors duration-150">
                        <td class="px-6 py-4 text-sm font-medium text-gray-500 text-center">{{ $index + 1 }}</td>
                        
                        <td class="px-6 py-4 text-sm font-bold text-[#006664]">
                            {{ \Illuminate\Support\Str::limit($evaluate->activity->name, 40) }}
                        </td>
                        
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-gray-800">{{ $evaluate->student->studentcode }}</p>
                            <p class="text-xs font-medium text-gray-500 mt-0.5">{{ $evaluate->student->prefix_en }} {{ $evaluate->student->firstname_en }} {{ $evaluate->student->lastname_en }}</p>
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600">
                            <div class="inline-flex items-center gap-1.5">
                                <i class="fas fa-phone-alt text-gray-400 text-xs"></i> {{ $evaluate->student->mobile ?? '-' }}
                            </div>
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-500">
                            <div class="inline-flex items-center gap-1.5 bg-gray-50 px-2.5 py-1 rounded-md border border-gray-100">
                                <i class="far fa-calendar-alt text-gray-400"></i>
                                {{ \Carbon\Carbon::parse($evaluate->created_at)->format('d M Y, H:i') }}
                            </div>
                        </td>

                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.evaluate.show', $evaluate->id) }}" title="View Details" 
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white transition-colors">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                
                                <form action="{{ route('admin.evaluate.delete', $evaluate->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this evaluation?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-colors">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 bg-gray-50/50">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-3 shadow-sm border border-gray-100">
                                    <i class="fas fa-comment-slash text-2xl text-gray-300"></i>
                                </div>
                                <p class="text-base font-semibold text-gray-600 mb-1">No evaluations found</p>
                                <p class="text-sm">There are currently no records matching your criteria.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection