@extends('layouts.components')
@section('title', 'Booking')
@section('content')
<style>
    /* แอนิเมชันแบบ pop-up ปรับให้ดูนุ่มนวลขึ้น */
    @keyframes popup {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
        }

        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    @keyframes popdown {
        from {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        to {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
        }
    }

    .popup-enter {
        animation: popup 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .popup-exit {
        animation: popdown 0.2s ease-in forwards;
    }

    /* แต่ง Scrollbar ให้สวยงาม */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 8px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 8px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

<div class="container mx-auto px-4 py-10 max-w-7xl">
    <div class="bg-white shadow-xl rounded-2xl p-8 lg:p-10 border border-gray-100">

        <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
            <div class="bg-[#006664] p-3 rounded-xl text-white shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-800">Booking Management</h1>
                <p class="text-gray-500 mt-1">Reserve or manage your lecture room schedules.</p>
            </div>
        </div>

        @if (Auth::user() instanceof \App\Models\Student)
        <form method="GET" action="{{ route('booking.check') }}">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="flex flex-col">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-6 bg-[#006664] rounded-full"></span> Select Lecture
                    </h2>

                    <button id="openPopup" type="button"
                        class="w-full group bg-white border-2 border-gray-200 hover:border-[#006664] rounded-2xl p-4 flex justify-between items-center transition-all duration-300 shadow-sm hover:shadow-md hover:bg-teal-50/30">
                        @if (isset($selected_room) && $selected_room)
                        <div class="w-full flex flex-col md:flex-row items-center gap-5">
                            @if (!empty($selected_room->path_image))
                            <img src="{{ route('booking.room.image', $selected_room) }}" alt="Profile" class="w-24 object-cover rounded-xl shadow-sm border border-gray-100">
                            @else
                            <div class="w-24 h-24 bg-teal-100 rounded-xl flex items-center justify-center border border-teal-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-[#006664]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 12c2.76 0 5-2.46 5-5.5S14.76 1 12 1 7 3.46 7 6.5 9.24 12 12 12zm0 2c-4.97 0-9 3.13-9 7 0 .55.45 1 1 1h16c.55 0 1-.45 1-1 0-3.87-4.03-7-9-7z" />
                                </svg>
                            </div>
                            @endif
                            <div class="flex flex-col text-left text-gray-700">
                                <h3 class="text-xl font-bold text-[#006664] mb-1">{{ $selected_room->teacher_name }}</h3>
                                <p class="text-sm"><span class="font-semibold">Position:</span> {{ $selected_room->position }}</p>
                                <p class="text-sm"><span class="font-semibold">Day:</span> {{ $selected_room->date }}</p>
                                <p class="text-sm"><span class="font-semibold">Office:</span> Room {{ $selected_room->room_number }}</p>
                            </div>
                        </div>
                        @else
                        <div class="w-full h-24 flex items-center justify-center text-gray-400 group-hover:text-[#006664]">
                            <p class="text-lg font-medium">Click to select a lecture</p>
                        </div>
                        @endif
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400 group-hover:text-[#006664] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <div class="flex flex-col bg-gray-50 p-6 rounded-2xl border border-gray-100 h-full relative">

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-calendar-times text-red-500"></i> Unavailable Dates
                            </h2>
                            <p class="text-sm text-gray-500">The following dates are already booked:</p>
                        </div>

                        <div class="flex flex-wrap sm:flex-nowrap gap-2 bg-white/50 p-2 rounded-xl border border-gray-200 shadow-sm">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-full bg-yellow-500 border border-yellow-300"></span>
                                <span class="text-xs font-bold text-yellow-700">Pending</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-full bg-red-500 border border-red-300"></span>
                                <span class="text-xs font-bold text-red-700">Booked</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @forelse ($check_availability as $room)
                        @if($room->status == 0)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-700 border border-yellow-300 shadow-sm">
                            {{ $room->date }}
                        </span>
                        @elseif($room->status == 2)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700 border border-green-300 shadow-sm">
                            {{ $room->date }}
                        </span>
                        @elseif($room->status == 1)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700 border border-red-300 shadow-sm">
                            {{ $room->date }}
                        </span>
                        @endif
                        @empty
                        <div class="w-full py-8 text-center bg-white/50 rounded-xl border border-dashed border-gray-300">
                            <span class="text-gray-400 italic text-sm">No dates are currently booked.</span>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            @if(isset($room_name) && $room_name)
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Available Time Slots</h3>
                <div class="flex flex-wrap gap-3">
                    @forelse ($slot as $room)
                    @if ($room->available)
                    <div class="bg-green-50 border border-green-200 p-3 rounded-xl text-center min-w-[120px] shadow-sm">
                        <div class="text-lg font-bold text-green-800">{{ $room->time_slot }}</div>
                        <div class="text-green-600 text-xs font-semibold uppercase tracking-wide mt-1">Available</div>
                    </div>
                    @else
                    <div class="bg-red-50 border border-red-200 p-3 rounded-xl text-center min-w-[120px] shadow-sm opacity-70">
                        <div class="text-lg font-bold text-red-800">{{ $room->time_slot }}</div>
                        <div class="text-red-600 text-xs font-semibold uppercase tracking-wide mt-1">Booked</div>
                    </div>
                    @endif
                    @empty
                    <p class="text-gray-500 italic text-sm">No time slots found for the selected room.</p>
                    @endforelse
                </div>
            </div>
            @endif

            <div id="overlay" class="hidden fixed inset-0 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity">
                <div id="popupCard" class="bg-white w-[95%] max-w-md rounded-2xl shadow-2xl p-6 popup-enter border border-gray-100 flex flex-col max-h-[90vh]">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-extrabold text-gray-800">Select Lecture</h2>
                        <button id="closePopup" type="button" class="text-gray-400 hover:text-red-500 transition">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <div class="sticky top-0 bg-white pb-3 z-10">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input id="roomSearch" type="search" placeholder="Search by teacher name..."
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all" autocomplete="off" />
                        </div>
                    </div>

                    <div class="overflow-y-auto custom-scrollbar flex-1 pr-2 space-y-2 pb-2">
                        <script>
                            (function() {
                                const input = document.getElementById('roomSearch');
                                if (!input) return;
                                const getButtons = () => Array.from(document.querySelectorAll('#popupCard button[name="room_id"]'));
                                const normalize = (s) => (s || '').toString().toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '').trim();
                                const getTeacherName = (btn) => {
                                    const el = btn.querySelector('.teacher-name');
                                    return el ? el.textContent : '';
                                };
                                const filter = () => {
                                    const q = normalize(input.value);
                                    const buttons = getButtons();
                                    let shown = 0;
                                    buttons.forEach((btn) => {
                                        const hay = normalize(getTeacherName(btn));
                                        const match = !q || hay.includes(q);
                                        btn.parentElement.style.display = match ? '' : 'none'; // changed to target wrapper
                                        if (match) shown++;
                                    });
                                };
                                input.addEventListener('input', filter);
                                document.addEventListener('click', (e) => {
                                    if (e.target.closest('#openPopup')) setTimeout(() => input.focus(), 100);
                                });
                                filter();
                            })();
                        </script>

                        @forelse ($rooms as $room)
                        <div class="block">
                            @if (!empty($room->date) || !empty($room->room_number))
                            <button type="submit" value="{{ $room->id }}" name="room_id"
                                class="w-full text-left p-3 bg-white border border-gray-100 rounded-xl hover:border-[#006664] hover:shadow-md transition-all cursor-pointer group relative overflow-hidden">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#006664] opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <p class="text-base font-bold text-gray-800 group-hover:text-[#006664] teacher-name">{{ $room->teacher_name }}</p>
                                <p class="text-xs text-gray-500 mt-1"><i class="far fa-clock mr-1"></i>{{ $room->date }} <span class="mx-1">|</span> <i class="fas fa-door-open mr-1"></i>Room {{ $room->room_number }}</p>
                            </button>
                            @else
                            <button type="button" class="w-full text-left p-3 bg-gray-50 border border-gray-100 rounded-xl cursor-not-allowed opacity-60" disabled>
                                <p class="text-base font-bold text-gray-500 teacher-name">{{ $room->teacher_name }}</p>
                                <p class="text-xs text-gray-400 mt-1">No available data</p>
                            </button>
                            @endif
                        </div>
                        @empty
                        <p class="text-sm text-gray-500 text-center py-4">No available rooms</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <script>
                document.getElementById('openPopup').addEventListener('click', () => {
                    document.getElementById('overlay').classList.remove('hidden');
                });
                document.getElementById('closePopup').addEventListener('click', () => {
                    const card = document.getElementById('popupCard');
                    card.classList.replace('popup-enter', 'popup-exit');
                    setTimeout(() => {
                        document.getElementById('overlay').classList.add('hidden');
                        card.classList.replace('popup-exit', 'popup-enter');
                    }, 200);
                });
            </script>
        </form>

        <hr class="my-8 border-gray-200">

        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="fas fa-pen-alt text-[#006664]"></i> Booking Form
            </h2>
            <form method="GET" action="{{ route('booking.submit') }}" class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                @csrf
                <input type="hidden" name="room_id" value="{{ $selected_room ? $selected_room->id : '' }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col">
                        <label for="BookingDate" class="text-sm font-bold text-gray-700 mb-2">Select Date <span class="text-red-500">*</span></label>
                        <input type="date" id="BookingDate" name="BookingDate"
                            class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all"
                            data-booked-dates='@json(collect($check_availability)->pluck("date")->filter()->values())' required>
                        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle"></i> Dates turning <span class="text-red-500 font-semibold">Red</span> are unavailable.</p>

                        <script>
                            (function() {
                                const input = document.getElementById('BookingDate');
                                if (!input) return;
                                let booked = [];
                                try {
                                    booked = JSON.parse(input.dataset.bookedDates || '[]');
                                } catch (_) {}
                                const bookedSet = new Set(booked);
                                const mark = () => {
                                    const v = input.value;
                                    const hasValue = !!v;
                                    const isBooked = hasValue && bookedSet.has(v);
                                    const isAvailable = hasValue && !isBooked;

                                    if (isBooked) {
                                        input.className = "w-full p-3 bg-red-50 border border-red-300 text-red-900 rounded-xl outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all";
                                    } else if (isAvailable) {
                                        input.className = "w-full p-3 bg-green-50 border border-green-300 text-green-900 rounded-xl outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all";
                                    } else {
                                        input.className = "w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all";
                                    }
                                };
                                input.addEventListener('change', mark);
                                input.addEventListener('input', mark);
                                mark();
                            })();
                        </script>
                    </div>

                    <div class="flex flex-col">
                        <label for="activities" class="text-sm font-bold text-gray-700 mb-2">Activities Detail <span class="text-red-500">*</span></label>
                        <textarea id="activities" name="activities" rows="4"
                            class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-[#006664]/50 focus:border-[#006664] transition-all resize-none placeholder:text-gray-400"
                            placeholder="Describe what you plan to do..." required></textarea>
                    </div>
                </div>

                @if (empty($check_student_booking) && isset($selected_room) && $selected_room)
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="w-full md:w-auto bg-[#006664] text-white font-bold py-3 px-8 rounded-xl hover:bg-[#004d4d] hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                        Submit Request
                    </button>
                </div>
                @elseif (!empty($check_student_booking) && isset($selected_room) && $selected_room && $check_student_booking->status == 0)
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-xl mt-6">
                    <p class="text-yellow-700 font-semibold"><i class="fas fa-exclamation-triangle mr-1"></i>You already have a pending booking for this lecture room on {{ $check_student_booking->date }}. Please cancel it before submitting a new request.</p>
                </div>
                <form method="POST" action="{{ route('admin.booking.delete', $check_student_booking->id) }}" class="mt-4">
                    @csrf
                    @method('DELETE')
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="w-full md:w-auto bg-red-500 text-white font-bold py-3 px-8 rounded-xl hover:bg-red-600 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                        Cancel Existing Booking
                    </button>
                </div>
                </form>
                @elseif (!empty($check_student_booking) && isset($selected_room) && $selected_room && $check_student_booking->status == 1)
                <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-xl mt-6">
                    <p class="text-green-700 font-semibold"><i class="fas fa-check-circle mr-1"></i>You have an approved booking for this lecture room on {{ $check_student_booking->date }}. No further action is needed.</p>
                </div>
                @elseif (!empty($check_student_booking) && isset($selected_room) && $selected_room && $check_student_booking->status == 2)
                <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-xl mt-6">
                    <p class="text-red-700 font-semibold"><i class="fas fa-times-circle mr-1"></i>Your previous booking for this lecture room on {{ $check_student_booking->date }} was canceled. Please select a different date or contact the administrator for more information.</p>
                </div>
                @else (!isset($selected_room) || !$selected_room)
                <div class="bg-red-100 border-l-4 border-red-400 p-4 rounded-xl mt-6">
                    <p class="text-red-700 font-semibold"><i class="fas fa-exclamation-circle mr-1"></i>Please select a lecture room to proceed with the booking.</p>
                </div>
                @endif
            </form>
        </div>


        @elseif (Auth::user() instanceof \App\Models\Executive && isset($selected_room) && $selected_room)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="flex flex-col">
                <div class="flex justify-between items-end mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <span class="w-1.5 h-6 bg-[#006664] rounded-full"></span> Your Lecture Room
                        </h2>
                    </div>
                    <a href="{{ route('admin.room.edit', $selected_room->id) }}" class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>

                <div class="bg-gradient-to-br from-[#006664] to-[#1e8a86] text-white shadow-lg rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>

                    <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
                        @if (!empty($selected_room->path_image))
                        <img src="{{ route('booking.room.image', $selected_room) }}" alt="Profile" class="w-28 h-28 object-cover rounded-xl border-2 border-white/30 shadow-md">
                        @else
                        <div class="w-28 h-28 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm border-2 border-white/30">
                            <i class="fas fa-user-tie text-4xl text-white/80"></i>
                        </div>
                        @endif
                        <div class="text-left w-full">
                            <h3 class="text-2xl font-extrabold mb-3">{{ $selected_room->teacher_name }}</h3>
                            <div class="space-y-1.5 text-teal-50">
                                <p class="flex justify-between border-b border-white/20 pb-1">
                                    <span class="font-medium opacity-80">Position</span>
                                    <span class="font-semibold">{{ $selected_room->position }}</span>
                                </p>
                                <p class="flex justify-between border-b border-white/20 pb-1">
                                    <span class="font-medium opacity-80">Day</span>
                                    <span class="font-semibold">{{ $selected_room->date }}</span>
                                </p>
                                <p class="flex justify-between">
                                    <span class="font-medium opacity-80">Office</span>
                                    <span class="font-semibold text-white bg-white/20 px-2 py-0.5 rounded">Room {{ $selected_room->room_number }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col h-full bg-orange-50/50 rounded-2xl p-6 border border-orange-100">
                <h2 class="text-xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                    <i class="fas fa-bell text-orange-500"></i> Pending Approvals
                </h2>
                <p class="text-sm text-gray-500 mb-4">Bookings waiting for your response:</p>

                <div class="flex-1 overflow-y-auto max-h-[300px] custom-scrollbar pr-2 space-y-3">
                    @php $hasPending = false; @endphp
                    @foreach ($selected_room->bookings as $booking)
                    @if ($booking->status == 0)
                    @php $hasPending = true; @endphp
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-l-orange-400 border border-gray-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">{{ $booking->student->firstname_en }} {{ $booking->student->lastname_en }}</h4>
                            <div class="text-sm mt-1">
                                @if ($booking->date < \Carbon\Carbon::now()->toDateString())
                                    <span class="text-red-500 font-semibold"><i class="far fa-calendar-times mr-1"></i>{{ $booking->date }} (Past)</span>
                                    @else
                                    <span class="text-[#006664] font-semibold"><i class="far fa-calendar-check mr-1"></i>{{ $booking->date }}</span>
                                    @endif
                            </div>
                            <p class="text-sm text-gray-600 mt-1 line-clamp-2"><span class="font-semibold">Note:</span> {{ $booking->additional_requests }}</p>
                        </div>
                        <div class="flex space-x-2 shrink-0">
                            <form method="POST" action="{{ route('booking.approve', ['id' => $booking->id]) }}">
                                @csrf
                                <button type="submit" class="w-10 h-10 bg-green-500 text-white rounded-lg hover:bg-green-600 shadow-sm flex items-center justify-center transition" title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this booking?');" action="{{ route('admin.booking.delete', ['id' => $booking->id]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-10 h-10 bg-red-50 text-red-500 border border-red-200 rounded-lg hover:bg-red-500 hover:text-white shadow-sm flex items-center justify-center transition" title="Reject">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                    @endforeach

                    @if (!$hasPending)
                    <div class="flex flex-col items-center justify-center h-full text-gray-400 py-8">
                        <i class="fas fa-clipboard-check text-4xl mb-2 text-gray-300"></i>
                        <p>No pending bookings right now.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <hr class="my-10 border-gray-200">

        <div>
            <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-tasks text-[#006664]"></i> Manage All Bookings
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">View and update statuses for all historical and upcoming bookings.</p>
                </div>
                <div class="relative w-full md:w-72">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="tableSearch" class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg outline-none focus:bg-white focus:ring-2 focus:ring-[#006664] transition-all" placeholder="Search bookings...">
                </div>
            </div>

            <script>
                (function() {
                    const input = document.getElementById('tableSearch');
                    if (!input) return;
                    const getRows = () => Array.from(document.querySelectorAll('#bookingTable tbody tr:not(.no-data)'));
                    const normalize = (s) => (s || '').toString().toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '').trim();
                    const filter = () => {
                        const q = normalize(input.value);
                        getRows().forEach((row) => {
                            const hay = normalize(row.textContent || '');
                            row.style.display = (!q || hay.includes(q)) ? '' : 'none';
                        });
                    };
                    input.addEventListener('input', filter);
                })();
            </script>

            <div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-200">
                <table id="bookingTable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No.</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Student Name</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Requested On</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Event Date</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Activities</th>
                            <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Action / Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php $validBookingsCount = 0; @endphp
                        @forelse ($selected_room->bookings->sortByDesc('date') as $index => $booking)
                        @if ($booking->date <= \Carbon\Carbon::now()->subDays(-7)->toDateString() || $booking->date > \Carbon\Carbon::now()->toDateString())
                            @php $validBookingsCount++; @endphp
                            <tr class="hover:bg-teal-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">{{ $booking->student->firstname_en }} {{ $booking->student->lastname_en }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#006664]">{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="{{ $booking->additional_requests }}">{{ $booking->additional_requests }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                    <!-- ใส่ id ให้ฟอร์มเพื่อให้ JS เรียกใช้ง่ายๆ -->
                                    <form id="status-form-{{ $booking->id }}" action="{{ route('admin.booking.updateStatus', $booking->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')

                                        <!-- ซ่อนช่องสำหรับส่ง Method DELETE ไว้ เผื่อกรณีเลือก Cancel -->
                                        <input type="hidden" name="_method_field" id="method-{{ $booking->id }}" value="PATCH">

                                        <select name="status" onchange="handleStatusChange(this, '{{ $booking->id }}')"
                                            class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#006664] cursor-pointer
            {{ $booking->status === 0 ? 'bg-orange-50 text-orange-700' : '' }}
            {{ $booking->status === 1 ? 'bg-green-50 text-green-700' : '' }}
            {{ $booking->status === 2 ? 'bg-red-50 text-red-700' : '' }}">
                                            <option value="0" {{ $booking->status === 0 ? 'selected' : '' }}>🕒 Pending</option>
                                            <option value="1" {{ $booking->status === 1 ? 'selected' : '' }}>✅ Approved</option>
                                            <option value="2" {{ $booking->status === 2 ? 'selected' : '' }}>❌ Cancelled & Delete</option>
                                        </select>
                                    </form>
                                </td>

                                <script>
                                        function handleStatusChange(selectElement, bookingId) {
                                            // 1. ดึง Form โดยใช้ ID ที่ส่งมา
                                            const form = document.getElementById('status-form-' + bookingId);

                                            // 2. ดึง input ที่เก็บค่า Method (PATCH/DELETE)
                                            // ปกติ Laravel จะสร้าง <input type="hidden" name="_method" value="PATCH">
                                            const methodInput = form.querySelector('input[name="_method"]');

                                            if (selectElement.value === "2") {
                                                // --- กรณีเลือก Cancelled & Delete ---
                                                if (confirm('Are you sure you want to delete this booking?')) {

                                                    // แก้ไขตรงนี้: สร้าง URL โดยการนำ String มาต่อกัน 
                                                    // เพื่อหลีกเลี่ยง Error "Missing parameter" จาก Blade
                                                    const deleteUrl = "{{ url('admin/booking/delete') }}/" + bookingId;

                                                    form.action = deleteUrl; // เปลี่ยน URL ไปที่ Delete
                                                    methodInput.value = "DELETE"; // เปลี่ยน Method เป็น DELETE
                                                    form.submit(); // ส่งฟอร์ม
                                                } else {
                                                    // ถ้ากดยกเลิก ให้รีเซ็ตค่า Select กลับไปที่เดิม (เลือกโหลดหน้าใหม่เพื่อความง่าย)
                                                    location.reload();
                                                }
                                            } else {
                                                // --- กรณีเลือกสถานะอื่น (0 หรือ 1) ---
                                                // ตรวจสอบให้แน่ใจว่า Action และ Method กลับเป็นค่าเดิมสำหรับการ Update
                                                form.action = "{{ url('admin/booking/updateStatus') }}/" + bookingId;
                                                methodInput.value = "PATCH";
                                                form.submit();
                                            }
                                        }
                                </script>
                            </tr>
                            @endif
                            @empty
                            <tr class="no-data">
                                <td colspan="7" class="px-6 py-10 text-center text-gray-500 bg-gray-50/50">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-folder-open text-3xl mb-2 text-gray-300"></i>
                                        <p>No bookings found.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse

                            @if (isset($selected_room->bookings) && $selected_room->bookings->count() > 0 && $validBookingsCount === 0)
                            <tr class="no-data">
                                <td colspan="7" class="px-6 py-10 text-center text-gray-500 bg-gray-50/50">No recent bookings found within the active timeframe.</td>
                            </tr>
                            @endif
                    </tbody>
                </table>
            </div>
        </div>

        @else
        <div class="bg-blue-50 border-l-4 border-blue-400 p-6 rounded-r-xl mt-6">
            <div class="flex items-center gap-3">
                <i class="fas fa-info-circle text-blue-500 text-2xl"></i>
                <p class="text-lg text-blue-800 font-medium">You do not have an assigned lecture room. Please contact the administrator.</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
