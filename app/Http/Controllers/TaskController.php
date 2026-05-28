<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\Task\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService) {}

    public function index(): View
    {
        $tasks = $this->taskService->getAll();
        return view('tasks.index', compact('tasks'));
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->taskService->create($request->validated());
        return redirect('/')->with('success', 'Task created successfully!');
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->taskService->update($task->id, $request->validated());
        return redirect('/')->with('success', 'Task updated successfully!');
    }

    public function toggleStatus(Task $task): RedirectResponse
    {
        $this->taskService->toggleStatus($task->id);
        return redirect('/')->with('success', 'Task status updated!');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->taskService->delete($task->id);
        return redirect('/')->with('success', 'Task deleted successfully!');
    }
}