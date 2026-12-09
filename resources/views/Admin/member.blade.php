@extends('layouts.components')
@section('title', 'Member(Admin)')
@section('content')
<div class="container mx-auto p-5 min-h-screen">
    <div class="bg-white rounded-lg shadow-lg p-5 max-w-7xl mx-auto">
        <h2 class="text-2xl font-bold mb-5">Register Member</h2>
        <form action="{{ route('admin.member.search') }}" method="GET" class="mb-5">
            <input type="text" name="search" placeholder="StudentID" value="{{ request('search') }}" class="p-2 border border-gray-300 rounded-md text-lg">
            <button type="submit" class="bg-teal-700 text-white px-4 py-2 rounded-md hover:bg-teal-800 transition">Search<i class="fas fa-search ml-2"></i></button>
        </form>
        <form action="{{ route('admin.member.reset') }}" method="POST" class="mb-5">
            @csrf
            <button type="submit" class="bg-teal-700 text-white px-4 py-2 rounded-md hover:bg-teal-800 transition">Reset<i class="fas fa-sync ml-2"></i></button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-teal-700 text-white">
                        <th class="border border-gray-300 p-2 text-center">Member ID</th>
                        <th class="border border-gray-300 p-2 text-center">Student ID</th>
                        <th class="border border-gray-300 p-2 text-center">Full Name</th>
                        <th class="border border-gray-300 p-2 text-center">Position</th>
                        <th class="border border-gray-300 p-2 text-center">Phone</th>
                        <th class="border border-gray-300 p-2 text-center">All Answer</th>
                        <th class="border border-gray-300 p-2 text-center">Status</th>
                        <th class="border border-gray-300 p-2 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $index => $member)
                    <tr class="{{ $loop->odd ? 'bg-gray-100' : 'bg-white' }} hover:bg-green-100">
                        <td class="border border-gray-300 p-2 text-left">{{ $index + 1 }}</td>
                        <td class="border border-gray-300 p-2 text-left">{{ $member->student->studentcode }}</td>
                        <td class="border border-gray-300 p-2 text-left">{{ $member->student->prifix_en }} {{ $member->student->firstname_en }} {{ $member->student->lastname_en }}</td>
                        <td class="border border-gray-300 p-2 text-left">{{ $member->position }}</td>
                        <td class="border border-gray-300 p-2 text-left">{{ $member->student->mobile }}</td>
                        <td class="border border-gray-300 p-2 text-center">
                            <form action="{{ route('admin.member.updateStatus', $member->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="p-2 border border-gray-300 rounded-md text-lg">
                                    <option value="pending" {{ $member->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $member->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ $member->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </form>
                        </td>
                        <td class="border border-gray-300 p-2 text-center">
                            <a href="{{ route('admin.member.answer.view', ['id' => $member->id]) }}" class="text-teal-700 font-bold hover:underline">View Answers<i class="fas fa-eye ml-2"></i></a>
                        </td>
                        <td class="border border-gray-300 p-2 text-center">
                            <form action="{{ route('admin.member.delete', $member->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this member?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">Delete<i class="fas fa-trash ml-2"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="border border-gray-300 p-2 text-center text-red-500"><i class="fas fa-exclamation-circle"></i> No members found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
