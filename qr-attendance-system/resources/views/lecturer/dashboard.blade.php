@extends('layouts.app')

@section('title', 'Lecturer Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Lecturer Dashboard</h1>
    <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-lg">
                <i class="fas fa-book text-blue-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-500 text-sm">My Courses</h2>
                <p class="text-2xl font-bold text-gray-800">{{ $courses->count() }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-lg">
                <i class="fas fa-qrcode text-green-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-500 text-sm">Total Sessions</h2>
                <p class="text-2xl font-bold text-gray-800">{{ $totalSessions }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-lg">
                <i class="fas fa-users text-purple-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-500 text-sm">Total Students</h2>
                <p class="text-2xl font-bold text-gray-800">{{ $totalStudents }}</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-xl font-bold mb-4">My Courses</h3>
    
    @if($courses->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($courses as $course)
        <div class="border rounded-lg p-4 hover:shadow-md transition">
            <h4 class="font-bold text-lg mb-2">{{ $course->course_code }}</h4>
            <p class="text-gray-600 mb-3">{{ $course->course_name }}</p>
            <div class="flex justify-between items-center text-sm text-gray-500 mb-3">
                <span>{{ $course->students_count }} students</span>
                <span>{{ $course->sessions_count }} sessions</span>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('lecturer.sessions.create', $course) }}" 
                   class="flex-1 bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700 text-sm">
                    Start Session
                </a>
                <a href="{{ route('lecturer.reports.attendance') }}?course={{ $course->id }}"
                   class="flex-1 bg-green-600 text-white text-center py-2 rounded hover:bg-green-700 text-sm">
                    Reports
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-8 text-gray-500">
        <i class="fas fa-book text-4xl mb-3"></i>
        <p>No courses assigned to you yet.</p>
        <p class="text-sm">Please contact admin to get assigned to courses.</p>
    </div>
    @endif
</div>


     <script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
</div>
@endsection