@extends('layouts.components')
@section('title', 'Submit Work')
@section('content')

<div class="container mx-auto px-4 py-12 min-h-[80vh] flex items-center justify-center">
    <div class="w-full max-w-2xl">
        
        <!-- Header Section -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">SLGEs Information System</h2>
            <div class="h-1 w-20 bg-[#006664] mx-auto mt-2 rounded-full"></div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-2xl border border-gray-100 overflow-hidden relative">
            <!-- Decorative Background Element -->
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-teal-50 rounded-full blur-3xl"></div>
            
            <div class="p-8 md:p-12 relative z-10">
                <!-- Logo Area -->
                <div class="flex justify-center mb-8">
                    <img src="{{ asset('img/logos/solgen/SOLGEN-02.png') }}" alt="SOLGEN Logo" class="h-20 w-auto drop-shadow-sm">
                </div>

                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-[#006664] flex items-center gap-2">
                        <i class="fas fa-file-signature"></i> Submit Your Work
                    </h2>
                    <p class="text-gray-500 text-sm mt-1 font-medium">Please share your thoughts and experiences from this activity.</p>
                </div>

                <form action="{{ route('upload.add') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="activity_id" value="{{ $activityId }}">

                    <div class="space-y-3">
                        <label for="answer" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                            Knowledge and experience gained :
                        </label>
                        
                        <div class="relative group">
                            <textarea name="answer" id="answer" rows="5" minlength="30" required
                                placeholder="Describe what you've learned (Minimum 30 characters)..."
                                class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl outline-none focus:ring-4 focus:ring-[#006664]/10 focus:border-[#006664] transition-all duration-300 font-medium text-gray-700 resize-none"></textarea>
                            
                            <!-- Character Count Hint -->
                            <div class="absolute bottom-3 right-4 text-[10px] font-bold text-gray-400 group-focus-within:text-[#006664]">
                                <i class="fas fa-info-circle"></i> Min. 30 Characters
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                            class="w-full bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-teal-700/20 transform hover:-translate-y-0.5 active:scale-[0.98] transition-all flex items-center justify-center gap-3 text-lg cursor-pointer">
                            <span>Submit My Reflection</span>
                            <i class="fas fa-paper-plane text-sm"></i>
                        </button>
                    </div>
                </form>

                <!-- Assistance Footer -->
                <div class="mt-10 pt-6 border-t border-gray-50 text-center">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-full border border-gray-100">
                        <i class="fas fa-headset text-teal-600 text-sm"></i>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-tight">
                            System Issues? Contact Extension <span class="text-[#006664]">72401</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection