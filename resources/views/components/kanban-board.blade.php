@props(['tasksTodo', 'tasksInprogress', 'tasksDone'])
<div class="flex space-x-4 p-4">
    <!-- To Do Column -->
    <div class="flex-1">
        <div class="flex justify-between items-center mb-2">
            <h2 class="text-lg font-bold text-custom-teal-dark dark:text-custom-teal-light">To Do</h2>
            <select data-column="todo" class="sort-select text-xs font-medium dark:text-gray-400 bg-gray-50 dark:bg-gray-700 border-none rounded px-2 py-1 focus:ring-1 focus:ring-custom-teal-medium outline-none cursor-pointer">
                <option value="default">Sort by</option>
                <option value="deadline-asc">Deadline (Earliest)</option>
                <option value="deadline-desc">Deadline (Latest)</option>
            </select>
        </div>
        <div id="todo-container" class="bg-blue-300 dark:bg-[#005461] p-4 rounded-lg shadow-md overflow-y-auto scrollbar-hide"
            style="height: 390px;">
            <!-- Task 1 -->
            @foreach ($tasksTodo as $task)
                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg  mb-3 flex justify-between items-start">

                    <div class="flex flex-col">
                        <h3 class="text-sm font-bold text-custom-teal-dark dark:text-custom-teal-light">{{ $task->title }}
                        </h3>
                        <span class="text-[11px] font-semibold text-yellow-600 dark:text-yellow-400 mt-0.5">
                            {{ $task->deadline }}
                        </span>
                    </div>

                    <div class="flex items-center space-x-3">
                        <select data-task-id="{{ $task->id }}" class="status-select text-xs font-medium dark:text-gray-400 bg-gray-50 dark:bg-gray-700 border-none rounded px-2 py-1 focus:ring-1 focus:ring-custom-teal-medium outline-none cursor-pointer">
                            <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>To Do</option>
                            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
                        </select>

                        <div class="relative group">
                            <button class="p-1 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M12 10c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0-6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 12c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                                </svg>
                            </button>

                            <div
                                class="hidden group-hover:block absolute right-0 w-24 bg-white dark:bg-gray-900 shadow-lg rounded border border-gray-100 dark:border-gray-700 z-10">
                                <button onclick="showViewModal()"
                                    class="w-full text-left px-3 py-2 text-xs dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800">View</button>
                                <button onclick="showEditModal()" data-id="{{ $task->id }}" data-title="{{ $task->title }}"
                                    data-content="{{ $task->description }}" data-status="{{ $task->status }}"
                                    data-importance="{{ $task->importance }}" data-deadline="{{ $task->deadline }}"
                                    class="btn-edit w-full text-left px-3 py-2 text-xs dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800">Edit</button>
                                <form method="POST" action="/delete/{{ $task->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="w-full text-left px-3 py-2 text-xs text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Add Task Button -->
            <div class="mt-2 px-2">
                <button onclick="showAddTaskModal()"
                    class="flex items-center w-full px-2 py-1.5 text-sm font-medium text-gray-600 dark:text-gray-400 rounded-md hover:bg-gray-200 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-gray-200 transition-all group">
                    <span
                        class="mr-2 p-0.5 rounded group-hover:bg-custom-teal-dark group-hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </span>
                    Add task
                </button>
            </div>
        </div>
    </div>

    <!-- In Progress Column -->
    <div class="flex-1">
        <div class="flex justify-between items-center mb-2">
            <h2 class="text-lg font-bold text-custom-teal-dark dark:text-custom-teal-light">In Progress</h2>
            <select data-column="inprogress" class="sort-select text-xs font-medium dark:text-gray-400 bg-gray-50 dark:bg-gray-700 border-none rounded px-2 py-1 focus:ring-1 focus:ring-custom-teal-medium outline-none cursor-pointer">
                <option value="default">Sort by</option>
                <option value="deadline-asc">Deadline (Earliest)</option>
                <option value="deadline-desc">Deadline (Latest)</option>
            </select>
        </div>
        <div id="inprogress-container" class="bg-blue-300 dark:bg-[#005461] p-4 rounded-lg shadow-md overflow-y-auto custom-scrollbar"
            style="height: 390px;">
            <!-- Task 3 -->
            @foreach ($tasksInprogress as $task)
                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg  mb-3 flex justify-between items-start">

                    <div class="flex flex-col">
                        <h3 class="text-sm font-bold text-custom-teal-dark dark:text-custom-teal-light">{{ $task->title }}
                        </h3>
                        <span class="text-[11px] font-semibold text-yellow-600 dark:text-yellow-400 mt-0.5">
                            {{ $task->deadline }}
                        </span>
                    </div>

                    <div class="flex items-center space-x-3">
                        <select data-task-id="{{ $task->id }}" class="status-select text-xs font-medium dark:text-gray-400 bg-gray-50 dark:bg-gray-700 border-none rounded px-2 py-1 focus:ring-1 focus:ring-custom-teal-medium outline-none cursor-pointer">
                            <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>To Do</option>
                            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
                        </select>

                        <div class="relative group">
                            <button class="p-1 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M12 10c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0-6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 12c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                                </svg>
                            </button>

                            <div
                                class="hidden group-hover:block absolute right-0 w-24 bg-white dark:bg-gray-900 shadow-lg rounded border border-gray-100 dark:border-gray-700 z-10">
                                <button onclick="showViewModal()"
                                    class="w-full text-left px-3 py-2 text-xs dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800">View</button>
                                <button onclick="showEditModal()" data-id="{{ $task->id }}" data-title="{{ $task->title }}"
                                    data-content="{{ $task->description }}" data-status="{{ $task->status }}"
                                    data-importance="{{ $task->importance }}" data-deadline="{{ $task->deadline }}"
                                    class="btn-edit w-full text-left px-3 py-2 text-xs dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800">Edit</button>
                                <form method="POST" action="/delete/{{ $task->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="w-full text-left px-3 py-2 text-xs text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <!-- Add Task Button -->
            <div class="mt-2 px-2">
                <button onclick="showAddTaskModal()"
                    class="flex items-center w-full px-2 py-1.5 text-sm font-medium text-gray-600 dark:text-gray-400 rounded-md hover:bg-gray-200 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-gray-200 transition-all group">
                    <span
                        class="mr-2 p-0.5 rounded group-hover:bg-custom-teal-dark group-hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </span>
                    Add task
                </button>
            </div>
        </div>
    </div>

    <!-- Done Column -->
    <div class="flex-1">
        <div class="flex justify-between items-center mb-2">
            <h2 class="text-lg font-bold text-custom-teal-dark dark:text-custom-teal-light">Done</h2>
            <select data-column="done" class="sort-select text-xs font-medium dark:text-gray-400 bg-gray-50 dark:bg-gray-700 border-none rounded px-2 py-1 focus:ring-1 focus:ring-custom-teal-medium outline-none cursor-pointer">
                <option value="default">Sort by</option>
                <option value="deadline-asc">Deadline (Earliest)</option>
                <option value="deadline-desc">Deadline (Latest)</option>
            </select>
        </div>
        <div id="done-container" class="bg-blue-300 dark:bg-[#005461] p-4 rounded-lg shadow-md overflow-y-auto custom-scrollbar"
            style="height: 390px;">
            <!-- Task 4 -->
            @foreach ($tasksDone as $task)
                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg  mb-3 flex justify-between items-start">

                    <div class="flex flex-col">
                        <h3 class="text-sm font-bold text-custom-teal-dark dark:text-custom-teal-light">{{ $task->title }}
                        </h3>
                        <span class="text-[11px] font-semibold text-yellow-600 dark:text-yellow-400 mt-0.5">
                            {{ $task->deadline }}
                        </span>
                    </div>

                    <div class="flex items-center space-x-3">
                        <select data-task-id="{{ $task->id }}" class="status-select text-xs font-medium dark:text-gray-400 bg-gray-50 dark:bg-gray-700 border-none rounded px-2 py-1 focus:ring-1 focus:ring-custom-teal-medium outline-none cursor-pointer">
                            <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>To Do</option>
                            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
                        </select>

                        <div class="relative group">
                            <button class="p-1 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M12 10c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0-6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 12c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                                </svg>
                            </button>

                            <div
                                class="hidden group-hover:block absolute right-0 w-24 bg-white dark:bg-gray-900 shadow-lg rounded border border-gray-100 dark:border-gray-700 z-10">
                                <button onclick="showViewModal()"
                                    class="w-full text-left px-3 py-2 text-xs dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800">View</button>
                                <button onclick="showEditModal()" data-id="{{ $task->id }}" data-title="{{ $task->title }}"
                                    data-content="{{ $task->description }}" data-status="{{ $task->status }}"
                                    data-importance="{{ $task->importance }}" data-deadline="{{ $task->deadline }}"
                                    class="btn-edit w-full text-left px-3 py-2 text-xs dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800">Edit</button>
                                <form method="POST" action="/delete/{{ $task->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="w-full text-left px-3 py-2 text-xs text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <!-- Add Task Button -->
            <div class="mt-2 px-2">
                <button onclick="showAddTaskModal()"
                    class="flex items-center w-full px-2 py-1.5 text-sm font-medium text-gray-600 dark:text-gray-400 rounded-md hover:bg-gray-200 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-gray-200 transition-all group">
                    <span
                        class="mr-2 p-0.5 rounded group-hover:bg-custom-teal-dark group-hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </span>
                    Add task
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Card Modal -->
<div id="viewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-md mx-4 transform transition-all">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Task Details</h3>
            <button onclick="hideViewModal()"
                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Content -->
        <div class="p-6 space-y-4">
            <!-- Title -->
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Title</label>
                <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">Task 1</p>
            </div>

            <!-- Description -->
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</label>
                <p class="mt-1 text-gray-700 dark:text-gray-300">This is a sample task description that provides details
                    about what needs to be accomplished.</p>
            </div>

            <!-- Status and Importance -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</label>
                    <div class="mt-1">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            In Progress
                        </span>
                    </div>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Importance</label>
                    <div class="mt-1">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                            High
                        </span>
                    </div>
                </div>
            </div>

            <!-- Deadline -->
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Deadline</label>
                <div class="mt-1 flex items-center text-gray-700 dark:text-gray-300">
                    <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    October 24, 2023
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-end p-6 border-t border-gray-200 dark:border-gray-700">
            <button onclick="hideViewModal()"
                class="px-4 py-2 bg-custom-teal-dark text-white rounded-lg hover:bg-custom-teal-medium transition-colors">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Edit Card Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-md mx-4 transform transition-all">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Edit Task</h3>
            <button onclick="hideEditModal()"
                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form id="editTaskForm" class="p-6 space-y-4" method="post" action="">
            @csrf
            @method('PUT')
            <!-- Title -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title</label>
                <input id="edit_title_input" type="text" value=""
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                <textarea id="edit_content_input" rows="3"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white"></textarea>
            </div>

            <!-- Status and Importance -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select id="edit_status_input"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="todo">To Do</option>
                        <option value="in_progress" selected>In Progress</option>
                        <option value="done">Done</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Importance</label>
                    <select
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high" selected>High</option>
                    </select>
                </div>
            </div>

            <!-- Deadline -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deadline</label>
                <input id="edit_deadline_input" type="date" value="" min="2021-01-01"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white">
            </div>

            <!-- Footer -->
            <div class="flex justify-end space-x-3 p-6 border-t border-gray-200 dark:border-gray-700">
                <button type="button" onclick="hideEditModal()"
                    class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="submit" onclick="hideEditModal()"
                    class="px-4 py-2 bg-custom-teal-dark text-white rounded-lg hover:bg-custom-teal-medium transition-colors">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Task Modal -->
