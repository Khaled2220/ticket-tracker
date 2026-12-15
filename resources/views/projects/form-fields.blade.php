<div>
    <div class="mb-4">
        <x-input-label for="name" value="Project Name" />

        <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name', $project->name ?? '')" required/>
 
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="mb-4">
        <x-input-label for="description" value="Description" />

        <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
            {{ old('description', $project->description ?? '') }}
        </textarea>

        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>
</div>    