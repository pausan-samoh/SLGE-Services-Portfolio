@extends('layouts.components')
@section('title', 'Check in')
@section('content')

<div class="container mx-auto px-4 py-10 max-w-7xl min-h-[80vh]">
    <!-- Header Section -->
    <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
        <div class="bg-[#006664] p-3 rounded-xl text-white shadow-md">
            <i class="fas fa-map-marker-alt text-2xl w-6 h-6 flex items-center justify-center"></i>
        </div>
        <div>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-800">Activity Check-in</h2>
            <p class="text-gray-500 mt-1">Join activities, submit your work, and get your certificates.</p>
        </div>
    </div>

    @if (Auth::user() instanceof \App\Models\Student)
        @if($activities->isEmpty() || $activities->where('is_active', 1)->isEmpty())
            <!-- Empty State -->
            <div class="flex flex-col items-center justify-center bg-gray-50 rounded-3xl border border-gray-200 border-dashed py-20 px-4 text-center">
                <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-clipboard-list text-4xl text-teal-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">No activities available</h3>
                <p class="text-gray-500 max-w-md">There are currently no active activities for check-in. Please check back later.</p>
            </div>
        @else
            <!-- Activity Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($activities as $index => $activity)
                    @if($activity->is_active == true && $activity->start_time <= now() && $activity->end_time >= now())
                        <!-- Active Activity Card -->
                        <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 p-6 flex flex-col justify-between transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden group">
                            <!-- Green Accent Top -->
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#006664] to-[#00a896]"></div>
                            
                            <div class="mb-4">
                                <div class="flex justify-between items-start mb-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        <span class="w-2 h-2 rounded-full bg-green-500 mr-1.5 animate-pulse"></span> Active Now
                                    </span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-[#006664] transition-colors">{{ $activity->name }}</h3>
                                <p class="text-xs text-gray-500 mb-3 font-medium flex items-center gap-1.5">
                                    <i class="far fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($activity->start_time)->format('d/m/Y H:i') }} - {{ \Carbon\Carbon::parse($activity->end_time)->format('d/m/Y H:i') }}
                                </p>
                                <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">{{ $activity->description }}</p>
                            </div>

                            <!-- Actions -->
                            <div class="mt-4 pt-4 border-t border-gray-50">
                                @if(Auth::user()->checkins->where('activity_id', $activity->id)->isEmpty())
                                    <form action="{{ route('checkin', $activity->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <input type="hidden" name="activity_id" value="{{ $activity->id }}">
                                        <input type="hidden" name="activity_description" value="{{ $activity->name }}">
                                        <button class="w-full bg-[#006664] hover:bg-[#004d4d] text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors flex items-center justify-center gap-2 cursor-pointer" type="submit">
                                            <i class="fas fa-sign-in-alt"></i> Check-in Now
                                        </button>
                                    </form>
                                @elseif(is_null(Auth::user()->checkins->where('activity_id', $activity->id)->first()->form_id))
                                    <form action="{{ route('upload', $activity->id) }}" method="GET" class="w-full">
                                        @csrf
                                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors flex items-center justify-center gap-2 cursor-pointer" type="submit">
                                            <i class="fas fa-file-upload"></i> Submit Work
                                        </button>
                                    </form>
                                @elseif(!Auth::user()->checkins->where('activity_id', $activity->id)->first()->evaluation_id)
                                    <form action="{{ route('evaluate', $activity->id) }}" method="GET" class="w-full">
                                        @csrf
                                        <button class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors flex items-center justify-center gap-2 cursor-pointer" type="submit">
                                            <i class="fas fa-star"></i> Evaluate Activity
                                        </button>
                                    </form>
                                @elseif(Auth::user()->checkins->where('activity_id', $activity->id)->first()->status !== 'approved')
                                    <div class="bg-orange-50 text-orange-700 border border-orange-200 rounded-xl p-3 text-center flex flex-col items-center gap-1">
                                        <i class="fas fa-hourglass-half"></i>
                                        <span class="text-sm font-semibold">Pending Approval</span>
                                    </div>
                                @else
                                    <form action="{{ route('certificate', $activity->id) }}" method="GET" class="w-full">
                                        <button class="w-full bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer" type="submit">
                                            <i class="fas fa-award"></i> Get Certificate
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @else
                        <!-- Inactive / Past / Future Activity Card -->
                        <div class="bg-gray-50 rounded-2xl border border-gray-200 p-6 flex flex-col justify-between opacity-80 hover:opacity-100 transition-opacity">
                            <div class="mb-4">
                                <div class="flex justify-between items-start mb-3">
                                    @if($activity->start_time > now())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">Upcoming</span>
                                    @elseif($activity->end_time < now())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-600">Ended</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-600">Unavailable</span>
                                    @endif
                                </div>
                                <h3 class="text-xl font-bold text-gray-700 mb-2">{{ $activity->name }}</h3>
                                <p class="text-xs text-gray-500 mb-3 font-medium flex items-center gap-1.5">
                                    <i class="far fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($activity->start_time)->format('d/m/Y H:i') }} - {{ \Carbon\Carbon::parse($activity->end_time)->format('H:i') }}
                                </p>
                                <p class="text-gray-500 text-sm leading-relaxed line-clamp-3">{{ $activity->description }}</p>
                            </div>
                            
                            <!-- Inactive Status Message -->
                            <div class="mt-4 pt-4 border-t border-gray-200 text-center">
                                @if($activity->start_time > now())
                                    <p class="text-blue-600 text-sm font-semibold flex items-center justify-center gap-1.5">
                                        <i class="fas fa-lock"></i> Opens at {{ \Carbon\Carbon::parse($activity->start_time)->format('H:i') }}
                                    </p>
                                @elseif($activity->end_time < now())
                                    <p class="text-gray-500 text-sm font-semibold flex items-center justify-center gap-1.5">
                                        <i class="fas fa-lock"></i> Check-in has ended
                                    </p>
                                @else
                                    <p class="text-gray-500 text-sm font-semibold flex items-center justify-center gap-1.5">
                                        <i class="fas fa-ban"></i> Not available at this time
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    @else
        <!-- Access Denied State -->
        <div class="flex flex-col items-center justify-center bg-red-50 rounded-3xl border border-red-200 py-20 px-4 text-center mt-10">
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mb-4 text-red-500">
                <i class="fas fa-shield-alt text-4xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-red-800 mb-2">Access Denied</h3>
            <p class="text-red-600 max-w-md">You must be logged in as a student to access the check-in feature.</p>
        </div>
    @endif
</div>

@endsection