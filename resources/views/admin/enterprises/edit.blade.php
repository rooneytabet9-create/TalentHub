@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <a href="{{ route('admin.enterprises.index') }}" class="text-blue-400 hover:text-blue-300">← Back to Enterprises</a>
    </div>

    <div class="bg-gray-900 rounded-lg shadow p-6 border border-gray-800">
        <h1 class="text-3xl font-bold mb-6 text-white">Edit Enterprise</h1>

        @if ($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    let errorMessages = '';
                    @foreach ($errors->all() as $error)
                        errorMessages += '{{ $error }}<br>';
                    @endforeach
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        html: errorMessages,
                        confirmButtonColor: '#3b82f6',
                        background: '#1f2937',
                        color: '#fff'
                    });
                });
            </script>
        @endif

        <form method="POST" action="{{ route('admin.enterprises.update', $enterprise) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-6">
                <!-- Name -->
                <div class="col-span-2 md:col-span-1">
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Enterprise Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $enterprise->name) }}" required
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Email -->
                <div class="col-span-2 md:col-span-1">
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $enterprise->email) }}" required
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Phone -->
                <div class="col-span-2 md:col-span-1">
                    <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $enterprise->phone) }}"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Website -->
                <div class="col-span-2 md:col-span-1">
                    <label for="website" class="block text-sm font-medium text-gray-300 mb-2">Website</label>
                    <input type="url" name="website" id="website" value="{{ old('website', $enterprise->website) }}"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Industry -->
                <div class="col-span-2 md:col-span-1">
                    <label for="industry" class="block text-sm font-medium text-gray-300 mb-2">Industry</label>
                    <input type="text" name="industry" id="industry" value="{{ old('industry', $enterprise->industry) }}"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Company Size -->
                <div class="col-span-2 md:col-span-1">
                    <label for="company_size" class="block text-sm font-medium text-gray-300 mb-2">Company Size</label>
                    <select name="company_size" id="company_size"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Size</option>
                        <option value="1-10" @if(old('company_size', $enterprise->company_size) === '1-10') selected @endif>1-10</option>
                        <option value="11-50" @if(old('company_size', $enterprise->company_size) === '11-50') selected @endif>11-50</option>
                        <option value="51-200" @if(old('company_size', $enterprise->company_size) === '51-200') selected @endif>51-200</option>
                        <option value="201-500" @if(old('company_size', $enterprise->company_size) === '201-500') selected @endif>201-500</option>
                        <option value="500+" @if(old('company_size', $enterprise->company_size) === '500+') selected @endif>500+</option>
                    </select>
                </div>

                <!-- Address -->
                <div class="col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-300 mb-2">Address</label>
                    <input type="text" name="address" id="address" value="{{ old('address', $enterprise->address) }}"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- City -->
                <div class="col-span-2 md:col-span-1">
                    <label for="city" class="block text-sm font-medium text-gray-300 mb-2">City</label>
                    <input type="text" name="city" id="city" value="{{ old('city', $enterprise->city) }}"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- State -->
                <div class="col-span-2 md:col-span-1">
                    <label for="state" class="block text-sm font-medium text-gray-300 mb-2">State</label>
                    <input type="text" name="state" id="state" value="{{ old('state', $enterprise->state) }}"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Country -->
                <div class="col-span-2 md:col-span-1">
                    <label for="country" class="block text-sm font-medium text-gray-300 mb-2">Country</label>
                    <input type="text" name="country" id="country" value="{{ old('country', $enterprise->country) }}"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Logo -->
                <div class="col-span-2 md:col-span-1">
                    <label for="logo" class="block text-sm font-medium text-gray-300 mb-2">Logo</label>
                    @if ($enterprise->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $enterprise->logo) }}" alt="{{ $enterprise->name }}" class="h-20 w-20 object-cover rounded border border-gray-700">
                        </div>
                    @endif
                    <input type="file" name="logo" id="logo" accept="image/*"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Status -->
                <div class="col-span-2 md:col-span-1">
                    <label for="status" class="block text-sm font-medium text-gray-300 mb-2">Status *</label>
                    <select name="status" id="status" required
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="active" @if(old('status', $enterprise->status) === 'active') selected @endif>Active</option>
                        <option value="inactive" @if(old('status', $enterprise->status) === 'inactive') selected @endif>Inactive</option>
                        <option value="suspended" @if(old('status', $enterprise->status) === 'suspended') selected @endif>Suspended</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('description', $enterprise->description) }}</textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-6">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                    Update Enterprise
                </button>
                <a href="{{ route('admin.enterprises.show', $enterprise) }}" class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        Swal.fire({
            title: 'Updating Enterprise',
            text: 'Please wait while we save your changes...',
            icon: 'info',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            },
            background: '#1f2937',
            color: '#fff'
        });
    });
</script>
@endpush
