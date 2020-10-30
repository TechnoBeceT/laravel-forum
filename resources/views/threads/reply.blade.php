<reply :attributes="{{ $reply }}" inline-template v-cloak>
    <div>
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
                <div v-if="editing">
                    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
                        <div class="mb-4">
                          <label class="block text-gray-700 text-sm font-bold mb-2" for="body">
                            Edit Reply
                          </label>
                          <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" v-model="body" name="body" id="body" rows=5 autofocus></textarea>
                        </div>
                        <div class="flex items-center justify-between">
                          <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" @click="update">
                            Save
                          </button>
                          <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" @click="editing = false">
                            Cancel
                          </button>
                        </div>
                    </div>
                </div>
                <div v-else>
                    <p class="pt-5" v-text="body"></p>
                </div>
            </div>
            @can('update', $reply)
                <div class="flex">
                    <div class="w-1/2 text-left">
                        <button
                            class="inline-flex items-center px-1 py-1 bg-blue-600 border border-transparent rounded-md font-normal 
                            text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 
                            focus:outline-none focus:border-blue-900 focus:shadow-outline-blue disabled:opacity-25 
                            transition ease-in-out duration-150" @click="editing = true">
                                Edit
                        </button>
                    </div>
                    <div class="w-1/2 text-right">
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
                </div>
            @endcan
            
        </div>
        <hr class="p-2">
    </div>
</reply>