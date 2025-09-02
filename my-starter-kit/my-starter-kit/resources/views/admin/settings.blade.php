<x-admin-layout>
    <x-slot name="content">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-gray-900">Admin Settings</h1>
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                </a>
            </div>

            <!-- Settings Content -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">System Settings</h3>
                    <p class="text-gray-600">Admin settings and configuration options will be available here.</p>
                    
                    <!-- Placeholder for future settings -->
                    <div class="mt-6 space-y-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900">General Settings</h4>
                            <p class="text-sm text-gray-500 mt-1">Configure general application settings</p>
                        </div>
                        
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900">User Management</h4>
                            <p class="text-sm text-gray-500 mt-1">Manage user roles and permissions</p>
                        </div>
                        
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900">System Information</h4>
                            <p class="text-sm text-gray-500 mt-1">View system status and information</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-admin-layout> 