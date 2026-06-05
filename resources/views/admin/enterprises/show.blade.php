@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <a href="{{ route('admin.enterprises.index') }}" class="text-blue-400 hover:text-blue-300">← Back to Enterprises</a>
    </div>

    <div class="bg-gray-900 rounded-lg shadow p-6 border border-gray-800">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-white">{{ $enterprise->name }}</h1>
            <div class="space-x-2">
                <a href="{{ route('admin.enterprises.edit', $enterprise) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <button type="button" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="handleDelete('{{ route('admin.enterprises.destroy', $enterprise) }}', '{{ $enterprise->name }}')">
                    Delete
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <!-- Logo -->
            @if ($enterprise->logo)
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                    <img src="{{ asset('storage/' . $enterprise->logo) }}" alt="{{ $enterprise->name }}" class="h-32 w-32 object-cover rounded">
                </div>
            @endif

            <!-- Status -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-2">Status</label>
                <span class="px-3 py-1 rounded text-sm font-semibold
                    @if($enterprise->status === 'active') bg-green-100 text-green-800
                    @elseif($enterprise->status === 'inactive') bg-yellow-100 text-yellow-800
                    @else bg-red-100 text-red-800
                    @endif">
                    {{ ucfirst($enterprise->status) }}
                </span>
            </div>

            <!-- Name -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                <p class="text-gray-100">{{ $enterprise->name }}</p>
            </div>

            <!-- Email -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                <p class="text-gray-100">{{ $enterprise->email }}</p>
            </div>

            <!-- Phone -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Phone</label>
                <p class="text-gray-100">{{ $enterprise->phone ?? 'N/A' }}</p>
            </div>

            <!-- Website -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Website</label>
                <p class="text-gray-100">
                    @if ($enterprise->website)
                        <a href="{{ $enterprise->website }}" target="_blank" class="text-blue-400 hover:text-blue-300">{{ $enterprise->website }}</a>
                    @else
                        N/A
                    @endif
                </p>
            </div>

            <!-- Industry -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Industry</label>
                <p class="text-gray-100">{{ $enterprise->industry ?? 'N/A' }}</p>
            </div>

            <!-- Company Size -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Company Size</label>
                <p class="text-gray-100">{{ $enterprise->company_size ?? 'N/A' }}</p>
            </div>

            <!-- Address -->
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-1">Address</label>
                <p class="text-gray-100">{{ $enterprise->address ?? 'N/A' }}</p>
            </div>

            <!-- City, State, Country -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">City</label>
                <p class="text-gray-100">{{ $enterprise->city ?? 'N/A' }}</p>
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">State</label>
                <p class="text-gray-100">{{ $enterprise->state ?? 'N/A' }}</p>
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Country</label>
                <p class="text-gray-100">{{ $enterprise->country ?? 'N/A' }}</p>
            </div>

            <!-- Description -->
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                <p class="text-gray-100">{{ $enterprise->description ?? 'N/A' }}</p>
            </div>

            <!-- Created At -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Created</label>
                <p class="text-gray-100">{{ $enterprise->created_at->format('M d, Y H:i') }}</p>
            </div>

            <!-- Updated At -->
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-medium text-gray-300 mb-1">Last Updated</label>
                <p class="text-gray-100">{{ $enterprise->updated_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function handleDelete(url, enterpriseName) {
        Swal.fire({
            icon: 'warning',
            title: 'Delete Enterprise?',
            text: `Are you sure you want to delete "${enterpriseName}"? This action cannot be undone.`,
            showCancelButton: true,
            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            background: '#1f2937',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endpush
