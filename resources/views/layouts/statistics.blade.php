<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-custom-gray dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="p-6">
                    <div class="text-sm font-medium text-custom-teal-medium dark:text-gray-400">Total Tasks</div>
                    <div class="mt-2 text-3xl font-extrabold text-custom-teal-medium">{{ $totalTasks }}</div>
                </div>
            </div>

            <div class="bg-custom-gray dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="p-6">
                    <div class="text-sm font-medium text-custom-teal-medium dark:text-gray-400">Completed</div>
                    <div class="mt-2 text-3xl font-extrabold text-custom-teal-medium">{{ $totalDone }}</div>
                </div>
            </div>

            <div class="bg-custom-gray dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="p-6">
                    <div class="text-sm font-medium text-custom-teal-medium dark:text-gray-400">In Progress</div>
                    <div class="mt-2 text-3xl font-extrabold text-custom-teal-light">{{ $totalInprogress }}</div>
                </div>
            </div>

            <div class="bg-custom-gray dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="p-6">
                    <div class="text-sm font-medium text-custom-teal-medium dark:text-gray-400">Overdue</div>
                    <div class="mt-2 text-3xl font-extrabold text-custom-teal-medium">{{ $totalTodo }}</div>
                </div>
            </div>
        </div>

    </div>
</div>