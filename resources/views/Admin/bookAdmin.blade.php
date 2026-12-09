@extends('layouts.components')
@section('title', 'Booking(Admin)')
@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-md rounded-lg p-6">
        <h1 class="text-3xl font-bold mb-6">Booking Management (Admin)</h1>
        <input type="input" id="searchInput" placeholder="Search bookings..."
            class="border border-gray-300 rounded-md p-2 mb-4 w-full">
        <script>
            document.getElementById('searchInput').addEventListener('input', function () {
                const filter = this.value.toLowerCase();
                const rows = document.querySelectorAll('table tbody tr');

                rows.forEach(row => {
                    const cells = row.getElementsByTagName('td');
                    let match = false;

                    for (let i = 0; i < cells.length; i++) {
                        if (cells[i].innerText.toLowerCase().includes(filter)) {
                            match = true;
                            break;
                        }
                    }

                    row.style.display = match ? '' : 'none';
                });
            });
        </script>
        <div class="space-x-4">
            <div class="flex justify-between">
                <table class="table-auto w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-teal-700 text-white text-center">
                            <th class="border border-gray-300 px-4 py-2">ID</th>
                            <th class="border border-gray-300 px-4 py-2">User Name</th>
                            <th class="border border-gray-300 px-4 py-2">Room</th>
                            <th class="border border-gray-300 px-4 py-2">Booking Date</th>
                            <th class="border border-gray-300 px-4 py-2">Event Date</th>
                            <th class="border border-gray-300 px-4 py-2">Activities</th>
                            <th class="border border-gray-300 px-4 py-2">Status</th>
                            <th class="border border-gray-300 px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $index => $booking)
                            <tr class="text-center hover:bg-green-100 even:bg-gray-100">
                                <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $booking->full_name }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $booking->room->teacher_name }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $booking->created_at }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $booking->date }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $booking->additional_requests }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    @if ($booking->status === 1)
                                        <form action="{{ route('admin.booking.updateStatus', $booking->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="2">
                                            <button class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded cursor-pointer">Approved</button>
                                        </form>
                                    @elseif ($booking->status === 0)
                                        <form action="{{ route('admin.booking.updateStatus', $booking->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="1">
                                            <button class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded cursor-pointer">Pending</button>
                                        </form>
                                    @elseif ($booking->status === 2)
                                        <form action="{{ route('admin.booking.updateStatus', $booking->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="0">
                                            <button class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded cursor-pointer">Cancelled</button>
                                        </form>
                                    @endif
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <form method="POST" action="{{ route('admin.booking.delete', $booking->id) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded cursor-pointer" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="border border-gray-300 px-4 py-2 text-center">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection