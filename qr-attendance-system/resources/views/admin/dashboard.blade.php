@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-700 to-purple-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Admin Dashboard</h1>
                    <p class="text-purple-200 mt-2">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm text-purple-200">Last login</p>
                            <p class="font-medium">{{ now()->format('M d, Y H:i') }}</p>
                        </div>
                        <div class="h-10 w-10 bg-purple-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-shield text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg border border-purple-100 p-6 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center">
                    <div class="p-3 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Students</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalStudents ?? 0 }}</p>
                        <p class="text-xs text-green-500 mt-1">
                            <i class="fas fa-arrow-up mr-1"></i>Active
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg border border-purple-100 p-6 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center">
                    <div class="p-3 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow">
                        <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Lecturers</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalLecturers ?? 0 }}</p>
                        <p class="text-xs text-green-500 mt-1">
                            <i class="fas fa-check-circle mr-1"></i>Active
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg border border-purple-100 p-6 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center">
                    <div class="p-3 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl shadow">
                        <i class="fas fa-book-open text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Courses</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalCourses ?? 0 }}</p>
                        <p class="text-xs text-blue-500 mt-1">
                            <i class="fas fa-chart-line mr-1"></i>Running
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg border border-purple-100 p-6 transform hover:scale-105 transition-transform duration-300">
                <div class="flex items-center">
                    <div class="p-3 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl shadow">
                        <i class="fas fa-clipboard-check text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Attendances</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalAttendances ?? 0 }}</p>
                        <p class="text-xs text-purple-500 mt-1">
                            <i class="fas fa-history mr-1"></i>Today
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl shadow-xl p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="mb-4 md:mb-0">
                    <h2 class="text-2xl font-bold text-white">Quick Actions</h2>
                    <p class="text-purple-100">Manage your system with one click</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('admin.students') }}" class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 text-center hover:bg-opacity-30 transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-user-plus text-2xl text-white mb-2"></i>
                        <p class="text-white font-medium text-sm">Add Student</p>
                    </a>
                    <a href="{{ route('admin.lecturers') }}" class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 text-center hover:bg-opacity-30 transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-chalkboard-teacher text-2xl text-white mb-2"></i>
                        <p class="text-white font-medium text-sm">Add Lecturer</p>
                    </a>
                    <a href="{{ route('admin.courses') }}" class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 text-center hover:bg-opacity-30 transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-book-medical text-2xl text-white mb-2"></i>
                        <p class="text-white font-medium text-sm">Add Course</p>
                    </a>
                    <a href="{{ route('admin.reports.attendance') }}" class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-4 text-center hover:bg-opacity-30 transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-chart-bar text-2xl text-white mb-2"></i>
                        <p class="text-white font-medium text-sm">View Reports</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activities Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Recent Students -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-white">Recent Students</h2>
                        <a href="{{ route('admin.students') }}" class="text-purple-100 hover:text-white text-sm font-medium">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recentStudents->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentStudents as $student)
                            <div class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-purple-50 transition-colors duration-300">
                                <div class="h-12 w-12 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl flex items-center justify-center shadow">
                                    <i class="fas fa-user text-white text-lg"></i>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h4 class="font-semibold text-gray-800">{{ $student->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $student->email }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Joined</p>
                                    <p class="text-sm font-medium text-gray-700">{{ $student->created_at->format('M d') }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="inline-block p-4 bg-purple-100 rounded-full mb-4">
                                <i class="fas fa-users text-purple-600 text-3xl"></i>
                            </div>
                            <p class="text-gray-500">No students registered yet.</p>
                            <a href="{{ route('admin.students') }}" class="mt-4 inline-block px-4 py-2 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg font-medium hover:from-purple-600 hover:to-purple-700 transition-all duration-300">
                                Add First Student
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Courses -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-white">Recent Courses</h2>
                        <a href="{{ route('admin.courses') }}" class="text-indigo-100 hover:text-white text-sm font-medium">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recentCourses->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentCourses as $course)
                            <div class="p-4 border border-gray-200 rounded-xl hover:border-indigo-300 hover:bg-indigo-50 transition-all duration-300">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $course->name }}</h4>
                                        <p class="text-sm text-gray-600 mt-1">{{ $course->description ?? 'No description' }}</p>
                                        <div class="flex items-center mt-2">
                                            <div class="flex items-center text-sm text-gray-500">
                                                <i class="fas fa-user-tie mr-2 text-indigo-500"></i>
                                                {{ $course->lecturer->name ?? 'No Lecturer' }}
                                            </div>
                                            <div class="flex items-center text-sm text-gray-500 ml-4">
                                                <i class="fas fa-code mr-2 text-purple-500"></i>
                                                {{ $course->course_code ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 rounded-full text-xs font-semibold">
                                        Active
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="inline-block p-4 bg-indigo-100 rounded-full mb-4">
                                <i class="fas fa-book-open text-indigo-600 text-3xl"></i>
                            </div>
                            <p class="text-gray-500">No courses created yet.</p>
                            <a href="{{ route('admin.courses') }}" class="mt-4 inline-block px-4 py-2 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-lg font-medium hover:from-indigo-600 hover:to-indigo-700 transition-all duration-300">
                                Create First Course
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Attendances -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-teal-500 to-teal-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-white">Recent Attendance Records</h2>
                    <a href="{{ route('admin.reports.attendance') }}" class="text-teal-100 hover:text-white text-sm font-medium">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($recentAttendances->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-gray-500 text-sm border-b">
                                    <th class="pb-3 font-semibold">Student</th>
                                    <th class="pb-3 font-semibold">Course</th>
                                    <th class="pb-3 font-semibold">Date & Time</th>
                                    <th class="pb-3 font-semibold">Status</th>
                                    <th class="pb-3 font-semibold">Lecturer</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($recentAttendances as $attendance)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="py-4">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $attendance->student->name ?? 'Unknown' }}</p>
                                                <p class="text-sm text-gray-500">{{ $attendance->student->email ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <p class="font-medium text-gray-900">{{ $attendance->course->name ?? 'Unknown Course' }}</p>
                                        <p class="text-sm text-gray-500">{{ $attendance->course->course_code ?? 'N/A' }}</p>
                                    </td>
                                    <td class="py-4">
                                        <p class="text-gray-900">{{ $attendance->created_at->format('M d, Y') }}</p>
                                        <p class="text-sm text-gray-500">{{ $attendance->created_at->format('H:i A') }}</p>
                                    </td>
                                    <td class="py-4">
                                        <span class="px-3 py-1 bg-gradient-to-r from-green-100 to-green-200 text-green-800 rounded-full text-xs font-semibold inline-flex items-center">
                                            <i class="fas fa-check-circle mr-1"></i> Present
                                        </span>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-2">
                                                <i class="fas fa-chalkboard-teacher text-white text-xs"></i>
                                            </div>
                                            <span class="text-gray-700">{{ $attendance->course->lecturer->name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="inline-block p-6 bg-gradient-to-br from-teal-100 to-teal-200 rounded-2xl mb-6">
                            <i class="fas fa-clipboard-list text-teal-600 text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">No Attendance Records</h3>
                        <p class="text-gray-600 mb-6">Start tracking attendance by creating courses and sessions.</p>
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('admin.courses') }}" class="px-6 py-3 bg-gradient-to-r from-teal-500 to-teal-600 text-white rounded-xl font-medium hover:from-teal-600 hover:to-teal-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-plus mr-2"></i> Create Course
                            </a>
                            <a href="{{ route('admin.reports.attendance') }}" class="px-6 py-3 bg-white border border-teal-200 text-teal-600 rounded-xl font-medium hover:bg-teal-50 transition-all duration-300">
                                View Reports
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- System Status -->
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-2xl shadow-xl p-8 text-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="mb-6 md:mb-0">
                    <h2 class="text-2xl font-bold mb-2">System Status</h2>
                    <p class="text-gray-300">All systems are running smoothly</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-1">{{ $totalStudents ?? 0 }}</div>
                        <div class="text-sm text-gray-300">Students Online</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-1">{{ $totalLecturers ?? 0 }}</div>
                        <div class="text-sm text-gray-300">Active Lecturers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-1">{{ $totalCourses ?? 0 }}</div>
                        <div class="text-sm text-gray-300">Running Courses</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-1">100%</div>
                        <div class="text-sm text-gray-300">System Uptime</div>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="h-3 w-3 bg-green-500 rounded-full mr-3 animate-pulse"></div>
                        <span class="text-green-400 font-medium">System is operational</span>
                    </div>
                    <div class="text-sm text-gray-400">
                        Last updated: {{ now()->format('H:i:s') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Font Awesome if not already included -->
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    .backdrop-blur-sm {
        backdrop-filter: blur(8px);
    }
    
    .transform {
        transition-property: transform;
    }
    
    .transition-all {
        transition-property: all;
    }
    
    .duration-200 {
        transition-duration: 200ms;
    }
    
    .duration-300 {
        transition-duration: 300ms;
    }
</style>
@endpush
@endsection