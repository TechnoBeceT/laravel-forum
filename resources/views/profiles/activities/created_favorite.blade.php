<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-6">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
        <div class="flex flex-col p-2">
            <div class="flex items-center">
                <div class="w-8">
                    <img class="h-8 w-8 rounded-full object-cover" src="{{ $profileUser->profile_photo_url }}" alt="Behçet Atalay">
                </div>
                <div class="w-1/3 ml-6">
                    <div class="mt-1 text-bold font-semibold hover:underline"><a href="{{ $activity->subject->favorited->path() }}">{{ $profileUser->username }} favorited a reply.</a></div>
                    <div class="text-sm text-gray-600">{{ $activity->subject->favorited->created_at->diffForHumans() }}</div>
                </div>
            </div>
            <div class="mt-4 text-center">
                <p class="pt-5">{{ $activity->subject->favorited->body }}</p>
            </div>
        </div>
    </div>
</div>