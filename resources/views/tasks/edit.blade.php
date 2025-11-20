<x-layout/>

<form method="POST" action="/tasks/{{ $task->id }}">
    @csrf
    @method('PATCH')

    <div class="space-y-12">
        <div class="border-b border-gray-900/10 pb-12">

        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
            <div class="sm:col-span-4">
                <label for="title" class="block text-sm/6 font-medium text-gray-900">Title</label>
                <div class="mt-2">
                    <div class="flex items-center rounded-md bg-white pl-3 outline-1 -outline-offset-1 outline-gray-300 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-indigo-600">
                        <input id="title" type="text" name="title" placeholder="..." class="block min-w-0 grow bg-white py-1.5 px-1 text-base text-gray-900 placeholder:text-gray-400 focus:outline-none sm:text-sm/6" value= {{ $task->title }} required />
                    </div>
                    @error('title')
                        <p class="text-red-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        

            
            <div class="sm:col-span-4">
                <label for="description" class="block text-sm/6 font-medium text-gray-900">Description</label>
                <div class="mt-2">
                    <div class="flex items-center rounded-md bg-white pl-3 outline-1 -outline-offset-1 outline-gray-300 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-indigo-600">
                        <input id="description" type="text" name="description" placeholder="..." class="block min-w-0 grow bg-white py-1.5 px-1 text-base text-gray-900 placeholder:text-gray-400 focus:outline-none sm:text-sm/6" value= {{ $task->description }} required />
                    </div>
                    @error('description')
                        <p class="text-red-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        

    <div class="mt-6 flex items-center justify-end gap-x-6">
        <x-button href="/tasks" class="text-sm/6 font-semibold text-gray-900">Cancel</x-button>
        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Update</button>
        <button form="delete-form" class="text-red-500 font-semibold text-sm">Delete</button>
    </div>
</form>

<form method="POST" action="/tasks/{{ $task->id }}" id="delete-form" class="hidden">
    @csrf
    @method('DELETE')
</form>