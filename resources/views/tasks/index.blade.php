<x-app-layout>
    <div class="py-5 bg-light min-vh-100">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">My Tasks</h2>
                    <p class="text-muted mb-0">Manage your daily tasks easily</p>
                </div>

                <a href="{{ route('tasks.create') }}" class="btn btn-dark px-4">
                    + Add Task
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-3">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <form method="GET" class="mb-4">
                        <select name="status" onchange="this.form.submit()" class="form-select w-auto">
                            <option value="">All Tasks</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </form>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($tasks as $task)
                                    <tr>
                                        <td class="fw-semibold">{{ $task->title }}</td>

                                        <td class="text-muted">
                                            {{ $task->description ?? 'No description' }}
                                        </td>

                                        <td>
                                            @if($task->status == 'completed')
                                                <span class="badge bg-success px-3 py-2">Completed</span>
                                            @else
                                                <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                            @endif
                                        </td>

                                        <td>{{ $task->due_date }}</td>

                                        <td class="text-end">
                                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>

                                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this task?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <h5 class="text-muted">No tasks found</h5>
                                            <a href="{{ route('tasks.create') }}" class="btn btn-dark mt-2">
                                                Create Your First Task
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>