<h2>All Projects</h2>

<a href="{{ route('projects.create') }}">Add Project</a>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Description</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
        <th>Assigned</th>
        <th>Operation</th>
    </tr>

    @foreach ($projects as $project)
        <tr>
            <td>{{ $project->name }}</td>
            <td>{{ $project->description }}</td>
            <td>{{ $project->start_date }}</td>
            <td>{{ $project->end_date }}</td>
            <td>{{ $project->status }}</td>
            <td>{{ $project->user->name ?? 'No User' }}</td>
            <td>
                <form action="{{ route('projects.destroy', $project->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>

                <a href="{{ route('projects.edit', $project->id) }}">Edit</a>
            </td>


        </tr>
    @endforeach
</table>
