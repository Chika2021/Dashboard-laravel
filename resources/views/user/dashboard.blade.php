@extends('layout.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Logout Button -->
<div class="flex justify-end mb-6">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
            Logout
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card: Total Projects -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-medium text-gray-500">Total Projects</h3>
            <span class="text-green-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
            </span>
        </div>
        <p class="mt-4 text-2xl font-semibold">24</p>
        <p class="text-xs text-gray-500">+12% from last month</p>
    </div>

    <!-- Card: Tasks Completed -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-medium text-gray-500">Tasks Completed</h3>
            <span class="text-blue-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke-width="2"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6v6l4 2"/>
                </svg>
            </span>
        </div>
        <p class="mt-4 text-2xl font-semibold">134</p>
        <p class="text-xs text-gray-500">+5% from last week</p>
    </div>

    <!-- Card: Team Members -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-medium text-gray-500">Team Members</h3>
            <span class="text-purple-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6m-6 0a4 4 0 01-3-3.87M9 20a4 4 0 01-4-4m6-6h6m0 0a4 4 0 010 8m0-8a4 4 0 00-8 0"/>
                </svg>
            </span>
        </div>
        <p class="mt-4 text-2xl font-semibold">12</p>
        <p class="text-xs text-gray-500">Stable</p>
    </div>

    <!-- Card: Revenue -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-medium text-gray-500">Revenue</h3>
            <span class="text-indigo-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 1.343-3 3h6c0-1.657-1.343-3-3-3zM12 16c1.657 0 3-1.343 3-3H9c0 1.657 1.343 3 3 3z"/>
                </svg>
            </span>
        </div>
        <p class="mt-4 text-2xl font-semibold">$4,560</p>
        <p class="text-xs text-gray-500">+18% from last month</p>
    </div>
</div>

<!-- Charts & Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Placeholder for Chart -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold mb-4">Activity Overview</h3>
        <div class="h-64 flex items-center justify-center text-gray-400 border-2 border-dashed rounded-lg">
            Chart Placeholder
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
        <ul class="space-y-4">
            <li class="flex items-start">
                <span class="w-2.5 h-2.5 bg-green-500 rounded-full mt-2"></span>
                <p class="ml-3 text-sm text-gray-700">
                    Project <span class="font-medium">Alpha</span> completed successfully.
                </p>
            </li>
            <li class="flex items-start">
                <span class="w-2.5 h-2.5 bg-blue-500 rounded-full mt-2"></span>
                <p class="ml-3 text-sm text-gray-700">
                    <span class="font-medium">Jane Doe</span> joined the team.
                </p>
            </li>
            <li class="flex items-start">
                <span class="w-2.5 h-2.5 bg-yellow-500 rounded-full mt-2"></span>
                <p class="ml-3 text-sm text-gray-700">
                    5 tasks are pending review.
                </p>
            </li>
        </ul>
    </div>
</div>
@endsection
