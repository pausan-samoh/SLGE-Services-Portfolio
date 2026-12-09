@extends('layouts.components')
@section('title', 'Edit OT Activity (Admin)')

@section('content')
<div class="container mx-auto px-4 py-10 min-h-screen flex justify-center items-start">
    
    <!-- Form Card -->
    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#006664] to-[#008f8c] px-8 py-6 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm shadow-inner">
                    <i class="fas fa-edit text-2xl text-white"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold tracking-wide">Edit OT Activity</h2>
                    <p class="text-teal-100 text-sm font-medium mt-0.5">Update OT details and point allocations</p>
                </div>
            </div>
            
            <!-- ปุ่มย้อนกลับ -->
            <a href="javascript:history.back()" class="hidden sm:flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2 rounded-xl text-sm font-bold transition-colors">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <form action="{{ route('admin.otactivity.update', $activity->id) }}" method="POST" class="p-6 md:p-10">
            @csrf
            @method('PUT')
            
            <!-- 1. General Information -->
            <h3 class="text-lg font-extrabold text-gray-800 mb-4 border-b border-gray-100 pb-2">General Information</h3>
            <div class="space-y-5 mb-8">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Activity Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" placeholder="Enter activity name" value="{{ old('name', $activity->name) }}" required 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all text-gray-800 font-medium">
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                    <textarea name="description" placeholder="Enter activity description..." rows="4" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all text-gray-800 resize-y">{{ old('description', $activity->description) }}</textarea>
                </div>
            </div>

            <!-- 2. Point Allocations -->
            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 mb-8">
                <label class="flex items-center text-sm font-extrabold text-[#006664] mb-4 uppercase tracking-wider">
                    <i class="fas fa-star mr-2 text-yellow-500"></i> Point Allocation
                </label>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1.5">Gratitude</label>
                        <input type="number" step="0.01" name="gratitude_points" value="{{ old('gratitude_points', $activity->gratitude_points) }}" 
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-center font-semibold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1.5">Discipline</label>
                        <input type="number" step="0.01" name="discipline_points" value="{{ old('discipline_points', $activity->discipline_points) }}" 
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-center font-semibold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1.5">Volunteer</label>
                        <input type="number" step="0.01" name="volunteer_points" value="{{ old('volunteer_points', $activity->volunteer_points) }}" 
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-center font-semibold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1.5">Leadership</label>
                        <input type="number" step="0.01" name="leadership_points" value="{{ old('leadership_points', $activity->leadership_points) }}" 
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-center font-semibold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1.5">Patriotism</label>
                        <input type="number" step="0.01" name="patriotism_points" value="{{ old('patriotism_points', $activity->patriotism_points) }}" 
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-[#006664] text-center font-semibold text-gray-700">
                    </div>
                </div>
            </div>

            <!-- 3. Schedule -->
            <h3 class="text-lg font-extrabold text-gray-800 mb-4 border-b border-gray-100 pb-2">Schedule</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label for="start_time" class="block text-sm font-bold text-gray-700 mb-2">Start Time <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="fas fa-calendar-plus absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="datetime-local" name="start_time" value="{{ old('start_time', \Carbon\Carbon::parse($activity->start_time)->format('Y-m-d\TH:i')) }}" required 
                            class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664] font-medium text-gray-700 cursor-pointer">
                    </div>
                </div>
                
                <div>
                    <label for="end_time" class="block text-sm font-bold text-gray-700 mb-2">End Time <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="fas fa-calendar-check absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="datetime-local" name="end_time" value="{{ old('end_time', \Carbon\Carbon::parse($activity->end_time)->format('Y-m-d\TH:i')) }}" required 
                            class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664] font-medium text-gray-700 cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-6 border-t border-gray-100 mt-2">
                <button type="submit" class="w-full sm:w-auto bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-3.5 px-10 rounded-xl shadow-lg hover:shadow-teal-500/30 transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Update OT Activity
                </button>
            </div>

        </form>
    </div>
</div>
@endsection