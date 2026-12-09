@extends('layouts.components')
@section('title', 'Become SLGEs Member')
@section('content')

<div class="container mx-auto px-4 py-12 max-w-5xl">
    <!-- Introduction Card -->
    <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 overflow-hidden mb-10 transition-all duration-300 hover:shadow-2xl">
        <div class="bg-gradient-to-r from-[#006664] to-[#008f8c] px-8 py-10 text-white text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4">BECOME SLGEs</h1>
            <p class="text-teal-50 text-lg font-medium italic opacity-90">"Step Into Leadership, Grow Through Service"</p>
        </div>
        
        <div class="p-8 md:p-12">
            <div class="prose prose-teal max-w-none">
                <p class="text-gray-600 leading-relaxed text-lg mb-8">
                    &emsp;We cordially invite students to become a part of the Walailak University SLGEs - a platform dedicated to fostering personal growth, global awareness, and leadership through internationalized activities and peer collaboration. 
                </p>
                
                <div class="bg-teal-50 rounded-2xl p-6 md:p-8 border border-teal-100 mb-8">
                    <h3 class="text-[#006664] font-bold text-xl mb-4 flex items-center gap-2">
                        <i class="fas fa-rocket"></i> Why Join Us?
                    </h3>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 list-none p-0 m-0 text-gray-700">
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-[#006664] mt-1"></i> Represent fellow students in academic and cultural exchange.</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-[#006664] mt-1"></i> Strengthen English skills through real collaboration.</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-[#006664] mt-1"></i> Work closely with international faculty.</li>
                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-[#006664] mt-1"></i> Develop essential leadership and teamwork skills.</li>
                    </ul>
                </div>
            </div>
            <p class="text-center font-bold text-gray-800 text-xl italic italic">
                BECOME SLGEs - not just a title, but a journey of growth, purpose, and global connection.
            </p>
        </div>
    </div>

    <!-- Application Form Card -->
    <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 overflow-hidden">
        <div class="p-8 md:p-12">
            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
                <div class="w-10 h-10 bg-[#006664] rounded-lg flex items-center justify-center text-white">
                    <i class="fas fa-edit"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Application Form</h2>
            </div>

            <form action="{{ route('member.submit') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Position Selection -->
                <div class="space-y-3">
                    <label for="position" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                        Interested Position <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="position" id="position" required
                            class="w-full pl-4 pr-10 py-4 bg-gray-50 border border-gray-200 rounded-2xl outline-none focus:ring-4 focus:ring-[#006664]/10 focus:border-[#006664] transition-all appearance-none font-medium">
                            <option value="" disabled selected>Select Position</option>
                            @foreach(['Content Creator', 'Content Privilege', 'Public Relations', 'Social Media Admin', 'Graphic Designer', 'Photographer', 'Video Editor', 'Activities Committee', 'Human Resource', 'Inventory Clerk', 'Operation Audit', 'Registrar', 'Club Member'] as $pos)
                                <option value="{{ $pos }}">{{ $pos }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                    </div>
                </div>

                <!-- Agreement 1 -->
                <div class="bg-orange-50 rounded-2xl p-6 border border-orange-100">
                    <h4 class="text-orange-800 font-bold mb-2 flex items-center gap-2">
                        <i class="fas fa-info-circle"></i> Instructions
                    </h4>
                    <div class="flex items-start gap-3">
                        <input type="checkbox" id="agreement" name="agreement" required class="mt-1.5 h-4 w-4 rounded border-gray-300 text-[#006664] focus:ring-[#006664]">
                        <label for="agreement" class="text-sm text-orange-900 leading-relaxed">
                            Please answer courteously based on your own experience. <b>Refrain from using AI assistance.</b> Each answer should be between 150 to 220 words.
                        </label>
                    </div>
                </div>

                <!-- Questions Grid -->
                <div class="grid grid-cols-1 gap-8 text-gray-700">
                    @php
                        $questions = [
                            1 => "How do you believe English language skills are crucial in preparing for a career abroad?",
                            2 => "What has been your experience of using English in your daily life?",
                            3 => "Could you share your experience of learning English, and identify the areas you feel require further improvement?",
                            4 => "In your opinion, what are the most important skills necessary for working abroad?",
                            5 => "Do you have any specific goals or expectations from joining this club?",
                            6 => "If you are selected to join this club, how would you contribute to activities or projects?",
                            7 => "What methods or activities do you regularly engage in to practice and improve your English?",
                            8 => "What do you think will be the challenges of working abroad, and how would you approach them?",
                            9 => "Do you have experience in management or working in a team?",
                            10 => "How important do you think communication skills are for an executive committee?",
                            11 => "As an executive committee member, how would you organize projects to help promote English learning?"
                        ];
                    @endphp

                    @foreach($questions as $num => $question)
                    <div class="space-y-3 group">
                        <label for="answer{{ $num }}" class="block text-sm font-bold text-gray-700 leading-snug">
                            Question {{ $num }}: {{ $question }} <span class="text-red-500">*</span>
                        </label>
                        <textarea name="answer{{ $num }}" id="answer{{ $num }}" placeholder="Your detailed response (min 150 words)..."
                            minlength="150" rows="5" required
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl outline-none focus:ring-4 focus:ring-[#006664]/10 focus:border-[#006664] transition-all duration-300 font-medium"></textarea>
                    </div>
                    @endforeach
                </div>

                <!-- Final Agreement -->
                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                    <input type="checkbox" id="agreement2" name="agreement2" required class="h-5 w-5 rounded border-gray-300 text-[#006664] focus:ring-[#006664]">
                    <label for="agreement2" class="text-sm font-bold text-gray-700 uppercase cursor-pointer">
                        I agree and give my permission <span class="text-red-500">*</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-6">
                    <button type="submit" 
                        class="w-full bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-5 px-8 rounded-2xl shadow-lg shadow-teal-700/20 transform hover:-translate-y-1 active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-3 text-xl cursor-pointer">
                        <span>SEND APPLICATION NOW</span>
                        <i class="fas fa-paper-plane text-sm"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection