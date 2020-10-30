<div id="post-{{$reply->id}}" data-postid="{{$reply->id}}" data-userid="{{ $reply->owner->id }}" class="flex flex-col p-2">
    <div class="flex items-center">
        <div class="w-8">
            <img class="h-8 w-8 rounded-full object-cover" src="{{ $reply->owner->profile_photo_url }}" alt="Behçet Atalay">
        </div>
        <div class="w-1/2 ml-6">
            <div class="mt-1 text-bold font-semibold hover:underline"><a href="{{ route('profile', $reply->owner->username) }}">{{ $reply->owner->username }}</a></div>
            <div class="text-sm text-gray-600">{{ $reply->created_at->diffForHumans() }}</div>
        </div>
        <div class="w-1/2 text-right">
            <form method="POST" action="{{ route('reply.favorite', $reply->id) }}">
                @csrf
                <button type="submit" 
                class="inline-flex items-center px-1 py-1 bg-blue-600 border border-transparent rounded-md font-normal 
                text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 
                focus:outline-none focus:border-blue-900 focus:shadow-outline-blue disabled:opacity-25 
                transition ease-in-out duration-150" {{ $reply->isFavorited() ? 'disabled' : ''}}>
                    {{ $reply->favorites_count }} {{ \Str::plural('Favorite', $reply->favorites_count) }}
                </button>
            </form>
            
        </div>
    </div>
    <div class="mt-4 text-center">
        <p class="pt-5">{{ $reply->body }}</p>
    </div>
    @can('update', $reply)
        <div class="text-right">
            <form method="POST" action="{{ route('reply.destroy', $reply->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" 
                class="inline-flex items-center px-1 py-1 bg-blue-600 border border-transparent rounded-md font-normal 
                text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 
                focus:outline-none focus:border-blue-900 focus:shadow-outline-blue disabled:opacity-25 
                transition ease-in-out duration-150">
                    DELETE
                </button>
            </form>
        </div>
    @endcan
    
</div>
<hr class="p-2">