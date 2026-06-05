@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6 text-white">Project Details</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Project Header -->
            <div class="bg-gray-900 rounded-lg shadow p-6 mb-6 border border-gray-800">
                <h2 class="text-2xl font-bold mb-2 text-white">Web Development Project</h2>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-gray-400">Posted by:</span>
                        <span class="font-semibold text-gray-100">TechHub Solutions</span>
                    </div>
                    <span class="text-xl font-bold text-green-400">$500 - $1000</span>
                </div>
                <div class="flex gap-2 mb-4">
                    <span class="bg-yellow-900 text-yellow-300 px-3 py-1 rounded-full text-sm font-semibold">Intermediate</span>
                    <span class="bg-blue-900 text-blue-300 px-3 py-1 rounded-full text-sm font-semibold">Fixed Price</span>
                </div>
                <p class="text-gray-400">Posted 2 days ago</p>
            </div>

            <!-- Project Description -->
            <div class="bg-gray-900 rounded-lg shadow p-6 mb-6 border border-gray-800">
                <h3 class="text-xl font-bold mb-4 text-white">Project Description</h3>
                <p class="text-gray-300 mb-4">
                    We are looking for an experienced web developer to build a responsive website for our e-commerce business. 
                    The project involves creating a modern, user-friendly interface using latest web technologies.
                </p>
                <p class="text-gray-300 mb-4">
                    Key requirements include:
                </p>
                <ul class="list-disc list-inside text-gray-300 space-y-2 mb-4">
                    <li>Responsive design for all devices</li>
                    <li>Integration with payment gateway</li>
                    <li>Product management system</li>
                    <li>User authentication and profiles</li>
                    <li>Admin dashboard</li>
                    <li>SEO optimization</li>
                </ul>
                <p class="text-gray-300">
                    This is a long-term project with potential for ongoing maintenance and feature development.
                </p>
            </div>

            <!-- Required Skills -->
            <div class="bg-gray-900 rounded-lg shadow p-6 mb-6 border border-gray-800">
                <h3 class="text-xl font-bold mb-4 text-white">Required Skills</h3>
                <div class="flex flex-wrap gap-2">
                    <span class="bg-blue-900 text-blue-300 px-4 py-2 rounded-full text-sm font-semibold">PHP</span>
                    <span class="bg-blue-900 text-blue-300 px-4 py-2 rounded-full text-sm font-semibold">Laravel</span>
                    <span class="bg-blue-900 text-blue-300 px-4 py-2 rounded-full text-sm font-semibold">React</span>
                    <span class="bg-blue-900 text-blue-300 px-4 py-2 rounded-full text-sm font-semibold">MySQL</span>
                    <span class="bg-blue-900 text-blue-300 px-4 py-2 rounded-full text-sm font-semibold">CSS</span>
                    <span class="bg-blue-900 text-blue-300 px-4 py-2 rounded-full text-sm font-semibold">JavaScript</span>
                </div>
            </div>

            <!-- Project Timeline -->
            <div class="bg-gray-900 rounded-lg shadow p-6 mb-6 border border-gray-800">
                <h3 class="text-xl font-bold mb-4 text-white">Project Timeline</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm font-semibold text-gray-400">Duration</p>
                        <p class="text-gray-100">2-3 months</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-400">Start Date</p>
                        <p class="text-gray-100">Immediate</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-400">Deadline</p>
                        <p class="text-gray-100">May 30, 2026</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Client Info -->
            <div class="bg-gray-900 rounded-lg shadow p-6 mb-6 border border-gray-800">
                <h3 class="text-lg font-bold mb-4 text-white">Client Information</h3>
                <div class="mb-4">
                    <div class="w-16 h-16 bg-gray-700 rounded-full mb-3"></div>
                    <h4 class="font-semibold text-gray-100">TechHub Solutions</h4>
                    <p class="text-sm text-gray-400">USA</p>
                </div>
                <div class="space-y-2 mb-4 text-sm">
                    <div>
                        <span class="text-gray-400">Member since:</span>
                        <span class="font-semibold text-gray-100">2020</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Projects posted:</span>
                        <span class="font-semibold text-gray-100">45</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Hire rate:</span>
                        <span class="font-semibold text-gray-100">95%</span>
                    </div>
                </div>
                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-2">
                    Contact Client
                </button>
            </div>

            <!-- Action Buttons -->
            <div class="bg-gray-900 rounded-lg shadow p-6 mb-6 border border-gray-800">
                <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded mb-3 text-lg">
                    Send Proposal
                </button>
                <button class="w-full bg-gray-800 hover:bg-gray-700 text-gray-100 font-bold py-2 px-4 rounded border border-gray-700">
                    Save for Later
                </button>
            </div>

            <!-- Project Stats -->
            <div class="bg-gray-900 rounded-lg shadow p-6 border border-gray-800">
                <h3 class="text-lg font-bold mb-4 text-white">Project Stats</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-gray-400">Proposals:</span>
                        <span class="font-semibold text-gray-100">12</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Proposals in last 24 hours:</span>
                        <span class="font-semibold text-gray-100">3</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Average bid:</span>
                        <span class="font-semibold text-gray-100">$750</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
