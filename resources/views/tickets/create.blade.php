<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100">
            Create New Ticket
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-gray-800 text-gray-100 p-6 rounded-xl shadow">

            <form method="POST" action="{{ route('tickets.store') }}">
                @csrf

                {{-- Title --}}
                <div class="mb-4">
                    <x-input-label for="subject" value="Subject" class="text-gray-300" />
                    <x-text-input
                        id="subject"
                        name="subject"
                        class="block mt-1 w-full bg-gray-900 border-gray-700 text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                        value="{{ old('subject') }}"
                        required
                    />
                    <x-input-error :messages="$errors->get('subject')" class="mt-2 text-red-400" />
                </div>

                {{-- Message --}}
                <div class="mb-4">
                    <x-input-label for="message" value="Message" class="text-gray-300" />
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        class="block mt-1 w-full bg-gray-900 border-gray-700 text-gray-100 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required
                    >{{ old('message') }}</textarea>
                    <x-input-error :messages="$errors->get('message')" class="mt-2 text-red-400" />
                </div>

                {{-- Priority --}}
                <div class="mb-6">
                    <x-input-label for="priority" value="Priority" class="text-gray-300" />
                    <select
                        id="priority"
                        name="priority"
                        class="block mt-1 w-full bg-gray-900 border-gray-700 text-gray-100 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required
                    >
                        <option value="">Select Priority</option>
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                    <x-input-error :messages="$errors->get('priority')" class="mt-2 text-red-400" />
                </div>

                {{-- Actions --}}
                <div class="flex justify-between items-center">
                    <a href="{{ route('tickets.index') }}"
                       class="text-gray-400 hover:text-gray-200 underline">
                        Cancel
                    </a>

                    <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                        Create Ticket
                    </x-primary-button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
