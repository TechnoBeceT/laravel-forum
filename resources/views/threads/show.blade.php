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
            <replies :data="{{ $thread->replies}}" @removed="repliesCount--"></replies>
            <div class="max-w-7xl mx-auto sm:px-6 py-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    @auth
                        <form method="POST" action="{{ route('reply.store', ['channel' => $thread->channel->slug, 'thread' => $thread->id]) }}" class="bg-white rounded px-8 pt-6 pb-8 mb-4">
                            @csrf
                            <div class="mb-4">
                                <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="body" name="body" placeholder="Have something to say?" rows="5">{{ old('body') }}</textarea>
                            </div>
                            <div class="flex items-center justify-between">
                                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                Post
                                </button>
                            </div>
                        </form>
                    @else
                        <p class="text-center">Please <a href="{{ route('login')}}" class="mt-1 text-bold font-semibold hover:underline">sign in</a> to participate in this discussion.</p>
                    @endif
                </div>
            </div>
        </div>
    </thread-view>
</x-app-layout>
