<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class TodoList extends Component
{
    public $title = '';
    public $due_at = '';
    public $selectedDate = null;

    public $currentMonth;
    public $currentYear;

    public $editingTaskId = null;
    public $editingTitle = '';
    public $editingDueAt = '';

    public array $selectedTasks = [];
    public bool $selectAll = false;

    // State untuk Sampah (Soft Delete)
    public bool $selectAllTrashed = false;
    public array $selectedTrashedTasks = [];

    public function mount()
    {
        $now = Carbon::now();
        $this->selectedDate = $now->format('Y-m-d');
        $this->due_at = $now->format('Y-m-d\TH:i');
        $this->currentMonth = (int)$now->format('m');
        $this->currentYear = (int)$now->format('Y');
    }

    public function prevMonth()
    {
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->subMonth();
        $this->currentMonth = (int)$date->format('m');
        $this->currentYear = (int)$date->format('Y');
    }

    public function nextMonth()
    {
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->addMonth();
        $this->currentMonth = (int)$date->format('m');
        $this->currentYear = (int)$date->format('Y');
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedTasks = Task::where('user_id', Auth::id())->pluck('id')->map(fn($id) => (string)$id)->toArray();
        } else {
            $this->selectedTasks = [];
        }
    }

    public function deleteSelectedTasks()
    {
        if (!empty($this->selectedTasks)) {
            Task::where('user_id', Auth::id())->whereIn('id', $this->selectedTasks)->delete();
            $this->selectedTasks = [];
            $this->selectAll = false;
            Cache::forget('user_tasks_' . Auth::id());
        }
    }

    // Pilih semua sampah
    public function updatedSelectAllTrashed($value)
    {
        if ($value) {
            $this->selectedTrashedTasks = Task::onlyTrashed()->where('user_id', Auth::id())->pluck('id')->map(fn($id) => (string)$id)->toArray();
        } else {
            $this->selectedTrashedTasks = [];
        }
    }

    // Hapus Permanen Terpilih dari Sampah
    public function forceDeleteSelectedTasks()
    {
        if (!empty($this->selectedTrashedTasks)) {
            Task::onlyTrashed()->where('user_id', Auth::id())->whereIn('id', $this->selectedTrashedTasks)->forceDelete();
            $this->selectedTrashedTasks = [];
            $this->selectAllTrashed = false;
            Cache::forget('user_tasks_' . Auth::id());
        }
    }

    // Hapus Permanen Satu Item dari Sampah
    public function forceDeleteTask($id)
    {
        $task = Task::onlyTrashed()->where('user_id', Auth::id())->findOrFail($id);
        $task->forceDelete();
        Cache::forget('user_tasks_' . Auth::id());
    }

    public function addTask()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'due_at' => 'nullable|date',
        ]);

        Task::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'due_at' => $this->due_at ? $this->due_at : null,
        ]);

        $this->title = '';
        Cache::forget('user_tasks_' . Auth::id());
    }

    public function toggleTask($id)
    {
        $task = Task::where('user_id', Auth::id())->findOrFail($id);
        $task->update([
            'is_completed' => !$task->is_completed,
        ]);
        Cache::forget('user_tasks_' . Auth::id());
    }

    public function editTask($id)
    {
        $task = Task::where('user_id', Auth::id())->findOrFail($id);
        $this->editingTaskId = $id;
        $this->editingTitle = $task->title;
        $this->editingDueAt = $task->due_at ? $task->due_at->format('Y-m-d\TH:i') : '';
    }

    public function updateTask()
    {
        $this->validate([
            'editingTitle' => 'required|string|max:255',
            'editingDueAt' => 'nullable|date',
        ]);

        $task = Task::where('user_id', Auth::id())->findOrFail($this->editingTaskId);
        $task->update([
            'title' => $this->editingTitle,
            'due_at' => $this->editingDueAt ? $this->editingDueAt : null,
        ]);

        $this->editingTaskId = null;
        $this->editingTitle = '';
        $this->editingDueAt = '';
        Cache::forget('user_tasks_' . Auth::id());
    }

    public function deleteTask($id)
    {
        $task = Task::where('user_id', Auth::id())->findOrFail($id);
        $task->delete();
        Cache::forget('user_tasks_' . Auth::id());
    }

    public function restoreTask($id)
    {
        $task = Task::onlyTrashed()->where('user_id', Auth::id())->findOrFail($id);
        $task->restore();
        Cache::forget('user_tasks_' . Auth::id());
    }

    public function render()
    {
        $allTasks = Cache::remember('user_tasks_' . Auth::id(), 60, function () {
            return Task::where('user_id', Auth::id())->latest()->get();
        });

        $datesWithTasks = $allTasks->filter(fn($t) => $t->due_at !== null)
            ->map(fn($t) => $t->due_at->format('Y-m-d'))
            ->unique()
            ->toArray();

        $tasksBySelectedDate = $allTasks->filter(function($task) {
            if (!$task->due_at) return false;
            return $task->due_at->format('Y-m-d') === $this->selectedDate;
        });

        $now = Carbon::now();
        $upcomingDeadlines = $allTasks->filter(function($task) use ($now) {
            if (!$task->due_at || $task->is_completed) return false;
            
            $diffInSeconds = $now->diffInSeconds($task->due_at, false);
            return $diffInSeconds > 0 && $diffInSeconds <= 86400;
        })->sortBy('due_at');

        $trashedTasks = Task::onlyTrashed()->where('user_id', Auth::id())->latest()->get();

        $firstDayOfMonth = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $daysInMonth = $firstDayOfMonth->daysInMonth;
        $startingDayOfWeek = $firstDayOfMonth->dayOfWeek;

        return view('livewire.todo-list', [
            'allTasks' => $allTasks,
            'tasksBySelectedDate' => $tasksBySelectedDate,
            'upcomingDeadlines' => $upcomingDeadlines,
            'trashedTasks' => $trashedTasks,
            'datesWithTasks' => $datesWithTasks,
            'monthName' => $firstDayOfMonth->translatedFormat('F Y'),
            'daysInMonth' => $daysInMonth,
            'startingDayOfWeek' => $startingDayOfWeek,
        ]);
    }
}