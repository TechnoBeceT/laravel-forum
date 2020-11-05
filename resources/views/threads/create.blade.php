<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create a Thread') }}
        </h2>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <form method="POST" action="{{ route('threads.store') }}" class="bg-white rounded px-8 pt-6 pb-8 mb-4">
                    @csrf
                    <x-jet-validation-errors class="mb-4"/>
                    <div class="mb-4">
                        <label for="channel_id">Choose a Channel:</label>
                        <select
                            class="block appearance-none w-full bg-white border border-gray-400 hover:border-gray-500 px-4 py-2 pr-8 rounded shadow leading-tight focus:outline-none focus:shadow-outline"
                            id="channel_id" name="channel_id" required>
                            <option value="">Choose One</option>
                            @foreach ($channels as $channel)
                                <option
                                    value="{{ $channel->id }}" {{ old('channel_id') == $channel->id ? 'selected' : ''}}>{{ $channel->name }}</option>
                            @endforeach
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mb-4">
                        <x-jet-label for="title" value="{{ __('Title') }}"/>
                        <x-jet-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')"
                                     required/>
                    </div>
                    <div class="mb-4">
                        <x-jet-label for="body" value="{{ __('Body') }}"/>
                        <wysiwyg name="body"></wysiwyg>
{{--                        <textarea--}}
{{--                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"--}}
{{--                            id="body" name="body" rows="8" required>{{ old('body') }}</textarea>--}}
                    </div>
                    <div class="flex items-center justify-between">
                        <button
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                            type="submit">
                            Publish
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
