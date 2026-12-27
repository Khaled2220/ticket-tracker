<div>

    <div class="mb-3">
        <label for="title" class="form-label">
            Title
        </label>

        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $ticket->title ?? '') }}" required>

        @error('title')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">
            Description
        </label>

        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description', $ticket->description ?? '') }}</textarea>

        @error('description')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">
            Category
        </label>

        <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>

            <option value="">Select Category</option>

            @foreach (App\Enums\TicketCategory::cases() as $category)
                <option value="{{ $category->value }}" @selected(old('category', $ticket->category->value ?? '') == $category->value)>
                    {{ $category->value }}
                </option>
            @endforeach

        </select>

        @error('category')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="priority" class="form-label">
            Priority
        </label>

        <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror" required>

            <option value="">Select Priority</option>

            @foreach (App\Enums\TicketPriority::cases() as $priority)
                <option value="{{ $priority->value }}" @selected(old('priority', $ticket->priority->value ?? '') == $priority->value)>
                    {{ $priority->value }}
                </option>
            @endforeach

        </select>

        @error('priority')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="assigned_to" class="form-label">
            Assign To
        </label>

        <select name="assigned_to" id="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">

            <option value="">Unassigned</option>

            @if (isset($ticket))

                @foreach ($ticket->project->users as $user)
                    <option value="{{ $user->id }}" @selected(old('assigned_to', $ticket->assigned_to) == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach

            @else

                @foreach ($projects->flatMap->users->unique('id') as $user)
                    <option value="{{ $user->id }}" @selected(old('assigned_to') == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach

            @endif

        </select>

        @error('assigned_to')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="due_date" class="form-label">
            Due Date
        </label>

        <input type="date" name="due_date" id="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', isset($ticket) ? $ticket->due_date?->toDateString() : '') }}" min="{{ now()->toDateString() }}">

        @error('due_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

</div>
