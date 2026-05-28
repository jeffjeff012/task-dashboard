<?php

namespace App\Services\Task;

use App\Models\Task;
use App\Repositories\Task\TaskRepository;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function __construct(private TaskRepository $tasks) {}

    public function getAll(): Collection
    {
        return $this->tasks->all();
    }

    public function create(array $data): Task
    {
        return $this->tasks->create($data);
    }

    public function update(int $id, array $data): Task
    {
        $task = $this->tasks->find($id);
        return $this->tasks->update($task, $data);
    }

    public function toggleStatus(int $id): Task
    {
        $task = $this->tasks->find($id);
        $newStatus = $task->isCompleted() ? 'Pending' : 'Completed';
        return $this->tasks->update($task, ['status' => $newStatus]);
    }

    public function delete(int $id): void
    {
        $task = $this->tasks->find($id);
        $this->tasks->delete($task);
    }
}