@extends('layouts.app')

@section('title', 'Manage Students')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Manage Students</h1>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- Add Student Form -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Student</h2>
    <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text" name="name" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">Add Student</button>
        </div>
    </form>
</div>

<!-- Students List -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">All Students</h2>
    </div>
    <div class="p-6">
        @if($students->count() > 0)
            <div class="space-y-4">
                @foreach($students as $student)
                <div class="border rounded-lg p-4">
                    <h3 class="font-bold text-lg text-gray-800">{{ $student->name }}</h3>
                    <p class="text-gray-600">{{ $student->email }}</p>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No students found.</p>
        @endif
    </div>
</div>
@endsection