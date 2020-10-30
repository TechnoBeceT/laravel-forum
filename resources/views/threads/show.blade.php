<x-app-layout>
    <thread-view initial-replies-count="{{ $thread->replies_count }}" inline-template>
        <div>
            <x-slot name="header">
                <div class="flex">
                    <div class="w-1/2 text-left">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                            {{ $thread->title }}
                        </h2>
                    </div>
                </div>
            </x-slot>
            <div class="py-6">
                <div id="post-{{$thread->id}}" data-postid="{{$thread->id}}" data-userid="{{ $thread->creator->id }}" class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-6">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="flex flex-col p-2">
                            <div class="flex items-center">
                                <div class="w-8">
                                    <img class="h-8 w-8 rounded-full object-cover" src="{{ $thread->creator->profile_photo_url }}" alt="Behçet Atalay">
                                </div>
                                <div class="w-1/2 ml-6">
                                    <div class="mt-1 text-bold font-semibold hover:underline"><a href="{{ route('profile', $thread->creator->username) }}">{{ $thread->creator->username }}</a></div>
                                    <div class="text-sm text-gray-600">{{ $thread->created_at->diffForHumans() }}</div>
                                </div>
                                @can('update', $thread)
                                <div class="w-1/2 text-right">
                                    <form method="POST" action="{{ $thread->path() }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                        class="inline-flex items-center px-1 py-1 bg-blue-600 border border-transparent rounded-md font-normal 
                                        text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 
                                        focus:outline-none focus:border-blue-900 focus:shadow-outline-blue disabled:opacity-25 
                                        transition ease-in-out duration-150">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                                @endcan
                                <span v-text="'Total '+repliesCount+' replies'"></span>
                            </div>
                            <div class="mt-4 text-center">
                                <p class="pt-5">{{ $thread->body }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <replies :data="{{ $thread->replies}}" 
                @added="repliesCount++"
                @removed="repliesCount--"></replies>
        </div>
    </thread-view>
</x-app-layout>
