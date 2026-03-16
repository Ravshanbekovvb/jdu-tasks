
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<x-layout>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Subjects</h4>
                        <a href="{{ route('subjects.create') }}" class="btn btn-primary">Add New Subject</a>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Creator</th>
                                        <th>Teachers</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($subjects as $subject)
                                        <tr>
                                            <td>{{ $subject->id }}</td>
                                            <td>{{ $subject->name }}</td>
                                            <td>
                                                @if($subject->creator)
                                                    <span class="badge bg-success">{{ $subject->creator->name }} {{ $subject->creator->lastName }}</span>
                                                @else
                                                    <span class="text-muted">No creator</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($subject->teachers->count() > 0)
                                                    @foreach($subject->teachers as $teacher)
                                                        <span class="badge bg-secondary">{{ $teacher->name }} {{ $teacher->lastName }}</span>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">No teachers assigned</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-info btn-sm">View</a>
                                                @auth
                                                    @can('edit-subject', $subject)
                                                        <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                                        <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this subject?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                        </form>
                                                    @endcan
                                                @endauth
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No subjects found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</x-layout>
