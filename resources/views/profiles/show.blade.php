<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $profileUser->username }} Profile
        </h2>
    </x-slot>

    <div class="py-6">
        @forelse ($activities as $date => $activity)
            <h3 class="text-center">{{ $date }}</h3>
            @foreach ($activity as $record)
                @if (view()->exists("profiles.activities.{$record->type}"))
                    @include("profiles.activities.{$record->type}", ['activity' => $record])
                @endif
            @endforeach
        @empty
            <p>There is no activity for this user yet.</p>
        @endforelse
        {{-- {{ $activities->links() }} --}}
    </div>
</x-app-layout>
