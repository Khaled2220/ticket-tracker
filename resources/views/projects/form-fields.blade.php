<div>

    <div class="mb-3">
        <label for="name" class="form-label">
            Project Name
        </label>

        <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $project->name ?? '') }}" required >

        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">
            Description
        </label>

        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="4" >{{ old('description', $project->description ?? '') }}</textarea>

        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>
</div>
