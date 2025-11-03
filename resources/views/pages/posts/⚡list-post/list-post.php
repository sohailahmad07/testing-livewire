<?php

use App\Models\Post;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    //
    #[Validate([
        'files' => ['required', 'array'],
        'files.*' => ['required', 'array', 'min:3'],
        'files.*.id' => ['integer', 'required'],
        'files.*.file' => ['required', 'image'],
        'files.*.progress' => ['required', 'integer'],
        'files.*.name' => ['required', 'string']
    ])]
    public array $files = [];
    public string $title = 'Hello world';
    public string $description = '';
    public ?string $image = null;

    public function updatedFiles()
    {
        $this->skipRender();
    }

    public function store()
    {
        dd($this->image);
    }

    #[Computed]
    public function posts()
    {
        return Post::paginate(25);
    }
};
