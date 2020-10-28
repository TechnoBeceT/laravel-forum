<div class="flex flex-col p-2">
    <div class="flex items-center">
        <div class="w-8">
            <img class="h-8 w-8 rounded-full object-cover" src="{{ $reply->owner->profile_photo_url }}" alt="Behçet Atalay">
        </div>
        <div class="ml-6">
            <div class="mt-1 text-bold font-semibold hover:underline"><a href="#">{{ $reply->owner->username }}</a></div>
            <div class="text-sm text-gray-600">{{ $reply->created_at->diffForHumans() }}</div>
        </div>
    </div>
    <div class="mt-4 text-center">
        <p class="pt-5">{{ $reply->body }}</p>
    </div>
</div>
<hr class="p-2">