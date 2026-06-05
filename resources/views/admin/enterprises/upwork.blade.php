@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6 text-white">Upwork</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Summary Cards -->
        <div class="bg-gray-900 rounded-lg shadow p-6 border border-gray-800">
            <h3 class="text-lg font-semibold text-gray-300 mb-2">Active Projects</h3>
            <p class="text-4xl font-bold text-blue-400">0</p>
        </div>

        <div class="bg-gray-900 rounded-lg shadow p-6 border border-gray-800">
            <h3 class="text-lg font-semibold text-gray-300 mb-2">Completed Jobs</h3>
            <p class="text-4xl font-bold text-green-400">0</p>
        </div>

        <div class="bg-gray-900 rounded-lg shadow p-6 border border-gray-800">
            <h3 class="text-lg font-semibold text-gray-300 mb-2">Total Earnings</h3>
            <p class="text-4xl font-bold text-purple-400">$0</p>
        </div>
    </div>

    <!-- Browse Jobs Section -->
    <div class="bg-gray-900 rounded-lg shadow p-6 mb-8 border border-gray-800">
        <h2 class="text-2xl font-bold mb-4 text-white">Browse Available Jobs</h2>

        <div class="mb-4 flex gap-4">
            <input type="text" placeholder="Search jobs..." class="flex-1 px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">Search</button>
        </div>

        <!-- Jobs List -->
        <div class="space-y-4">
            <div class="border border-gray-700 rounded-lg p-4 hover:shadow-lg hover:border-gray-600 transition bg-gray-800">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-lg font-semibold text-white">Web Development Project</h3>
                    <span class="bg-green-900 text-green-300 px-3 py-1 rounded text-sm font-semibold">$500 - $1000</span>
                </div>
                <p class="text-gray-400 mb-3">Looking for an experienced web developer to build a responsive website for our e-commerce business.</p>
                <div class="flex justify-between items-center">
                    <div class="space-x-2">
                        <span class="bg-blue-900 text-blue-300 px-2 py-1 rounded text-xs">PHP</span>
                        <span class="bg-blue-900 text-blue-300 px-2 py-1 rounded text-xs">Laravel</span>
                        <span class="bg-blue-900 text-blue-300 px-2 py-1 rounded text-xs">React</span>
                    </div>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-4 rounded text-sm">View Details</button>
                </div>
            </div>

            <div class="border border-gray-700 rounded-lg p-4 hover:shadow-lg hover:border-gray-600 transition bg-gray-800">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-lg font-semibold text-white">Mobile App Development</h3>
                    <span class="bg-green-900 text-green-300 px-3 py-1 rounded text-sm font-semibold">$2000 - $5000</span>
                </div>
                <p class="text-gray-400 mb-3">Create a mobile app for iOS and Android with real-time chat and notifications feature.</p>
                <div class="flex justify-between items-center">
                    <div class="space-x-2">
                        <span class="bg-blue-900 text-blue-300 px-2 py-1 rounded text-xs">React Native</span>
                        <span class="bg-blue-900 text-blue-300 px-2 py-1 rounded text-xs">Firebase</span>
                    </div>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-4 rounded text-sm">View Details</button>
                </div>
            </div>

            <div class="border border-gray-700 rounded-lg p-4 hover:shadow-lg hover:border-gray-600 transition bg-gray-800">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-lg font-semibold text-white">UI/UX Design</h3>
                    <span class="bg-green-900 text-green-300 px-3 py-1 rounded text-sm font-semibold">$300 - $800</span>
                </div>
                <p class="text-gray-400 mb-3">Design modern and user-friendly interfaces for our SaaS platform.</p>
                <div class="flex justify-between items-center">
                    <div class="space-x-2">
                        <span class="bg-blue-900 text-blue-300 px-2 py-1 rounded text-xs">Figma</span>
                        <span class="bg-blue-900 text-blue-300 px-2 py-1 rounded text-xs">UI Design</span>
                    </div>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-4 rounded text-sm">View Details</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
