@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<h1 class="text-2xl font-bold mb-6">Welcome, {{ auth()->user()->name }}</h1>

<!-- Status Filter -->
<div class="mb-4 flex items-center gap-2">
    <form method="GET" action="{{ route('dashboard') }}" class="flex gap-2">
        <select name="status" class="border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">All Statuses</option>
            <option value="Pending" {{ request('status')=='Pending' ? 'selected' : '' }}>Pending</option>
            <option value="In Progress" {{ request('status')=='In Progress' ? 'selected' : '' }}>In Progress</option>
            <option value="Completed" {{ request('status')=='Completed' ? 'selected' : '' }}>Completed</option>
        </select>
        <button class="bg-blue-500 text-white p-2 rounded hover:bg-blue-600">Filter</button>
    </form>
</div>

<div class="flex flex-col md:flex-row gap-6">

    <!-- Projects List -->
    <div class="flex-1 bg-white dark:bg-gray-800 shadow rounded-lg p-6" id="projects">
        <h2 class="text-xl font-bold mb-4">My Projects</h2>
        @if(session('success'))
            <div class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 dark:border-gray-700 rounded">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="p-3 text-left">Title</th>
                        <th class="p-3 text-left">Description</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="p-3">{{ $project->title }}</td>
                        <td class="p-3">{{ $project->description }}</td>
                        <td class="p-3">
                            <span class="@if($project->status=='Pending') bg-yellow-100 text-yellow-800 
                                         @elseif($project->status=='In Progress') bg-blue-100 text-blue-800 
                                         @else bg-green-100 text-green-800 @endif px-2 py-1 rounded">
                                {{ $project->status }}
                            </span>
                        </td>
                        <td class="p-3 flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('projects.destroy', $project) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 border border-red-500 px-2 py-1 rounded">Delete</button>
                            </form>
                            <form method="POST" action="{{ route('projects.update', $project) }}" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="border rounded px-2 py-1">
                                    <option {{ $project->status=='Pending'?'selected':'' }}>Pending</option>
                                    <option {{ $project->status=='In Progress'?'selected':'' }}>In Progress</option>
                                    <option {{ $project->status=='Completed'?'selected':'' }}>Completed</option>
                                </select>
                                <button class="text-green-500 hover:text-green-700 border border-green-500 px-2 py-1 rounded">Update</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center text-gray-500 dark:text-gray-400">No projects yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add New Project Form -->
    <div class="w-full md:w-1/3 bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Add New Project</h2>
        <form method="POST" action="{{ route('projects.store') }}" class="flex flex-col gap-3">
            @csrf
            <input type="text" name="title" placeholder="Project Title" class="border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <textarea name="description" placeholder="Project Description" class="border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
            <select name="status" class="border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
            </select>
            <button class="bg-blue-500 text-white p-2 rounded hover:bg-blue-600">Add Project</button>
        </form>
    </div>

</div>

<!-- Bonus: Simple Kanban -->
<div class="mt-10">
    <h2 class="text-xl font-bold mb-4">Kanban Board</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach(['Pending', 'In Progress', 'Completed'] as $status)
        <div class="bg-gray-200 dark:bg-gray-700 p-4 rounded min-h-[200px]">
            <h3 class="font-semibold mb-2">{{ $status }}</h3>
            <div class="space-y-2" ondrop="drop(event)" ondragover="allowDrop(event)" id="{{ $status }}">
                @foreach($projects->where('status',$status) as $p)
                <div class="bg-white dark:bg-gray-800 p-2 rounded cursor-move" draggable="true" ondragstart="drag(event)" data-id="{{ $p->id }}">
                    {{ $p->title }}
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
let dragged;

function allowDrop(ev) { ev.preventDefault(); }

function drag(ev) { dragged = ev.target; }

function drop(ev) {
    ev.preventDefault();
    if(dragged && ev.target.id) {
        ev.target.appendChild(dragged);
        // Optional: Send AJAX to backend to update status
        let projectId = dragged.dataset.id;
        let newStatus = ev.target.id;
        fetch(`/projects/${projectId}`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({status: newStatus})
        });
    }
}
</script>

@endsection
