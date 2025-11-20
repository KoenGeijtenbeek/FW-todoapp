<x-layout/>

<form method="POST" action="/tasks">
    @csrf
    <div class="space-y-12">
        <div class="border-b border-gray-900/10 pb-12">
        <h2 class="text-base/7 font-semibold text-gray-900">Create new task</h2>
        <p class="mt-1 text-sm/6 text-gray-600">a</p>

        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
            <x-form-field>
                <x-form-label for="title">Title</x-form-label> 
                <div class="mt-2">
                    <x-form-input id="title" name="title" placeholder="..." required />

                    <x-form-error name='title'/>
                </div>
            </x-form-field>
        

            
            <x-form-field>
                <x-form-label for="description">Description</x-form-label> 
                <div class="mt-2">
                    <x-form-input id="description" name="description" placeholder="..." required />

                    <x-form-error name='description'/>
                </div>
            </x-form-field>
        </div>
        <!-- <div class="mt-10">
            @if($errors->any())
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-red-500">{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div> -->
        

    <div class="mt-6 flex items-center justify-end gap-x-6">
        <button type="button" class="text-sm/6 font-semibold text-gray-900">Cancel</button>
        <x-form-button>Save</x-form-button>
    </div>
</form>