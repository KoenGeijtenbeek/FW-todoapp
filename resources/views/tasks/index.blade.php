<x-layout/>

<body>

    <h1 class="text-3xl font-bold pl-60 py-7">Tasks:</h1>
    <a href="/tasks/create" class="block ml-40 px-1 py-2 max-w-[120px] mb-5 border border-gray-500 bg-yellow-500 rounded-lg">Add a new task</a>

    @foreach ($tasks as $task)
        <div href="/tasks/{{ $task['id'] }}" class="block px-4 py-6 max-w-7xl mx-auto border border-gray-500 rounded-lg {{ $task['is_done'] ? 'bg-green-500' : 'bg-red-500' }}">
            
            <div class="flex justify-between">
                <div>
                    <strong>{{ $task['title'] }}</strong>: {{ $task['description'] }}
                </div>

                <div>
                    <strong>{{ $task['is_done'] ? 'Done' : 'To do' }} </strong> 
                    <a href="/tasks/{{ $task['id'] }}/edit" class="ml-5">Edit</a>
                </div>
            </div>
            
        </div>
    @endforeach

</body>