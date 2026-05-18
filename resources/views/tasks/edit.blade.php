<x-app-layout>
    <div class="py-5 bg-light min-vh-100">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-7">

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-5">

                            <h2 class="fw-bold mb-1">Edit Task</h2>
                            <p class="text-muted mb-4">Update your task details</p>

                            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Title</label>
                                    <input type="text" name="title" value="{{ old('title', $task->title) }}" class="form-control">

                                    @error('title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Description</label>
                                    <textarea name="description" class="form-control" rows="4">{{ old('description', $task->description) }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Due Date</label>
                                        <input type="date" name="due_date" value="{{ old('due_date', $task->due_date) }}" class="form-control">

                                        @error('due_date')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-4">
                                        Back
                                    </a>

                                    <button class="btn btn-dark px-5">
                                        Update Task
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>