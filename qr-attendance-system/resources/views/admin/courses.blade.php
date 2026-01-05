@extends('layouts.app')

@section('title', 'Manage Courses')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Manage Courses</h1>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- Add Course Form -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Course</h2>
    <form action="{{ route('admin.courses.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Course Code</label>
                <input type="text" name="course_code" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Course Name</label>
                <input type="text" name="course_name" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <input type="text" name="description" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Lecturer</label>
                <select name="lecturer_id" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Select Lecturer</option>
                    @foreach($lecturers as $lecturer)
                        <option value="{{ $lecturer->id }}">{{ $lecturer->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">Add Course</button>
        </div>
    </form>
</div>

<!-- Courses List -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b">
        <h2 class="text-xl font-bold text-gray-800">All Courses</h2>
    </div>
    <div class="p-6">
        @if($courses->count() > 0)
            <div class="space-y-4">
                @foreach($courses as $course)
                <div class="border rounded-lg p-4">
                    <h3 class="font-bold text-lg text-gray-800">{{ $course->name }}</h3>
                    <p class="text-gray-600">Code: {{ $course->course_code }}</p>
                    <p class="text-gray-600">{{ $course->description }}</p>
                    <p class="text-sm text-gray-500">Lecturer: {{ $course->lecturer->name ?? 'Unknown' }}</p>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">No courses found.</p>
        @endif
    </div>
</div>
@endsection