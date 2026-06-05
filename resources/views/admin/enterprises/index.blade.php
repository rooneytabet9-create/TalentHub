@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-white">Enterprises</h1>
    </div>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#3b82f6',
                    background: '#1f2937',
                    color: '#fff'
                });
            });
        </script>
    @endif

    <div class="overflow-x-auto bg-gray-900 rounded-lg shadow border border-gray-800">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-800 border-b border-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300">Industry</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-300">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enterprises as $enterprise)
                    <tr class="border-b border-gray-800 hover:bg-gray-800">
                        <td class="px-6 py-3 text-sm text-gray-100">{{ $enterprise->name }}</td>
                        <td class="px-6 py-3 text-sm text-gray-100">{{ $enterprise->email }}</td>
                        <td class="px-6 py-3 text-sm text-gray-100">{{ $enterprise->industry ?? 'N/A' }}</td>
                        <td class="px-6 py-3 text-sm">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($enterprise->status === 'active') bg-green-100 text-green-800
                                @elseif($enterprise->status === 'inactive') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($enterprise->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-sm text-gray-900">{{ $enterprise->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                            No enterprises found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $enterprises->links() }}
    </div>
</div>
@endsection
