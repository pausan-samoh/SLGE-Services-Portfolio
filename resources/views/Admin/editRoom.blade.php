@extends('layouts.components')
@section('title', 'Update Room (Admin)')

@section('content')
<div class="container mx-auto px-4 py-12 min-h-screen max-w-4xl">
    
    <!-- Breadcrumb หรือปุ่มย้อนกลับ -->
    <div class="mb-6">
        <a href="{{ url()->previous() }}" class="text-[#006664] font-bold flex items-center gap-2 hover:underline">
            <i class="fas fa-arrow-left"></i> Back to Management
        </a>
    </div>

    <!-- Update Room Card -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Header with Gradient -->
        <div class="bg-gradient-to-r from-[#006664] to-[#008f8c] px-8 py-6 text-white flex items-center gap-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                <i class="fas fa-edit text-2xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold tracking-wide">Update Room Information</h2>
                <p class="text-teal-50 text-sm opacity-80">Modify the lecture details for the selected room</p>
            </div>
        </div>
        
        <form method="POST" action="{{ route('admin.room.update', $room->id) }}" class="p-8 md:p-10 space-y-6">
            @csrf
            @method('PUT') <!-- อย่าลืมใส่ @method('PUT') หาก Route เป็นแบบ Update -->

            <!-- Teacher Info Section -->
            <div class="space-y-4">
                <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                    <i class="fas fa-user-tie mr-2 text-[#006664]"></i> Teacher's Information
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Prefix Select -->
                    <div class="relative">
                        <select name="prefix" required
                            class="w-full pl-4 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all appearance-none font-medium">
                            <option value="" disabled>Select Prefix</option>
                            @foreach(['Assoc. Prof. Dr.', 'Asst. Prof.', 'Aj.', 'Mr.', 'Ms.'] as $p)
                                <option value="{{ $p }}" {{ $room->prefix == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                    </div>

                    <!-- First Name -->
                    <div class="relative">
                        <input type="text" name="name" value="{{ $room->teacher_name }}" placeholder="First Name" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all font-medium">
                    </div>

                    <!-- Last Name -->
                    <div class="relative">
                        <input type="text" name="lastname" value="{{ $room->lastname }}" placeholder="Last Name" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all font-medium">
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Room & Position Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Position -->
                <div class="space-y-2">
                    <label for="position" class="text-sm font-bold text-gray-700 flex items-center gap-2">
                        <i class="fas fa-briefcase text-[#006664]"></i> Position
                    </label>
                    <input type="text" name="position" value="{{ $room->position }}" placeholder="e.g. Lecturer (Computer Science)"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all font-medium">
                </div>

                <!-- Room Number -->
                <div class="space-y-2">
                    <label for="room_number" class="text-sm font-bold text-gray-700 flex items-center gap-2">
                        <i class="fas fa-door-open text-[#006664]"></i> Room Number
                    </label>
                    <input type="text" name="room_number" value="{{ $room->room_number }}" placeholder="e.g. Room 101" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all font-medium">
                </div>
            </div>

            <!-- Date Section -->
            <div class="space-y-2">
                <label for="date" class="text-sm font-bold text-gray-700 flex items-center gap-2">
                    <i class="fas fa-calendar-alt text-[#006664]"></i> Date
                </label>
                <div class="relative">
                    <input type="text" name="date" value="{{ $room->date }}" placeholder="DD/MM/YYYY" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all font-medium">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs italic">Format: DD/MM/YYYY</div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6">
                <button type="submit"
                    class="w-full bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-teal-700/20 transform hover:-translate-y-0.5 transition-all flex items-center justify-center gap-3 text-lg">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection