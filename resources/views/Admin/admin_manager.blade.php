@extends('layouts.components')
@section('title', 'Register (Admin)')

@section('content')
<div class="container mx-auto px-4 py-10 min-h-screen flex flex-col items-center">
    
    <!-- 1. ส่วนฟอร์มเพิ่มแอดมิน (Registration Card) -->
    <div class="bg-white p-8 w-full max-w-md rounded-3xl shadow-xl mb-10 border border-gray-100 relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-teal-50 rounded-full blur-3xl opacity-60"></div>
        
        <div class="relative z-10">
            <div class="flex items-center justify-center w-16 h-16 bg-teal-50 text-[#006664] rounded-full mx-auto mb-4 shadow-inner">
                <i class="fas fa-user-shield text-3xl"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-gray-800 mb-6 text-center">Add New Admin</h2>
            
            <form action="{{ route('admin.register.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="studentcode" class="block text-sm font-bold text-gray-700 mb-1">Student ID</label>
                    <div class="relative">
                        <i class="fas fa-id-card absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="studentcode" id="studentcode" placeholder="Enter Student ID" required 
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all">
                    </div>
                </div>
                
                <div>
                    <label for="key-pass" class="block text-sm font-bold text-gray-700 mb-1">Key Password</label>
                    <div class="relative">
                        <i class="fas fa-key absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="key-pass" id="key-pass" placeholder="Enter Key Password" required 
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all">
                    </div>
                </div>

                <button type="submit" class="w-full mt-2 bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg hover:shadow-teal-500/30 transform hover:-translate-y-0.5 transition-all duration-200 flex justify-center items-center gap-2">
                    Register Admin <i class="fas fa-user-plus"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- 2. ส่วนตารางแสดงรายชื่อ (Admin List Card) -->
    <div class="bg-white w-full max-w-5xl rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        
        <!-- ส่วนหัวตารางและระบบค้นหา -->
        <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-white rounded-lg shadow-sm text-[#006664]">
                    <i class="fas fa-users-cog text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-gray-800">Registered Admins</h3>
                    <p class="text-sm text-gray-500 font-medium">Manage your system administrators</p>
                </div>
            </div>

            <form action="{{ route('admin.register.search') }}" method="GET" class="w-full md:w-auto flex shadow-sm rounded-xl">
                <div class="relative w-full md:w-64">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" placeholder="Search by Student ID..." value="{{ request('search') }}" 
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-l-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all bg-white">
                </div>
                <button type="submit" class="bg-[#006664] hover:bg-[#004d4d] text-white px-5 py-2.5 rounded-r-xl transition-colors font-semibold">
                    Search
                </button>
            </form>
        </div>

        <div class="p-6">
            <div class="mb-6 flex justify-end">
                <a href="{{ route('admin.generateHash') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#006664] text-white font-semibold hover:bg-[#004d4d] transition-colors">
                    Generate Hash
                    <i class="fas fa-key"></i>
                </a>
            </div>
        </div>

        <!-- ตารางข้อมูล -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-200">No.</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-200">Student ID</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-200">Name</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center border-b border-gray-200">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($admin as $index => $admin)
                    <tr class="hover:bg-teal-50/50 transition-colors duration-150">
                        <td class="px-6 py-4 text-sm font-medium text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#006664]">{{ $admin->studentcode }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $admin->prefix_en }} {{ $admin->firstname_en }} {{ $admin->lastname_en }}</td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.remove', $admin->studentcode) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this admin? This action cannot be undone.');" class="inline-block">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white rounded-lg transition-colors duration-200 font-semibold text-sm group">
                                    <i class="fas fa-trash-alt mr-1.5 group-hover:animate-bounce"></i> Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-folder-open text-2xl text-gray-300"></i>
                                </div>
                                <p class="text-base font-semibold text-gray-600 mb-1">No admins found</p>
                                <p class="text-sm">There are currently no registered administrators matching your criteria.</p>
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