
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Forum Threads') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="flex flex-col p-2">
                    <div class="flex items-center">
                        <div class="w-8">
                            <img class="h-8 w-8 rounded-full object-cover" src="https://ui-avatars.com/api/?name=Beh%C3%A7et+Atalay&amp;color=7F9CF5&amp;background=EBF4FF" alt="Behçet Atalay">
                        </div>
                        <div class="ml-6">
                            <div class="text-sm font-bold">Name User</div>
                            <div class="text-sm text-gray-600">5 mins</div>
                        </div>
                    </div>
                    <div class="mt-4 text-center">
                        <p class="p-2">{{ $thread->title }}</p>
                        <p>{{ $thread->body }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @foreach ($thread->replies as $reply)
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="flex flex-col p-2">
                        <div class="flex items-center">
                            <div class="w-8">
                                <img class="h-8 w-8 rounded-full object-cover" src="https://ui-avatars.com/api/?name=Beh%C3%A7et+Atalay&amp;color=7F9CF5&amp;background=EBF4FF" alt="Behçet Atalay">
                            </div>
                            <div class="ml-6">
                                <div class="text-sm font-bold">Name User</div>
                                <div class="text-sm text-gray-600">5 mins</div>
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                            <p>{{ $reply->body }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
