@extends('layouts.components')
@section('title')
Answer_Members(Admin)
@endsection
@section('content')
<div class="w-full mx-auto p-10">
    <div class="bg-white rounded-lg shadow-lg">
        <div class="p-8 border-b border-gray-300">
            <h3 class="text-2xl font-bold text-center">Member Information<i class="fas fa-user ml-2"></i></h3>
        </div>
        <div class="p-6">
            <p class="mb-2"><strong>Full Name:</strong> {{ $member->student->prefix_en }} {{ $member->student->firstname_en }} {{ $member->student->lastname_en }}</p>
            <p class="mb-2"><strong>Student Code:</strong> {{ $member->student->studentcode }}</p>
            <p class="mb-2"><strong>Position:</strong> {{ $member->position }}</p>
            <p class="mb-6"><strong>Phone:</strong> {{ $member->student->mobile }}</p>

            <div class="mt-6 p-4 bg-teal-700 rounded-lg">
                @foreach(range(1, 11) as $i)
                <div class="mb-4 p-4 bg-gray-100 rounded-lg break-words">
                    <p class="font-bold">Question {{ $i }}: {{ $questions[$i - 1] }}</p>
                    <p class="font-semibold mt-2">Answer {{ $i }}:</p>
                    <p>{{ $member->{'answer' . $i} }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
