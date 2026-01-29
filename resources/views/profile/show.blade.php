@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="profileData(window.initialProfileData)">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
                <p class="mt-1 text-sm text-gray-500">Personal information and account settings</p>
            </div>
            <div>
                <template x-if="!editing">
                    <button @click="editing = true" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Edit Profile
                    </button>
                </template>
            </div>
        </div>

        <div class="px-4 py-5 sm:p-0">
            <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <template x-if="!editing">
                            <span x-text="userData.name"></span>
                        </template>
                        <template x-if="editing">
                            <input
                                type="text"
                                x-model="userData.name"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                placeholder="Enter your name"
                            />
                        </template>
                    </dd>
                </div>

                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <template x-if="!editing">
                            <span x-text="userData.email"></span>
                            @if(Auth::user()->email_verified_at)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 ml-2">
                                    Verified
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-2">
                                    Unverified
                                </span>
                            @endif
                        </template>
                        <template x-if="editing">
                            <input
                                type="email"
                                x-model="userData.email"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                placeholder="Enter your email"
                            />
                        </template>
                    </dd>
                </div>

                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Account Created</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ Auth::user()->created_at->format('F j, Y \a\t g:i A') }}
                    </dd>
                </div>

                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Role</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Administrator
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Customer
                            </span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Edit Controls -->
        <template x-if="editing">
            <div class="px-4 py-5 sm:px-6 bg-gray-50 border-t border-gray-200">
                <div class="flex justify-end space-x-3">
                    <button
                        @click="editing = false; userData = { name: '{{ Auth::user()->name }}', email: '{{ Auth::user()->email }}' }"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        Cancel
                    </button>
                    <button
                        @click="updateProfile"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        Save Changes
                    </button>
                </div>

                <!-- Message display -->
                <template x-if="message">
                    <div class="mt-4" :class="messageType === 'success' ? 'text-green-600' : 'text-red-600'" x-text="message"></div>
                </template>
            </div>
        </template>
    </div>

    <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Account Actions</h2>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <button
                    @click="editing = true"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    x-show="!editing"
                >
                    Edit Profile
                </button>

                <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    View Orders
                </a>
            </div>
        </div>
    </div>

    <script>
        function profileData(initialData = { name: '', email: '' }) {
            return {
                editing: false,
                userData: initialData,
                message: '',
                messageType: '',
                async updateProfile() {
                    this.message = 'Updating profile...';
                    this.messageType = 'info';
                    try {
                        const formData = new FormData();
                        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                        formData.append('_method', 'PATCH');
                        formData.append('name', this.userData.name);
                        formData.append('email', this.userData.email);

                        const response = await fetch('{{ route('profile.update') }}', {
                            method: 'POST',
                            body: formData,
                            headers: { 'Accept': 'application/json' }
                        });

                        const data = await response.json();

                        if (data.status === 'success') {
                            this.message = 'Profile updated successfully!';
                            this.messageType = 'success';
                            setTimeout(() => {
                                this.editing = false;
                                this.message = '';
                                window.location.reload();
                            }, 1000);
                        } else {
                            this.message = data.message || 'Failed to update profile.';
                            this.messageType = 'error';
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        this.message = 'An error occurred while updating the profile.';
                        this.messageType = 'error';
                    }
                }
            }
        }

        // Initialize the component with the server-side data
        document.addEventListener('alpine:init', () => {
            // Define the initial data globally so it can be accessed when Alpine initializes
            window.initialProfileData = @json(['name' => Auth::user()->name, 'email' => Auth::user()->email]);
        });
    </script>
</div>
@endsection