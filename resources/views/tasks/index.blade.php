<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <style>
        .sortable-ghost {
            opacity: 0.4;
            background: #f0f0f0;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Task Manager</h1>
                <p class="text-gray-600">Manage your tasks efficiently with drag and drop reordering</p>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Project Selection -->
            @if ($projects->count() > 0)
                <div class="mb-6 bg-white rounded-lg shadow-md p-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Project:</label>
                    <form action="{{ route('tasks.filter') }}" method="POST" class="flex gap-2">
                        @csrf
                        <select name="project_id" id="project-select"
                            class="flex-grow px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            onchange="this.form.submit()">
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}"
                                    {{ $selectedProject == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @endif

            <!-- Create Task Form -->
            @if ($selectedProject)
                <div class="mb-6 bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Add New Task</h2>
                    <form action="{{ route('tasks.store') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $selectedProject }}">
                        <input type="text" name="name" placeholder="Enter task name..."
                            class="flex-grow px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <button type="submit"
                            class="px-6 py-3 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition font-medium">
                            Add Task
                        </button>
                    </form>
                    @error('name')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tasks List -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        Tasks ({{ $tasks->count() }})
                    </h2>

                    @if ($tasks->count() > 0)
                        <div id="tasks-list" class="space-y-2">
                            @foreach ($tasks as $index => $task)
                                <div class="task-item flex items-center gap-4 p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition border border-gray-200 cursor-move"
                                    draggable="true" data-task-id="{{ $task->id }}">
                                    <div class="flex-shrink-0 text-gray-500 font-semibold text-lg w-10 text-center">
                                        {{ $loop->iteration }}
                                    </div>
                                    <div class="flex-grow">
                                        <h3 class="text-gray-900 font-medium">{{ $task->name }}</h3>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Created: {{ $task->created_at->format('M d, Y h:i A') }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <button
                                            onclick="editTask({{ $task->id }}, '{{ addslashes($task->name) }}')"
                                            class="px-3 py-2 bg-yellow-500 text-white text-sm rounded hover:bg-yellow-600 transition">
                                            Edit
                                        </button>
                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-2 bg-red-500 text-white text-sm rounded hover:bg-red-600 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <p class="mt-4 text-gray-600">No tasks yet. Create your first task above!</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-lg shadow-md">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                        </path>
                    </svg>
                    <p class="mt-4 text-gray-600">Create a project first to manage tasks</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Edit Task Modal -->
    <div id="edit-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-6 w-96">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Edit Task</h2>
            <form id="edit-form" method="POST">
                @csrf
                @method('PUT')
                <input type="text" id="edit-task-name" name="name"
                    class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 mb-4"
                    required>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const tasksList = document.getElementById('tasks-list');

        // Initialize Sortable for drag and drop
        if (tasksList) {
            Sortable.create(tasksList, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: function(evt) {
                    updateTaskPriorities();
                }
            });
        }

        // Update task priorities after reordering
        function updateTaskPriorities() {
            const taskIds = Array.from(document.querySelectorAll('.task-item')).map(el => el.dataset.taskId);

            fetch('{{ route('tasks.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content ||
                            '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        task_ids: taskIds
                    })
                })
                .then(response => response.json())
                .catch(error => console.error('Error:', error));
        }

        // Edit task
        function editTask(taskId, taskName) {
            document.getElementById('edit-task-name').value = taskName;
            document.getElementById('edit-form').action = `/tasks/${taskId}`;
            document.getElementById('edit-modal').classList.remove('hidden');
            document.getElementById('edit-task-name').focus();
        }

        // Close edit modal
        function closeEditModal() {
            document.getElementById('edit-modal').classList.add('hidden');
        }
    </script>
</body>

</html>
