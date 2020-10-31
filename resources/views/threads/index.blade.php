<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Forum Threads') }}
        </h2>
    </x-slot>
    <div class="py-6">
        @forelse ($threads as $thread)
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-6">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="flex flex-col p-2">
                        <div class="flex mb-4 items-center">
                            <div class="w-8">
                                <img class="h-8 w-8 rounded-full object-cover" src="{{ $thread->creator->profile_photo_url }}" alt="Behçet Atalay">
                            </div>
                            <div class="w-1/3 ml-6">
                                <div class="mt-1 text-bold font-semibold hover:underline"><a href="{{ route('profile', $thread->creator->username) }}">{{ $thread->creator->username }}</a></div>
                                <div class="text-sm text-gray-600">{{ $thread->created_at->diffForHumans() }}</div>
                            </div>
                                <div class="w-1/3 text-center">
                                    @if (auth()->check() && $thread->hasUpdatesFor(auth()->user()))
                                        <a href="{{ $thread->path() }}" class="block mt-1 text-lg leading-tight font-extrabold text-blue-900 hover:underline">{{ $thread->title }}</a>
                                    @else
                                        <a href="{{ $thread->path() }}" class="block mt-1 text-lg leading-tight font-bold text-gray-900 hover:underline">{{ $thread->title }}</a>
                                    @endif
                                </div>
                            <div class="w-1/3 text-right">
                                <div class="text-sm text-gray-600">0 visitors</div>
                                <div class="text-sm text-gray-600">{{ $thread->replies_count }} replies</div>
                            </div>
                          </div>
                        <div class="mt-4 text-center">
                            <p class="pt-5">{{ $thread->body }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">There are no relevant results at this time.</p>
        @endforelse
    </div>
</x-app-layout>
