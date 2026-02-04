<x-app-layout>
    <x-slot name="slot">
        @include('layouts.statistics', ['totalTasks' => $totalTasks, 'totalDone' => $totalDone, 'totalInprogress' => $totalInprogress, 'totalTodo' => $totalTodo])
        <x-kanban-board :tasksTodo="$tasksTodo" :tasksInprogress="$tasksInprogress" :tasksDone="$tasksDone" />
    </x-slot>
</x-app-layout>
