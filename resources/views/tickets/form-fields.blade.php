<div>
    <div class="mb-4">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title', $ticket->title ?? '') }}" required>
    
        @error('title')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="description">Description</label>
     
        <textarea name="description" id="description">{{ old('description', $ticket->description ?? '') }}</textarea>
    
        @error('description')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="category">Category</label>
       
        <select name="category" id="category" required>
            <option value="">Select Category</option>

            @foreach (App\Enums\TicketCategory::cases() as $category)
                <option value="{{ $category->value }}" @selected(old('category', $ticket->category->value ?? '') == $category->value)>
                    {{ $category->value }}
                </option>
            @endforeach
        </select>
    
        @error('category')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="priority">Priority</label>
        
        <select name="priority" id="priority" required>
            <option value="">Select Priority</option>

            @foreach (App\Enums\TicketPriority::cases() as $priority)
                <option value="{{ $priority->value }}" @selected(old('priority', $ticket->priority->value ?? '') == $priority->value) >
                    {{ $priority->value }}
                </option>
            @endforeach
        </select>
    
        @error('priority')
            <p>{{ $message }}</p>
        @enderror
    </div>

    
    <div class="mb-4">
        <label for="assigned_to">Assign To</label>
    
        <select name="assigned_to" id="assigned_to">
            <option value="">Unassigned</option>

            @if (isset($ticket))
                @foreach ($ticket->project->users as $user)
                    <option value="{{ $user->id }}" @selected(old('assigned_to', $ticket->assigned_to) == $user->id) >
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
            <p>{{ $message }}</p>
        @enderror
    </div>


    <div class="mb-4">
        <label for="due_date">Due Date</label>
        <input type="date" name="due_date" id="due_date" value="{{ old('due_date', isset($ticket) ? $ticket->due_date?->toDateString() : '') }}" min="{{ now()->toDateString() }}">
    
        @error('due_date')
            <p>{{ $message }}</p>
        @enderror
    </div>
</div>