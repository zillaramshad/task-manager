<x-app-layout>
    <div class="py-5 bg-light min-vh-100">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-7">

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-5">

                            <h2 class="fw-bold mb-1">Create Task</h2>
                            <p class="text-muted mb-4">Add a new task to your list</p>

                            <form action="{{ route('tasks.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Title</label>
                                    <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Enter task title">

                                    @error('title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Description</label>
                                    <textarea name="description" class="form-control" rows="4" placeholder="Enter task description">{{ old('description') }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="pending">Pending</option>
                                            <option value="completed">Completed</option>
                                        </select>

                                        @error('status')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Due Date</label>
                                        <input type="date" name="due_date" value="{{ old('due_date') }}" class="form-control">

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
                                        Save Task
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