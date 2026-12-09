@extends('layouts.components')
@section('title', 'Certificate')
@section('content')

<style>
    /* แอนิเมชันแบบ pop-up นุ่มนวลขึ้น */
    @keyframes popup {
        from { opacity: 0; transform: scale(0.95) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    @keyframes popdown {
        from { opacity: 1; transform: scale(1) translateY(0); }
        to { opacity: 0; transform: scale(0.95) translateY(10px); }
    }
    .popup-enter { animation: popup 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    .popup-exit { animation: popdown 0.2s ease-in forwards; }

    /* Custom Scrollbar สำหรับ Pop-up */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<div class="container mx-auto px-4 py-10 min-h-[80vh] flex items-center justify-center">
    
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 px-6 py-10 sm:p-12 w-full max-w-2xl text-center relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-teal-50 rounded-full blur-3xl opacity-50 z-0"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-teal-50 rounded-full blur-3xl opacity-50 z-0"></div>

        <div class="relative z-60">
            <!-- Logo & Header -->
            <div class="flex justify-center mb-6">
                <img src="{{ asset('img/logos/solgen/SOLGEN-02.png') }}" alt="SOLGEN Logo" class="h-20 w-auto drop-shadow-sm">
            </div>
            
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#006664] mb-2 tracking-tight">SLGEs Club Information System</h2>
            
            @if (Auth::user() instanceof \App\Models\Student)
            <p class="text-gray-500 font-medium mb-8">Request your certificate by selecting an activity below</p>

            <form action="{{ route('certificate.insert') }}" method="POST">
                @csrf

                <!-- ปุ่ม Select Activity -->
                <button type="button" id="openPopup"
                    class="group w-full bg-gradient-to-br from-[#006664] to-[#008f8c] p-6 rounded-2xl shadow-lg hover:shadow-teal-200 transition-all duration-300 transform hover:-translate-y-1 border border-teal-700/20 text-white flex justify-between items-center gap-4 cursor-pointer">
                    <div class="flex flex-col items-start text-left">
                        <p class="text-xl sm:text-2xl font-bold mb-1 group-hover:text-teal-50 transition-colors">Select Activity</p>
                        <p class="text-teal-100 text-sm mb-2 opacity-90">Click here to choose an activity</p>
                        <div class="bg-white/20 px-3 py-1.5 rounded-lg border border-white/20 backdrop-blur-sm">
                            <p class="text-sm font-semibold truncate max-w-[200px] sm:max-w-[300px]">
                                Current: {{ $certificate->first()->activity->name ?? 'None selected' }}
                            </p>
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-sm group-hover:bg-white/20 transition-colors">
                        <i class="fas fa-chevron-right text-xl"></i>
                    </div>
                </button>

                <!-- พื้นหลังโปร่ง Pop-up -->
                <div id="overlay" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4 transition-opacity">
                    <!-- การ์ด Pop-up -->
                    <div id="popupCard" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6 sm:p-8 popup-enter border border-gray-100 flex flex-col max-h-[90vh]">
                        
                        <div class="flex justify-between items-center mb-2">
                            <h3 class="text-2xl font-extrabold text-gray-800">Select Activity</h3>
                            <button type="button" id="closePopupIcon" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-red-100 hover:text-red-500 transition-colors">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        
                        <p class="text-gray-500 text-sm mb-6 text-left">Please select the specific activity for which you are requesting a certificate.</p>
                        
                        @if($certificate->first() && $certificate->first()->activity)
                            <input type="hidden" name="activity_title" value="{{ $certificate->first()->activity->id }}">
                            <input type="hidden" name="activity_name" value="{{ $certificate->first()->activity->name }}">
                        @else
                            <input type="hidden" name="activity_title" value="">
                            <input type="hidden" name="activity_name" value="">
                        @endif

                        <!-- รายชื่อกิจกรรม -->
                        <div class="overflow-y-auto custom-scrollbar flex-1 pr-2 space-y-3 pb-4">
                            @forelse($certificate as $checkin)
                                @if ($checkin->status == "approved")
                                <button type="submit" name="activity_title" value="{{ $checkin->activity->id }}"
                                    class="w-full flex items-center justify-between px-5 py-4 rounded-xl bg-gray-50 border border-gray-100 hover:border-[#006664] hover:bg-teal-50 hover:shadow-sm text-left transition-all duration-200 group">
                                    <span class="font-bold text-gray-700 group-hover:text-[#006664]">{{ $checkin->activity->name }}</span>
                                    <i class="fas fa-check-circle text-gray-300 group-hover:text-[#006664] transition-colors"></i>
                                </button>
                                <input type="hidden" name="activity_name" value="{{ $checkin->activity->name }}">
                                @endif
                            @empty
                                <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                                    <i class="fas fa-folder-open text-4xl mb-3 text-gray-300"></i>
                                    <p class="font-medium">No approved activities available.</p>
                                </div>
                            @endforelse
                        </div>

                        <button type="button" id="closePopupBtn" class="mt-4 w-full py-3 font-bold text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                            Cancel
                        </button>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-center gap-2 text-sm text-gray-500 bg-gray-50 py-3 rounded-lg border border-gray-100">
                    <i class="fas fa-info-circle text-teal-600"></i>
                    <p>For assistance, please contact extension <span class="font-bold text-gray-700">72401</span></p>
                </div>
            </form>
            @else
            <!-- Access Denied State -->
            <div class="bg-red-50 border border-red-100 rounded-2xl p-8 mt-6 flex flex-col items-center">
                <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-shield-alt text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-red-800 mb-2">Access Denied</h3>
                <p class="text-red-600 text-center">You must be logged in as a student to request a certificate.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const openBtn = document.getElementById('openPopup');
        const overlay = document.getElementById('overlay');
        const popup = document.getElementById('popupCard');
        const closeIcon = document.getElementById('closePopupIcon');
        const closeBtn = document.getElementById('closePopupBtn');

        if (openBtn && overlay && popup) {
            openBtn.addEventListener('click', () => {
                overlay.classList.remove('hidden');
                popup.classList.remove('popup-exit');
                popup.classList.add('popup-enter');
            });

            const closePopup = () => {
                popup.classList.remove('popup-enter');
                popup.classList.add('popup-exit');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 200); // รอให้แอนิเมชันจบ
            };

            if (closeIcon) closeIcon.addEventListener('click', closePopup);
            if (closeBtn) closeBtn.addEventListener('click', closePopup);
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) closePopup();
            });
        }
    });
</script>

@endsection