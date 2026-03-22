<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        $selectedProject = session('selected_project') ?? $projects->first()?->id;

        if ($selectedProject) {
            $tasks = Task::where('project_id', $selectedProject)->orderBy('priority')->get();
        } else {
            $tasks = collect();
        }

        return view('tasks.index', compact('tasks', 'projects', 'selectedProject'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
        ]);

        $lastTask = Task::where('project_id', $validated['project_id'])
            ->orderBy('priority', 'desc')
            ->first();

        $validated['priority'] = $lastTask ? $lastTask->priority + 1 : 1;

        Task::create($validated);

        return redirect()->back()->with('success', 'Task created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $task->update($validated);

        return redirect()->back()->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->back()->with('success', 'Task deleted successfully.');
    }

    /**
     * Reorder tasks via drag and drop.
     */
    public function reorder(Request $request)
    {
        $taskIds = $request->input('task_ids');

        foreach ($taskIds as $priority => $taskId) {
            Task::findOrFail($taskId)->update(['priority' => $priority + 1]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Filter tasks by project.
     */
    public function filterByProject(Request $request)
    {
        $projectId = $request->input('project_id');

        if ($projectId) {
            session(['selected_project' => $projectId]);
        }

        return redirect()->route('tasks.index');
    }
}
