<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-6">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
        <div class="flex flex-col p-2">
            <div class="flex items-center">
                <div class="w-8">
                    <img class="h-8 w-8 rounded-full object-cover" src="{{ $activity->subject->creator->profile_photo_url }}" alt="Behçet Atalay">
                </div>
                <div class="w-1/3 ml-6">
                    <div class="mt-1 text-bold font-semibold hover:underline"><a href="{{ route('profile', $activity->subject->creator->username) }}">{{ $activity->subject->creator->username }} published a thread.</a></div>
                    <div class="text-sm text-gray-600">{{ $activity->subject->created_at->diffForHumans() }}</div>
                </div>
                <div class="w-1/3 text-center">
                    <a href="{{ $activity->subject->path() }}" class="block mt-1 text-lg leading-tight font-semibold text-gray-900 hover:underline">{{ $activity->subject->title }}</a>
                </div>
                @can('update', $activity->subject)
                <div class="w-1/3 text-right">
                    <form method="POST" action="{{ $activity->subject->path() }}">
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
            </div>
            <div class="mt-4 text-center">
                <p class="pt-5">{{ $activity->subject->body }}</p>
            </div>
        </div>
    </div>
</div>