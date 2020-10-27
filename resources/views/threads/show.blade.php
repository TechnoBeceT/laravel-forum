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
                            <img class="h-8 w-8 rounded-full object-cover" src="https://ui-avatars.com/api/?name=Beh%C3%A7et+Atalay&amp;color=7F9CF5&amp;background=EBF4FF" alt="Behçet Atalay">
                        </div>
                        <div class="ml-6">
                            <div class="mt-1 text-bold font-semibold hover:underline"><a href="#">{{ $thread->creator->name }}</a></div>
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
    
    @include('threads.reply')
</x-app-layout>