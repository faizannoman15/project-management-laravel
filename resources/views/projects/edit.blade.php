<h2>Edit Project</h2>

<a href="{{ route('projects.index') }}">Back to Projects</a>

<br><br>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('projects.update', $project->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Project Name:</label>
        <input type="text" name="name" value="{{ old('name', $project->name) }}">
    </div>
    <br><br>

    <div>
        <label>Description:</label>
        <textarea name="description">{{ old('description', $project->description) }}</textarea>
    </div>
    <br><br>

    <div>
        <label>Start Date:</label>
        <input type="date" name="start_date" value="{{ old('start_date', $project->start_date) }}">
    </div>
    <br><br>

    <div>
        <label>End Date:</label>
        <input type="date" name="end_date" value="{{ old('end_date', $project->end_date) }}">
    </div>
    <br><br>

    <div>
        <label>Status:</label>
        <select name="status">
            <option value="pending" {{ $project->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ $project->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
    </div>

    <br><br>

    <div>
        <label>Assign User:</label>
        <select name="user_id">
            <option value="">Select User</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" 
                    {{ $project->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br><br>

    <button type="submit">Update Project</button>
</form>