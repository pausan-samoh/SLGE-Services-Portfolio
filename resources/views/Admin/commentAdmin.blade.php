@extends('layouts.components')
@section('title', 'Evaluation Details (Admin)')

@section('content')
<div class="container mx-auto px-4 py-8 min-h-screen max-w-5xl">
    
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
        
        <!-- Header & Action -->
        <div class="bg-gradient-to-r from-[#006664] to-[#008f8c] px-8 py-6 text-white flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm shadow-inner">
                    <i class="fas fa-comment-dots text-2xl text-white"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold tracking-wide">Evaluation Details</h2>
                    <p class="text-teal-100 text-sm font-medium mt-0.5">Review participant feedback and ratings</p>
                </div>
            </div>
            
            <a href="javascript:history.back()" class="flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2 rounded-xl text-sm font-bold transition-colors shadow-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        @if($comment)
        <div class="p-6 md:p-10">
            
            <!-- 1. Info Cards (Activity & Student) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                <!-- Activity Info -->
                <div class="bg-teal-50/50 p-5 rounded-2xl border border-teal-100">
                    <h3 class="text-sm font-extrabold text-teal-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-calendar-check text-teal-600"></i> Activity Information
                    </h3>
                    <p class="text-gray-800 font-bold text-lg leading-tight mb-2">{{ $activity->name ?? '-' }}</p>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="far fa-clock"></i>
                        <span>{{ $activity->start_time ? \Carbon\Carbon::parse($activity->start_time)->format('d M Y, H:i') : '-' }} - {{ $activity->end_time ? \Carbon\Carbon::parse($activity->end_time)->format('H:i') : '-' }}</span>
                    </div>
                </div>

                <!-- Student Info -->
                <div class="bg-blue-50/50 p-5 rounded-2xl border border-blue-100">
                    <h3 class="text-sm font-extrabold text-blue-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-user-graduate text-blue-600"></i> Participant Information
                    </h3>
                    <p class="text-gray-800 font-bold text-lg mb-1">{{ $comment->student->prefix_en ?? '' }} {{ $comment->student->firstname_en ?? '-' }} {{ $comment->student->lastname_en ?? '' }}</p>
                    <div class="flex flex-col gap-1 text-sm text-gray-600 mt-2">
                        <p class="flex items-center gap-2"><i class="fas fa-id-badge w-4 text-center"></i> <strong>ID:</strong> {{ $comment->student->studentcode ?? '-' }}</p>
                        <p class="flex items-center gap-2"><i class="fas fa-phone-alt w-4 text-center"></i> <strong>Tel:</strong> {{ $comment->student->mobile ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- 2. Ratings Section -->
            <div class="mb-10">
                <h3 class="text-xl font-extrabold text-gray-800 mb-4 border-b border-gray-100 pb-2">Performance Ratings</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    
                    @php
                        // Helper function สำหรับสร้างหลอดสีตามคะแนน (สมมติคะแนนเต็ม 5)
                        function getRatingBar($score) {
                            $score = (int)$score;
                            $color = $score >= 4 ? 'bg-green-500' : ($score >= 3 ? 'bg-yellow-400' : 'bg-red-500');
                            $percentage = ($score / 5) * 100;
                            return "<div class='w-full bg-gray-200 rounded-full h-2.5 mt-2 overflow-hidden'><div class='$color h-2.5 rounded-full' style='width: {$percentage}%'></div></div>";
                        }
                    @endphp

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-sm font-bold text-gray-700 mb-1">Content and Activities</p>
                        <p class="text-xs text-gray-500 mb-1">เนื้อหาและกิจกรรม</p>
                        <div class="flex justify-between items-center text-sm font-extrabold text-[#006664] mt-2">
                            <span>Score: {{ $comment->rating1 ?? '-' }}/5</span>
                        </div>
                        {!! getRatingBar($comment->rating1 ?? 0) !!}
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-sm font-bold text-gray-700 mb-1">Learning Outcomes</p>
                        <p class="text-xs text-gray-500 mb-1">ผลการเรียนรู้</p>
                        <div class="flex justify-between items-center text-sm font-extrabold text-[#006664] mt-2">
                            <span>Score: {{ $comment->rating2 ?? '-' }}/5</span>
                        </div>
                        {!! getRatingBar($comment->rating2 ?? 0) !!}
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-sm font-bold text-gray-700 mb-1">Event Schedule & Time</p>
                        <p class="text-xs text-gray-500 mb-1">ตารางเวลาและการบริหารเวลา</p>
                        <div class="flex justify-between items-center text-sm font-extrabold text-[#006664] mt-2">
                            <span>Score: {{ $comment->rating3 ?? '-' }}/5</span>
                        </div>
                        {!! getRatingBar($comment->rating3 ?? 0) !!}
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-sm font-bold text-gray-700 mb-1">Event Materials</p>
                        <p class="text-xs text-gray-500 mb-1">เอกสารและทรัพยากร</p>
                        <div class="flex justify-between items-center text-sm font-extrabold text-[#006664] mt-2">
                            <span>Score: {{ $comment->rating4 ?? '-' }}/5</span>
                        </div>
                        {!! getRatingBar($comment->rating4 ?? 0) !!}
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-sm font-bold text-gray-700 mb-1">Facilitators & Organizers</p>
                        <p class="text-xs text-gray-500 mb-1">ผู้ดำเนินรายการและผู้จัดงาน</p>
                        <div class="flex justify-between items-center text-sm font-extrabold text-[#006664] mt-2">
                            <span>Score: {{ $comment->rating5 ?? '-' }}/5</span>
                        </div>
                        {!! getRatingBar($comment->rating5 ?? 0) !!}
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-sm font-bold text-gray-700 mb-1">Interaction & Liveliness</p>
                        <p class="text-xs text-gray-500 mb-1">การมีส่วนร่วมและความมีชีวิตชีวา</p>
                        <div class="flex justify-between items-center text-sm font-extrabold text-[#006664] mt-2">
                            <span>Score: {{ $comment->rating6 ?? '-' }}/5</span>
                        </div>
                        {!! getRatingBar($comment->rating6 ?? 0) !!}
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-sm font-bold text-gray-700 mb-1">Venue</p>
                        <p class="text-xs text-gray-500 mb-1">สถานที่จัดงาน</p>
                        <div class="flex justify-between items-center text-sm font-extrabold text-[#006664] mt-2">
                            <span>Score: {{ $comment->rating7 ?? '-' }}/5</span>
                        </div>
                        {!! getRatingBar($comment->rating7 ?? 0) !!}
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-sm font-bold text-gray-700 mb-1">Equipment (Lights/Sounds)</p>
                        <p class="text-xs text-gray-500 mb-1">อุปกรณ์ แสง สี เสียง</p>
                        <div class="flex justify-between items-center text-sm font-extrabold text-[#006664] mt-2">
                            <span>Score: {{ $comment->rating8 ?? '-' }}/5</span>
                        </div>
                        {!! getRatingBar($comment->rating8 ?? 0) !!}
                    </div>
                </div>
            </div>

            <!-- 3. Comments & Suggestions Section -->
            <div>
                <h3 class="text-xl font-extrabold text-gray-800 mb-4 border-b border-gray-100 pb-2">Feedback & Suggestions</h3>
                <div class="space-y-4">
                    
                    <div class="border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="bg-gray-50 px-5 py-3 border-b border-gray-200">
                            <p class="text-sm font-bold text-gray-800">What is your favorite activity in this Event?</p>
                            <p class="text-xs text-gray-500">กิจกรรมที่คุณชอบมากที่สุดในโครงการนี้</p>
                        </div>
                        <div class="p-5 bg-white">
                            <p class="text-gray-700 leading-relaxed">{{ $comment->comment1 ?: 'No comment provided.' }}</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="bg-gray-50 px-5 py-3 border-b border-gray-200">
                            <p class="text-sm font-bold text-gray-800">What are your feelings or thoughts to share with the organizers?</p>
                            <p class="text-xs text-gray-500">ความรู้สึกหรือสิ่งที่อยากบอกกับผู้จัดงาน</p>
                        </div>
                        <div class="p-5 bg-white">
                            <p class="text-gray-700 leading-relaxed">{{ $comment->comment2 ?: 'No comment provided.' }}</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-2xl overflow-hidden">
                        <div class="bg-gray-50 px-5 py-3 border-b border-gray-200">
                            <p class="text-sm font-bold text-gray-800">Any additional comments or suggestions regarding the sessions or overall agenda?</p>
                            <p class="text-xs text-gray-500">ข้อคิดเห็นเพิ่มเติมหรือข้อเสนอแนะเกี่ยวกับแต่ละช่วงหรือกำหนดการโดยรวม</p>
                        </div>
                        <div class="p-5 bg-white">
                            <p class="text-gray-700 leading-relaxed">{{ $comment->comment3 ?: 'No comment provided.' }}</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        @else
        <!-- No Data State -->
        <div class="flex flex-col items-center justify-center py-20 px-4 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-400">
                <i class="fas fa-folder-open text-4xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">No Evaluation Data</h3>
            <p class="text-gray-500">There is no evaluation record found for this entry.</p>
            <a href="javascript:history.back()" class="mt-6 bg-[#006664] text-white px-6 py-2.5 rounded-xl font-bold hover:bg-[#004d4d] transition-colors">Go Back</a>
        </div>
        @endif

    </div>
</div>
@endsection