<div id="addTaskModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-md mx-4 transform transition-all">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Add New Task</h3>
            <button onclick="hideAddTaskModal()"
                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form class="p-6 space-y-4" method="POST" action="{{ route('task.store') }}">
            @csrf
            <!-- Title -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title *</label>
                <input type="text" name="title" placeholder="Enter task title"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white dark:placeholder-gray-400">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                <textarea name="description" rows="3" placeholder="Enter task description"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"></textarea>
            </div>

            <!-- Status and Importance -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select name="status"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="todo">To Do</option>
                        <option value="in_progress">In Progress</option>
                        <option value="done">Done</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Importance</label>
                    <select id="edit_importance_input" name="importance"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
            </div>

            <!-- Deadline -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deadline</label>
                <input name="deadline" type="date" min="2021-01-01"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-custom-teal-medium focus:border-transparent dark:bg-gray-700 dark:text-white">
            </div>


            <!-- Footer -->
            <div class="flex justify-end space-x-3 p-6 border-t border-gray-200 dark:border-gray-700">
                <button onclick="hideAddTaskModal()"
                    class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button type="submit" onclick="hideAddTaskModal()"
                    class="px-4 py-2 bg-custom-teal-dark text-white rounded-lg hover:bg-custom-teal-medium transition-colors">
                    Add Task
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function showViewModal() {
        document.getElementById('viewModal').classList.remove('hidden');
        document.getElementById('viewModal').classList.add('flex');
    }

    function hideViewModal() {
        document.getElementById('viewModal').classList.add('hidden');
        document.getElementById('viewModal').classList.remove('flex');
    }

    function showEditModal() {
        document.getElementById('editModal').classList.remove('hidden');
        document.getElementById('editModal').classList.add('flex');
    }

    // Set up event listeners when DOM is loaded
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function () {
                // 1. Extract data from the button's attributes
                const id = this.getAttribute('data-id');
                const title = this.getAttribute('data-title');
                const content = this.getAttribute('data-content');
                const status = this.getAttribute('data-status');
                const importance = this.getAttribute('data-importance');
                const deadline = this.getAttribute('data-deadline');

                console.log('Edit button clicked:', { id, title, content, status, importance, deadline });

                // 2. Target the form fields and populate them
                document.getElementById('edit_title_input').value = title || '';
                document.getElementById('edit_content_input').value = content || '';
                
                // Set status with debugging
                const statusSelect = document.getElementById('edit_status_input');
                console.log(status);
                statusSelect.value = status || 'todo';
                
                // Set importance
                const importanceSelect = document.getElementById('edit_importance_input');
                if (importanceSelect) {
                    importanceSelect.value = importance || 'medium';
                }
                
                document.getElementById('edit_deadline_input').value = deadline || '';

                // Update form action to point to the correct Laravel route
                const form = document.getElementById('editTaskForm');
                form.action = `/edit/${id}`;

                // 3. Show the modal
                showEditModal();
            });
        });
    });


    function hideEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editModal').classList.remove('flex');
    }

    function showAddTaskModal() {
        document.getElementById('addTaskModal').classList.remove('hidden');
        document.getElementById('addTaskModal').classList.add('flex');
    }

    function hideAddTaskModal() {
        document.getElementById('addTaskModal').classList.add('hidden');
        document.getElementById('addTaskModal').classList.remove('flex');
    }

    // Close modals when clicking outside
    document.addEventListener('click', function (event) {
        const viewModal = document.getElementById('viewModal');
        const editModal = document.getElementById('editModal');
        const addTaskModal = document.getElementById('addTaskModal');

        if (event.target === viewModal) {
            hideViewModal();
        }
        if (event.target === editModal) {
            hideEditModal();
        }
        if (event.target === addTaskModal) {
            hideAddTaskModal();
        }
    });

    // Handle status changes
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                const taskId = this.getAttribute('data-task-id');
                const newStatus = this.value;
                
                // Send AJAX request to update status
                fetch(`/update-status/${taskId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reload the page to show updated task positions
                        window.location.reload();
                    } else {
                        console.error('Failed to update status');
                        // Revert the select to original value
                        this.value = this.getAttribute('data-original-status');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Revert the select to original value
                    this.value = this.getAttribute('data-original-status');
                });
            });
            
            // Store original status for error handling
            select.setAttribute('data-original-status', select.value);
        });

        // Handle sorting
        document.querySelectorAll('.sort-select').forEach(select => {
            select.addEventListener('change', function() {
                const column = this.getAttribute('data-column');
                const sortBy = this.value;
                
                // Find the container for this column's tasks using IDs
                let taskContainer;
                if (column === 'todo') {
                    taskContainer = document.getElementById('todo-container');
                } else if (column === 'inprogress') {
                    taskContainer = document.getElementById('inprogress-container');
                } else if (column === 'done') {
                    taskContainer = document.getElementById('done-container');
                }
                
                if (!taskContainer) {
                    console.error('Task container not found for column:', column);
                    return;
                }
                
                // Get all task elements in this column (excluding the "Add task" button)
                const taskElements = Array.from(taskContainer.children).filter(child => {
                    return child.classList.contains('bg-white') || 
                           child.classList.contains('dark:bg-gray-800') ||
                           child.querySelector('.status-select'); // Has status select = is a task
                });
                
                if (taskElements.length === 0) {
                    console.log('No tasks found in column:', column);
                    return;
                }
                
                console.log('Sorting', column, 'by', sortBy, 'found', taskElements.length, 'tasks');
                
                if (sortBy === 'default') {
                    // Restore original order (by ID)
                    taskElements.sort((a, b) => {
                        const aId = parseInt(a.querySelector('.status-select').getAttribute('data-task-id'));
                        const bId = parseInt(b.querySelector('.status-select').getAttribute('data-task-id'));
                        return aId - bId;
                    });
                } else if (sortBy === 'deadline-asc') {
                    // Sort by deadline (earliest first)
                    taskElements.sort((a, b) => {
                        const aDeadlineElement = a.querySelector('span[class*="text-yellow-600"], span[class*="text-yellow-400"]');
                        const bDeadlineElement = b.querySelector('span[class*="text-yellow-600"], span[class*="text-yellow-400"]');
                        
                        if (!aDeadlineElement || !bDeadlineElement) return 0;
                        
                        const aDeadline = aDeadlineElement.textContent.trim();
                        const bDeadline = bDeadlineElement.textContent.trim();
                        
                        // Handle different date formats
                        const aDate = new Date(aDeadline);
                        const bDate = new Date(bDeadline);
                        
                        if (isNaN(aDate.getTime()) || isNaN(bDate.getTime())) {
                            // If dates are invalid, compare as strings
                            return aDeadline.localeCompare(bDeadline);
                        }
                        
                        return aDate - bDate;
                    });
                } else if (sortBy === 'deadline-desc') {
                    // Sort by deadline (latest first)
                    taskElements.sort((a, b) => {
                        const aDeadlineElement = a.querySelector('span[class*="text-yellow-600"], span[class*="text-yellow-400"]');
                        const bDeadlineElement = b.querySelector('span[class*="text-yellow-600"], span[class*="text-yellow-400"]');
                        
                        if (!aDeadlineElement || !bDeadlineElement) return 0;
                        
                        const aDeadline = aDeadlineElement.textContent.trim();
                        const bDeadline = bDeadlineElement.textContent.trim();
                        
                        // Handle different date formats
                        const aDate = new Date(aDeadline);
                        const bDate = new Date(bDeadline);
                        
                        if (isNaN(aDate.getTime()) || isNaN(bDate.getTime())) {
                            // If dates are invalid, compare as strings in reverse
                            return bDeadline.localeCompare(aDeadline);
                        }
                        
                        return bDate - aDate;
                    });
                }
                
                // Re-append sorted tasks (before the "Add task" button)
                const addButton = taskContainer.querySelector('.mt-2');
                taskElements.forEach(task => {
                    if (addButton) {
                        taskContainer.insertBefore(task, addButton);
                    } else {
                        taskContainer.appendChild(task);
                    }
                });
                
                console.log('Sorting completed for', column);
            });
        });
    });
</script>