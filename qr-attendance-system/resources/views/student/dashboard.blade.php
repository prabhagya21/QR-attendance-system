@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Student Dashboard</h1>
    <p class="text-gray-600">Welcome, {{ auth()->user()->name }}!</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fas fa-book text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Courses</p>
                <p class="text-2xl font-bold">{{ $courses->count() }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fas fa-calendar-check text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Attendance</p>
                <p class="text-2xl font-bold">{{ $totalAttendance ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                <i class="fas fa-chart-line text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Attendance Rate</p>
                <p class="text-2xl font-bold">{{ $attendanceRate ?? 0 }}%</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                <i class="fas fa-qrcode text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Active Sessions</p>
                <p class="text-2xl font-bold">{{ $activeSessions->count() ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Courses Section -->
<div class="bg-white rounded-lg shadow mb-8">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-800">My Courses</h2>
    </div>
    <div class="p-6">
        @if($courses->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($courses as $course)
            <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                <h3 class="font-bold text-lg text-gray-800">{{ $course->course_name }}</h3>
                <p class="text-sm text-gray-600 mb-2">{{ $course->course_code }}</p>
                <p class="text-sm text-gray-500">{{ Str::limit($course->description, 100) }}</p>
                <div class="mt-3">
                    <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full">
                        {{ $course->lecturer->name ?? 'No Lecturer' }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-book text-4xl mb-3"></i>
            <p>No courses enrolled yet.</p>
        </div>
        @endif
    </div>
</div>

<!-- Recent Attendance Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Attendance -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-800">Recent Attendance</h2>
        </div>
        <div class="p-6">
            @if(isset($recentAttendance) && $recentAttendance->count() > 0)
            <div class="space-y-4">
                @foreach($recentAttendance as $attendance)
                <div class="flex items-center justify-between p-3 border rounded-lg">
                    <div>
                        <p class="font-medium">Session Attendance</p>
                        <p class="text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($attendance->scanned_at)
                                ->setTimezone('Asia/Colombo')
                                ->format('M d, Y h:i A') }}
                        </p>
                    </div>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                        Scanned
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-clipboard-list text-4xl mb-3"></i>
                <p>No attendance records yet.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Active Sessions -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-800">Active Sessions</h2>
        </div>
        <div class="p-6">
            @if($activeSessions->count() > 0)
            <div class="space-y-4">
                @foreach($activeSessions as $session)
                <div class="p-4 border rounded-lg bg-blue-50">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-bold text-gray-800">{{ $session->course->course_name }}</h3>
                        <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full">
                            Active
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">
                        {{ $session->course->course_code }}
                    </p>
                    <div class="flex text-sm text-gray-500">
                        <span class="mr-4">
                            <i class="far fa-clock mr-1"></i>
                            Ends: {{ $session->end_time->format('h:i A') }}
                        </span>
                        <span>
                            <i class="fas fa-hourglass-half mr-1"></i>
                            {{ $session->duration_minutes }} min
                        </span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('student.scan') }}" 
                           class="inline-flex items-center text-sm bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-qrcode mr-2"></i>
                            Scan QR Code
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-qrcode text-4xl mb-3"></i>
                <p>No active sessions available.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h2>
    <div class="flex flex-wrap gap-4">
        <a href="{{ route('student.scan') }}" class="bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 flex items-center">
            <i class="fas fa-qrcode mr-2"></i> Scan QR Code
        </a>
        <a href="{{ route('student.courses') }}" class="bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 flex items-center">
            <i class="fas fa-book mr-2"></i> View Courses
        </a>
        <a href="{{ route('student.attendance.records') }}" class="bg-purple-600 text-white px-4 py-3 rounded-lg hover:bg-purple-700 flex items-center">
            <i class="fas fa-clipboard-list mr-2"></i> Attendance Records
        </a>
    </div>
</div>
@endsection
