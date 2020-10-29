<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-6">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
        <div class="flex flex-col p-2">
            <div class="flex items-center">
                <div class="w-8">
                    <img class="h-8 w-8 rounded-full object-cover" src="{{ $activity->subject->owner->profile_photo_url }}" alt="Behçet Atalay">
                </div>
                <div class="w-1/3 ml-6">
                    <div class="mt-1 text-bold font-semibold hover:underline"><a href="{{ route('profile', $activity->subject->owner->username) }}">{{ $activity->subject->owner->username }} replied to thread.</a></div>
                    <div class="text-sm text-gray-600">{{ $activity->subject->created_at->diffForHumans() }}</div>
                </div>
                <div class="w-1/3 text-center">
                    <a href="{{ $activity->subject->thread->path() }}" class="block mt-1 text-lg leading-tight font-semibold text-gray-900 hover:underline">{{ $activity->subject->thread->title }}</a>
                </div>
            </div>
            <div class="mt-4 text-center">
                <p class="pt-5">{{ $activity->subject->body }}</p>
            </div>
        </div>
    </div>
</div>