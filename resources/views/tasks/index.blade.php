@extends('layouts.app')

@section('content')
    <div x-data="{
        showModal: false,
        showDeleteModal: false,
        deleteTaskId: null,
        editTask: null,
        form: { title: '', description: '', status: 'Pending' },
    
        openAdd() {
            this.editTask = null;
            this.form = { title: '', description: '', status: 'Pending' };
            this.showModal = true;
        },
    
        openEdit(task) {
            this.editTask = task;
            this.form = { title: task.title, description: task.description ?? '', status: task.status };
            this.showModal = true;
        },
    
        confirmDelete(id) {
            this.deleteTaskId = id;
            this.showDeleteModal = true;
        }
    }">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-white mono">My Tasks</h2>
                <p class="text-gray-500 text-sm mt-1">{{ $tasks->count() }} task(s) total</p>
            </div>
            <button @click="openAdd()"
                class="px-4 py-2 bg-emerald-500 hover:bg-emerald-400 text-gray-950 font-semibold rounded-lg text-sm transition-all duration-200 mono">
                + New Task
            </button>
        </div>

        {{-- Empty State --}}
        @if ($tasks->isEmpty())
            <div class="text-center py-24 border border-dashed border-gray-800 rounded-2xl">
                <p class="text-4xl mb-4">📭</p>
                <p class="text-gray-400 mono text-lg">No tasks yet.</p>
                <p class="text-gray-600 text-sm mt-2">Click <span class="text-emerald-400">+ New Task</span> to get started.
                </p>
            </div>

            {{-- Task Table --}}
        @else
            <div class="rounded-xl border border-gray-800 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900 text-gray-400 uppercase text-xs tracking-widest">
                        <tr>
                            <th class="px-6 py-4 text-left">Title</th>
                            <th class="px-6 py-4 text-left hidden md:table-cell">Description</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4 text-left hidden md:table-cell">Created</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach ($tasks as $task)
                            <tr class="bg-gray-900/40 hover:bg-gray-900/80 transition-colors duration-150">
                                <td class="px-6 py-4 font-medium text-white">
                                    {{ $task->title }}
                                </td>
                                <td class="px-6 py-4 text-gray-400 hidden md:table-cell max-w-xs truncate">
                                    {{ $task->description ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="/tasks/{{ $task->id }}/toggle">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1 rounded-full text-xs font-semibold mono transition-all duration-200
                            {{ $task->status === 'Completed'
                                ? 'bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30'
                                : 'bg-yellow-500/20 text-yellow-400 hover:bg-yellow-500/30' }}">
                                            {{ $task->status }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-gray-500 hidden md:table-cell mono text-xs">
                                    {{ $task->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click="openEdit({{ $task }})"
                                            class="px-3 py-1 text-xs rounded-lg bg-gray-800 hover:bg-gray-700 text-gray-300 transition-colors">
                                            Edit
                                        </button>
                                        <button @click="confirmDelete({{ $task->id }})"
                                            class="px-3 py-1 text-xs rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-400 transition-colors">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Add and Edit --}}
        <div x-show="showModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" class="fixed inset-0 z-50 flex items-center justify-center px-4"
            style="display: none;">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="showModal = false"></div>

            <div class="relative w-full max-w-md bg-gray-900 border border-gray-700 rounded-2xl p-6 shadow-2xl">
                <h3 class="text-lg font-bold text-white mono mb-6">
                    <span x-text="editTask ? '// edit_task' : '// new_task'"></span>
                </h3>

                html<form :action="editTask ? '/tasks/' + editTask.id : '/tasks'" method="POST">
                    @csrf
                    <template x-if="editTask">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="mb-4">
                        <label class="block text-xs text-gray-400 mono mb-2">TITLE *</label>
                        <input type="text" name="title" :value="form.title"
                            @input="form.title = $event.target.value" required
                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500 transition-colors"
                            placeholder="What needs to be done?">
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs text-gray-400 mono mb-2">DESCRIPTION</label>
                        <textarea name="description" :value="form.description" @input="form.description = $event.target.value" rows="3"
                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500 transition-colors resize-none"
                            placeholder="Optional details..."></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs text-gray-400 mono mb-2">STATUS</label>
                        <select name="status" :value="form.status" @change="form.status = $event.target.value"
                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500 transition-colors">
                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="showModal = false"
                            class="flex-1 px-4 py-3 rounded-lg border border-gray-700 text-gray-400 hover:text-white text-sm transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-gray-950 font-semibold text-sm transition-colors mono">
                            Save Task
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Delete Confirmation Modal --}}
        <div x-show="showDeleteModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center px-4"
            style="display: none;">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="showDeleteModal = false"></div>
            <div class="relative w-full max-w-sm bg-gray-900 border border-red-500/30 rounded-2xl p-6 shadow-2xl">
                <h3 class="text-lg font-bold text-white mono mb-2">// confirm_delete</h3>
                <p class="text-gray-400 text-sm mb-6">This action cannot be undone. Are you sure?</p>
                <div class="flex gap-3">
                    <button @click="showDeleteModal = false"
                        class="flex-1 px-4 py-3 rounded-lg border border-gray-700 text-gray-400 hover:text-white text-sm transition-colors">
                        Cancel
                    </button>
                    <form :action="'/tasks/' + deleteTaskId" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="w-full px-4 py-3 rounded-lg bg-red-500 hover:bg-red-400 text-white font-semibold text-sm transition-colors mono">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
