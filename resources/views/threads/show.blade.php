<x-app-layout>
    <thread-view :thread="{{ $thread }}" inline-template>
        <div>
            <x-slot name="header">
            </x-slot>
            <div class="max-w-7xl mx-auto sm:px-6 pt-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="flex p-2">
                        <div class="w-1/3 ml-6 text-left">
                            <div class="flex content-between flex-wrap h-5">
                                <svg class="stroke-current text-purple-500 inline-block h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                  </svg>
                                <span class="text-sm text-gray-600">Total Visits: {{ $thread->visits()->count() }}</span>
                            </div>
                            <div class="flex content-between flex-wrap h-5">
                                <svg class="stroke-current text-purple-500 inline-block h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                                </svg>
                                <span class="text-sm text-gray-600"> Total Replies: {{ $thread->replies_count }}</span>
                            </div>
                        </div>
                        <div class="w-1/3 text-center py-2">
                            <h2 class="font-semibold text-xl text-gray-800 leading-tight inline-block align-text-bottom">
                                {{$thread->title}}
                            </h2>
                        </div>
                        <div class="w-1/3 mr-6 text-right">
                            <div class="flex right-0 float-right flex-col">
                                <subscribe-button :active="{{ $thread->isSubscribedTo ? 'true' : 'false' }}" v-if="signedIn"></subscribe-button>
                                <button type="submit" class="mt-1" :class="classes" v-if="authorize('isAdmin')" @click="toggleLock()" v-text="data.locked ? 'Unlock' : 'Lock'">
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pb-6">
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
                                    <div class="flex right-0 float-right flex-col">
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
                                        <button class="inline-flex items-center px-1 py-1 bg-blue-600 border border-transparent rounded-md font-normal
                                        text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900
                                        focus:outline-none focus:border-blue-900 focus:shadow-outline-blue disabled:opacity-25
                                        transition ease-in-out duration-150 mt-1">
                                            Update
                                        </button>
                                    </div>
                                </div>
                                @endcan
                            </div>
                            <div class="mt-4 text-center">
                                <p class="pt-5">{{ $thread->body }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <replies @added="repliesCount++" @removed="repliesCount--"></replies>
        </div>
    </thread-view>
</x-app-layout>
