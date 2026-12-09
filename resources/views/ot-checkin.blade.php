@extends('layouts.components')
@section('title', 'OT Check-in')
@section('content')

<div class="container mx-auto px-4 py-10 max-w-7xl min-h-[80vh]">
    <!-- Header Section -->
    <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
        <div class="bg-[#006664] p-3 rounded-xl text-white shadow-md">
            <i class="fas fa-clock text-2xl w-6 h-6 flex items-center justify-center"></i>
        </div>
        <div>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-800">OT Check-in</h2>
            <p class="text-gray-500 mt-1">Track your overtime hours and manage your check-in/out status.</p>
        </div>
    </div>

    @if($activities->isEmpty() || $activities->where('is_active', 1)->isEmpty())
    <!-- Empty State -->
    <div class="flex flex-col items-center justify-center bg-gray-50 rounded-3xl border border-gray-200 border-dashed py-20 px-4 text-center">
        <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-history text-4xl text-teal-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">No OT activities available</h3>
        <p class="text-gray-500 max-w-md">There are currently no active OT sessions for check-in. Please check back later.</p>
    </div>
    @else
    <!-- Activity Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($activities as $index => $activity)
        @php
        $userCheckin = $activity->otcheckins->where('student_id', auth()->user()->studentcode)->first();
        $isOngoing = $activity->is_active == true && $activity->start_time <= now() && $activity->end_time >= now();
            @endphp

            @if($isOngoing)
            <!-- Active OT Card -->
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 p-6 flex flex-col justify-between transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden group">
                <!-- Green Accent Top -->
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#006664] to-[#00a896]"></div>

                <div class="mb-4">
                    <div class="flex justify-between items-start mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                            <span class="w-2 h-2 rounded-full bg-green-500 mr-1.5 animate-pulse"></span> Open for OT
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-[#006664] transition-colors">{{ $activity->display_name ?? $activity->name }}</h3>
                    <p class="text-xs text-gray-500 mb-3 font-medium flex items-center gap-1.5">
                        <i class="far fa-calendar-alt"></i>
                        {{ \Carbon\Carbon::parse($activity->start_time)->format('d/m/Y H:i') }} - {{ \Carbon\Carbon::parse($activity->end_time)->format('H:i') }}
                    </p>
                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">{{ $activity->description }}</p>
                </div>

                <!-- Actions -->
                <div class="mt-4 pt-4 border-t border-gray-50">
                    @if(!$userCheckin)
                    <!-- Case: Not Checked In -->
                    <form action="{{ route('otcheckin', $activity->id) }}" method="POST" class="w-full">
                        @csrf
                        <button class="w-full bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors flex items-center justify-center gap-2 cursor-pointer" type="submit">
                            <i class="fas fa-sign-in-alt"></i> Check In OT
                        </button>
                    </form>
                    @elseif(is_null($userCheckin->checked_out_at))
                    <!-- Case: Checked In but not Checked Out -->
                    <form action="{{ route('otcheckout', $activity->id) }}" method="POST" class="w-full">
                        @csrf
                        <button class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors flex items-center justify-center gap-2 cursor-pointer" type="submit">
                            <i class="fas fa-sign-out-alt"></i> Check Out OT
                        </button>
                    </form>
                    @else
                    <!-- Case: Already Finished -->
                    <div class="bg-gray-50 text-gray-500 border border-gray-200 rounded-xl p-3 text-center flex flex-col items-center gap-1">
                        @if ($userCheckin->status == "pending")
                        <i class="fas fa-exclamation-triangle text-yellow-500 text-xl"></i>
                        <span class="text-sm font-semibold">Pending Approval</span>
                        @elseif ($userCheckin->status == "approved")
                        <i class="fas fa-check-circle text-teal-600 text-xl"></i>
                        <span class="text-sm font-semibold">Approved</span>
                        @elseif ($userCheckin->status == "rejected")
                        <i class="fas fa-times-circle text-red-500 text-xl"></i>
                        <span class="text-sm font-semibold">Rejected</span>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @else
            <!-- Inactive / Restricted Card -->
            <div class="bg-gray-50 rounded-2xl border border-gray-200 p-6 flex flex-col justify-between opacity-80 transition-opacity">
                <div class="mb-4">
                    <div class="flex justify-between items-start mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-600 text-uppercase">
                            {{ $activity->end_time < now() ? 'Session Ended' : 'Not Available' }}
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">{{ $activity->display_name ?? $activity->name }}</h3>
                    <p class="text-xs text-gray-500 mb-3 font-medium flex items-center gap-1.5">
                        <i class="far fa-clock"></i>
                        {{ \Carbon\Carbon::parse($activity->start_time)->format('d/m/Y H:i') }} - {{ \Carbon\Carbon::parse($activity->end_time)->format('H:i') }}
                    </p>
                    <p class="text-gray-500 text-sm leading-relaxed line-clamp-3">{{ $activity->description }}</p>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-200 text-center">
                    <p class="text-gray-500 text-sm font-semibold flex items-center justify-center gap-1.5">
                        <i class="fas fa-lock"></i>
                        @if($activity->start_time > now())
                        Starts at {{ \Carbon\Carbon::parse($activity->start_time)->format('H:i') }}
                        @else
                        Access Restricted
                        @endif
                    </p>
                </div>
            </div>
            @endif
            @endforeach
    </div>
    @endif
</div>

@endsection