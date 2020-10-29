<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $thread->title }}
        </h2>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-6">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="flex flex-col p-2">
                    <div class="flex items-center">
                        <div class="w-8">
                            <img class="h-8 w-8 rounded-full object-cover" src="{{ $thread->creator->profile_photo_url }}" alt="Behçet Atalay">
                        </div>
                        <div class="ml-6">
                            <div class="mt-1 text-bold font-semibold hover:underline"><a href="{{ route('profile', $thread->creator->username) }}">{{ $thread->creator->username }}</a></div>
                            <div class="text-sm text-gray-600">{{ $thread->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="mt-4 text-center">
                        <p class="pt-5">{{ $thread->body }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            @foreach ($thread->replies as $reply)
                @include('threads.reply')
            @endforeach
            {{ $replies->links() }}
            @auth
                <form method="POST" action="{{ route('reply_to_post', ['channel' => $thread->channel->slug, 'thread' => $thread->id]) }}" class="bg-white rounded px-8 pt-6 pb-8 mb-4">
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
</x-app-layout>