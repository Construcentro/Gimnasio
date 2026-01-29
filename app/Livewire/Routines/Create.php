<?php

namespace App\Livewire\Routines;

use App\Models\Routine;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class Create extends Component
{
    use WithFileUploads;

    public $name;
    public $level = 'beginner';
    public $goal;
    public $duration;
    public $instructions;
    public $media;
    public $is_featured = false;
    public $exercises = [];

    public function mount()
    {
        $this->addExercise();
    }

    public function addExercise()
    {
        $this->exercises[] = ['name' => '', 'sets' => '', 'reps' => ''];
    }

    public function removeExercise($index)
    {
        unset($this->exercises[$index]);
        $this->exercises = array_values($this->exercises);
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|min:3',
            'level' => 'required',
            'goal' => 'required',
            'duration' => 'nullable|string',
            'media' => 'nullable|file|max:20480', // 20MB max
            'instructions' => 'nullable|string',
            'exercises.*.name' => 'required',
        ]);

        $mediaPath = null;
        $mediaType = null;

        if ($this->media) {
            $mediaPath = $this->media->store('routines', 'public');
            $mimeType = $this->media->getMimeType();
            $mediaType = str_starts_with($mimeType, 'video/') ? 'video' : 'image';
        }

        Routine::create([
            'name' => $this->name,
            'level' => $this->level,
            'goal' => $this->goal,
            'duration' => $this->duration,
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
            'instructions' => $this->instructions,
            'is_featured' => $this->is_featured,
            'content' => $this->exercises,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.routines.index');
    }

    public function render()
    {
        return view('livewire.routines.create');
    }
}
