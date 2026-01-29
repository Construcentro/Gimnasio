<?php

namespace App\Livewire\Routines;

use App\Models\Routine;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class Edit extends Component
{
    use WithFileUploads;

    public Routine $routine;
    public $name;
    public $level;
    public $goal;
    public $duration;
    public $instructions;
    public $media;
    public $currentMedia;
    public $is_featured;
    public $exercises = [];

    public function mount(Routine $routine)
    {
        $this->routine = $routine;
        $this->name = $routine->name;
        $this->level = $routine->level;
        $this->goal = $routine->goal;
        $this->duration = $routine->duration;
        $this->instructions = $routine->instructions;
        $this->currentMedia = $routine->media_path;
        $this->is_featured = $routine->is_featured;
        $this->exercises = $routine->content ?: [];

        if (empty($this->exercises)) {
            $this->addExercise();
        }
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

        $mediaPath = $this->routine->media_path;
        $mediaType = $this->routine->media_type;

        if ($this->media) {
            // Delete old media if exists
            if ($this->routine->media_path) {
                Storage::disk('public')->delete($this->routine->media_path);
            }

            $mediaPath = $this->media->store('routines', 'public');
            $mimeType = $this->media->getMimeType();
            $mediaType = str_starts_with($mimeType, 'video/') ? 'video' : 'image';
        }

        $this->routine->update([
            'name' => $this->name,
            'level' => $this->level,
            'goal' => $this->goal,
            'duration' => $this->duration,
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
            'instructions' => $this->instructions,
            'is_featured' => $this->is_featured,
            'content' => $this->exercises,
        ]);

        return redirect()->route('admin.routines.index');
    }

    public function render()
    {
        return view('livewire.routines.edit');
    }
}
