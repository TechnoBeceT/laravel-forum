<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Forum Threads') }}
        </h2>
    </x-slot>
    <div class="py-6">
        @include('threads._list')
        <div class="flex flex-col items-center mt-5">
            {{ $threads->links() }}
        </div>
    </div>
</x-app-layout>
