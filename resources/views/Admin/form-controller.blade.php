@extends('layouts.components')
@section('title', 'Form Management (Admin)')

@section('content')
<div class="container mx-auto px-4 py-8 min-h-screen">
    
    <!-- Main Card -->
    <div class="max-w-7xl mx-auto bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        
        <!-- Header & Toolbar -->
        <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/50">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 bg-teal-50 text-[#006664] rounded-2xl flex items-center justify-center shadow-inner">
                    <i class="fas fa-file-signature text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800">Form Management</h1>
                    <p class="text-sm text-gray-500 font-medium mt-1">Review, answer, and manage student submissions</p>
                </div>
            </div>

            <!-- Action Tools Grid -->
            <div class="flex flex-col lg:flex-row justify-between items-center gap-4">
                
                <!-- Search Bar -->
                <form action="{{ route('admin.form.search') }}" method="GET" class="w-full lg:w-1/3 flex shadow-sm rounded-xl">
                    <div class="relative w-full">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" placeholder="Search by User ID..." value="{{ request('search') }}"
                            class="w-full pl-11 pr-4 py-2.5 border border-gray-200 rounded-l-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all bg-white text-sm font-medium">
                    </div>
                    <button type="submit" class="bg-[#006664] hover:bg-[#004d4d] text-white px-5 py-2.5 rounded-r-xl transition-colors font-bold text-sm">
                        Search
                    </button>
                </form>

                <!-- Action Buttons (Export & Reset) -->
                <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                    <form action="{{ route('admin.form.export') }}" method="GET">
                        <button type="submit" class="flex items-center justify-center gap-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-transparent px-4 py-2.5 rounded-xl transition-all font-semibold text-sm w-full sm:w-auto shadow-sm">
                            <i class="fas fa-file-export"></i> Export Forms
                        </button>
                    </form>

                    <form action="{{ route('admin.form.reset') }}" method="POST" onsubmit="return confirm('⚠️ DANGER: Are you sure you want to reset ALL forms? This action cannot be undone.');">
                        @csrf
                        <button type="submit" class="flex items-center justify-center gap-2 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white border border-red-200 hover:border-transparent px-4 py-2.5 rounded-xl transition-all font-semibold text-sm w-full sm:w-auto shadow-sm">
                            <i class="fas fa-sync-alt"></i> Reset Forms
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">No.</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">User ID</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">User Name</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Uploaded At</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Answer</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Delete</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($forms as $index => $file)
                    <tr class="hover:bg-teal-50/40 transition-colors duration-150">
                        <td class="px-6 py-4 text-sm font-medium text-gray-500 text-center">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#006664]">{{ $file->student_code }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                            {{ $file->student->prefix_en }} {{ $file->student->firstname_en }} {{ $file->student->lastname_en }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <div class="inline-flex items-center gap-1.5">
                                <i class="fas fa-phone-alt text-gray-400 text-xs"></i> {{ $file->mobile }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <div class="inline-flex items-center gap-1.5 bg-gray-50 px-2.5 py-1 rounded-md border border-gray-100">
                                <i class="far fa-clock text-gray-400"></i>
                                {{ \Carbon\Carbon::parse($file->created_at)->format('d M Y, H:i') }}
                            </div>
                        </td>
                        
                        <!-- Answer Button -->
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.form.answer', $file->id) }}" method="GET" class="inline-block">
                                <button type="submit" class="inline-flex items-center gap-1.5 bg-[#006664] hover:bg-[#004d4d] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-colors shadow-sm">
                                    <i class="fas fa-reply"></i> Answer
                                </button>
                            </form>
                        </td>

                        <!-- Delete Button -->
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.form.delete', $file->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this form?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Delete" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-colors">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <!-- แก้ colspan ให้ตรงกับจำนวนคอลัมน์ (7) -->
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500 bg-gray-50/50">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-3 shadow-sm border border-gray-100">
                                    <i class="fas fa-folder-open text-2xl text-gray-300"></i>
                                </div>
                                <p class="text-base font-semibold text-gray-600 mb-1">No forms found</p>
                                <p class="text-sm">There are currently no form submissions available.</p>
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