<div class="container mx-auto p-4">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">User Management</h1>
    </div>

    {{-- Flash Messages --}}
    @if (session()->has('message'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p class="font-bold">Success</p>
            <p>{{ session('message') }}</p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p class="font-bold">Error</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- Form Section --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text"
                           id="name"
                           wire:model.defer="name"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Enter name">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email"
                           id="email"
                           wire:model.defer="email"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Enter email">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password"
                           id="password"
                           wire:model.defer="password"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Enter password">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cover_image" class="block text-sm font-medium text-gray-700">Profile Image</label>
                    <input type="file"
                           id="cover_image"
                           wire:model="cover_image"
                           class="mt-1 block w-full"
                           accept="image/*">
                    @error('cover_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @if ($cover_image)
                        <div class="mt-2">
                            <img src="{{ $cover_image->temporaryUrl() }}"
                                 alt="Preview"
                                 class="h-20 w-20 object-cover rounded-full">
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex justify-end space-x-4">
                <button type="button"
                        wire:click="resetForm"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                    {{ $isEditing ? 'Update User' : 'Create User' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Loading Indicator --}}
    <div wire:loading.flex class="justify-center mb-4">
        <div class="inline-block px-4 py-2 text-gray-700 bg-gray-100 rounded-md">
            Processing...
        </div>
    </div>

    {{-- Records List --}}
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
            <h3 class="text-lg font-medium text-gray-900">User Records</h3>
        </div>

        <ul class="divide-y divide-gray-200" wire:loading.class.delay="opacity-50">
            @forelse ($records as $record)
                <li class="p-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            @if(isset($record['cover_image']))
                                <img src="{{ $record['cover_image'] }}"
                                     alt="{{ $record['name'] }}"
                                     class="h-10 w-10 rounded-full mr-3">
                            @endif
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $record['name'] }}</p>
                                <p class="text-sm text-gray-500">{{ $record['email'] }}</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button wire:click="edit('{{ $record['id'] }}')"
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700">
                                Edit
                            </button>
                            <button wire:click="delete('{{ $record['id'] }}')"
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                Delete
                            </button>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500">
                    No records found
                </li>
            @endforelse
        </ul>
    </div>
</div>
