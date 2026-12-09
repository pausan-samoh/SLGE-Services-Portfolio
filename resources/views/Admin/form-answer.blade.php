@extends('layouts.components')
@section('title', 'Form Answer (Admin)')

@section('content')
<div class="container mx-auto px-4 py-10 min-h-screen flex items-start justify-center">
    
    <!-- Detail Card -->
    <div class="w-full max-w-3xl bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden mt-4">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#006664] to-[#008f8c] px-6 md:px-10 py-6 text-white flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm shadow-inner">
                    <i class="fas fa-file-signature text-2xl text-white"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold tracking-wide">Submission Details</h2>
                    <p class="text-teal-100 text-sm font-medium mt-0.5">Review student's submitted answer</p>
                </div>
            </div>
            
            <!-- ปุ่มย้อนกลับ (แสดงเฉพาะจอคอม) -->
            <a href="javascript:history.back()" class="hidden sm:flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <!-- Content Body -->
        <div class="p-6 md:p-10">
            
            <!-- Grid สำหรับข้อมูลผู้ส่ง (จัดให้อยู่ในกล่องดูเป็นระเบียบ) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                
                <!-- Username -->
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-0.5">Username</p>
                        <p class="text-base font-bold text-gray-800">{{ $form->username }}</p>
                    </div>
                </div>
                
                <!-- Student Code -->
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 flex items-center gap-4">
                    <div class="w-10 h-10 bg-teal-100 text-[#006664] rounded-full flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-0.5">Student Code</p>
                        <p class="text-base font-bold text-[#006664]">{{ $form->student_code }}</p>
                    </div>
                </div>

                <!-- Activity ID -->
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 flex items-center gap-4">
                    <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-0.5">Activity ID</p>
                        <p class="text-base font-bold text-gray-800">{{ $form->activity_id }}</p>
                    </div>
                </div>

                <!-- Mobile -->
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 flex items-center gap-4">
                    <div class="w-10 h-10 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-0.5">Mobile Contact</p>
                        <p class="text-base font-bold text-gray-800">{{ $form->mobile }}</p>
                    </div>
                </div>

            </div>

            <!-- กล่องแสดงคำตอบ (Long Answer Field) -->
            <div class="mt-4">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fas fa-comment-dots text-[#006664] text-lg"></i>
                    <h3 class="text-sm font-extrabold text-[#006664] uppercase tracking-wider">Student's Answer</h3>
                </div>
                
                <div class="bg-teal-50/50 border border-teal-100 p-6 md:p-8 rounded-3xl relative">
                    <!-- Icon Quote ตกแต่ง -->
                    <i class="fas fa-quote-left text-4xl text-teal-600/10 absolute top-4 left-4"></i>
                    
                    <!-- ใช้ whitespace-pre-wrap เพื่อให้แสดงผลการขึ้นบรรทัดใหม่ตามที่นศ.พิมพ์มา -->
                    <p class="text-gray-700 leading-relaxed whitespace-pre-wrap relative z-10 text-lg">{{ $form->answer }}</p>
                </div>
            </div>

        </div>

        <!-- Footer (ปุ่มย้อนกลับสำหรับจอมือถือ) -->
        <div class="px-6 py-5 border-t border-gray-100 bg-gray-50 sm:hidden">
            <a href="javascript:history.back()" class="flex justify-center items-center gap-2 bg-white border border-gray-200 hover:bg-gray-100 text-gray-700 px-4 py-3 rounded-xl text-sm font-bold transition-colors w-full shadow-sm">
                <i class="fas fa-arrow-left"></i> Go Back
            </a>
        </div>

    </div>
</div>
@endsection