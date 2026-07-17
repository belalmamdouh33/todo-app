<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * عرض كل مهام اليوزر الحالي.
     */
    public function index(Request $request): View
    {
        // مهام اليوزر الحالي بس، الأحدث في الأول
        $tasks = $request->user()
            ->tasks()
            ->latest()
            ->get();

        return view('tasks.index', [
            'tasks' => $tasks,
            'pendingCount' => $tasks->where('is_done', false)->count(),
            'doneCount' => $tasks->where('is_done', true)->count(),
        ]);
    }

    /**
     * إضافة مهمة جديدة.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        // نضيف المهمة لليوزر الحالي عن طريق العلاقة
        $request->user()->tasks()->create([
            'title' => $validated['title'],
            'is_done' => false,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('status', 'تمت إضافة المهمة.');
    }

    /**
     * تبديل حالة المهمة (تمّت / لسه).
     */
    public function toggle(Request $request, Task $task): RedirectResponse
    {
        // تأكيد إن المهمة دي بتخص اليوزر الحالي
        $this->authorizeTask($request, $task);

        $task->update([
            'is_done' => ! $task->is_done,
        ]);

        return redirect()->route('tasks.index');
    }

    /**
     * تعديل عنوان المهمة.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($request, $task);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $task->update([
            'title' => $validated['title'],
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('status', 'تم تعديل المهمة.');
    }

    /**
     * حذف مهمة.
     */
    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($request, $task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('status', 'تم حذف المهمة.');
    }

    /**
     * تأكيد إن المهمة تخص اليوزر الحالي، غير كده 403.
     */
    protected function authorizeTask(Request $request, Task $task): void
    {
        abort_unless($task->user_id === $request->user()->id, 403);
    }
}
