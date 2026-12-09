@extends('layouts.components')
@section('title', 'Booking Management (Admin)')

@section('content')
<div class="container mx-auto px-4 py-8 min-h-screen max-w-7xl">
    
    <!-- 1. Add New Room Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-[#006664] to-[#008f8c] px-6 md:px-8 py-5 text-white flex items-center gap-3">
            <i class="fas fa-plus-circle text-xl"></i>
            <h2 class="text-xl font-bold tracking-wide">Add New Lecture Room</h2>
        </div>
        
        <form method="GET" action="{{ route('admin.room.create') }}" class="p-6 md:p-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Teacher Name -->
                <div>
                    <label for="teacher" class="block text-sm font-bold text-gray-700 mb-2">Teacher Name <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="fas fa-user-tie absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="teacher" placeholder="e.g. Aj. Perawat Awae" required
                            class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all">
                    </div>
                </div>

                <!-- Position -->
                <div>
                    <label for="position" class="block text-sm font-bold text-gray-700 mb-2">Position <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="fas fa-briefcase absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="position" placeholder="e.g. Lecturer (Computer Science)" required
                            class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all">
                    </div>
                </div>

                <!-- Date -->
                <div>
                    <label for="date" class="block text-sm font-bold text-gray-700 mb-2">Date <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="fas fa-calendar-alt absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <!-- แนะนำให้พิจารณาเปลี่ยนเป็น type="date" ในอนาคตถ้า Database รองรับ -->
                        <input type="text" name="date" placeholder="DD/MM/YYYY" required
                            class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all">
                    </div>
                </div>

                <!-- Room Number -->
                <div>
                    <label for="room_number" class="block text-sm font-bold text-gray-700 mb-2">Room Number <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="fas fa-door-open absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="room_number" placeholder="e.g. Room 101" required
                            class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="w-full md:w-auto bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-3 px-8 rounded-xl shadow-md hover:shadow-teal-500/30 transform hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Add Room
                </button>
            </div>
        </form>
    </div>

    <!-- 2. Booking Management Table Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-teal-50 text-[#006664] rounded-full flex items-center justify-center shadow-inner">
                    <i class="fas fa-list-ul text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-800">Rooms List</h2>
                    <p class="text-sm text-gray-500 font-medium">Manage existing lecture rooms and images</p>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="w-full md:w-72 relative">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input id="teacher-search" type="text" placeholder="Search teacher name..." 
                    class="w-full pl-11 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#006664] transition-all text-sm font-medium">
            </div>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center w-16">ID</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Teacher Info</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Schedule & Room</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center">Profile Image</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($rooms as $index => $room)
                    <tr class="hover:bg-teal-50/40 transition-colors duration-150">
                        <td class="px-6 py-4 text-sm font-medium text-gray-500 text-center">{{ $index + 1 }}</td>
                        
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-[#006664]">{{ $room->teacher_name }}</p>
                            <p class="text-xs font-semibold text-gray-500 mt-1"><i class="fas fa-briefcase text-gray-400 mr-1"></i> {{ $room->position }}</p>
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600">
                            <p class="font-medium"><i class="far fa-calendar-alt text-gray-400 w-4"></i> {{ $room->date }}</p>
                            <p class="font-medium mt-1"><i class="fas fa-door-open text-gray-400 w-4"></i> {{ $room->room_number }}</p>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center justify-center gap-2">
                                @if($room->path_image)
                                    <img src="{{ route('booking.room.image', $room) }}" alt="Room Image" class="w-16 h-16 object-cover rounded-2xl shadow-sm border border-gray-100">
                                    <form method="POST" action="{{ route('admin.room.uploadImage', ['roomId' => $room->id]) }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                                        <input type="file" name="image" id="upload-image-{{ $room->id }}" accept="image/png,image/jpeg" class="hidden" onchange="this.form.submit()">
                                        <label for="upload-image-{{ $room->id }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 cursor-pointer transition-colors">
                                            <i class="fas fa-camera"></i> Change
                                        </label>
                                    </form>
                                @else
                                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300 border border-gray-200 border-dashed">
                                        <i class="fas fa-user-tie text-2xl"></i>
                                    </div>
                                    <form method="POST" action="{{ route('admin.room.uploadImage', ['roomId' => $room->id]) }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                                        <input type="file" name="image" id="upload-image-{{ $room->id }}" accept="image/png,image/jpeg" class="hidden" onchange="this.form.submit()">
                                        <label for="upload-image-{{ $room->id }}" class="text-xs font-bold text-[#006664] hover:text-[#004d4d] cursor-pointer transition-colors">
                                            <i class="fas fa-upload"></i> Upload
                                        </label>
                                    </form>
                                @endif
                            </div>
                        </td>

                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.room.edit', ['room_id' => $room->id]) }}" title="Edit Room"
                                    class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-500 hover:text-white flex items-center justify-center transition-colors">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <a href="{{ route('admin.room.delete', ['room_id' => $room->id]) }}" title="Delete Room"
                                    class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-colors" 
                                    onclick="return confirm('Are you sure you want to delete this room?');">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-door-closed text-2xl text-gray-300"></i>
                                </div>
                                <p class="text-base font-semibold text-gray-600">No rooms available</p>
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
    // Modern Search Filter
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('teacher-search');
        input.addEventListener('input', function() {
            const filter = input.value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                // Target the Teacher Info column (index 1)
                const teacherCell = row.querySelectorAll('td')[1]; 
                if (teacherCell) {
                    const teacherName = teacherCell.textContent || teacherCell.innerText;
                    row.style.display = teacherName.toLowerCase().includes(filter) ? '' : 'none';
                }
            });
        });
    });
</script>
@endsection
