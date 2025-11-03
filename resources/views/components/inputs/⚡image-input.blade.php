<?php

use Illuminate\Http\UploadedFile;
use Livewire\Attributes\Modelable;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public ?UploadedFile $image = null;
    public string $path = 'assets';
    #[Modelable]
    public ?string $filePath = null;

    public function updatedImage()
    {
        $path = $this->image->store($this->path);
        $this->filePath = $path;
    }
};
?>

<div class="flex items-center gap-x-2">
    <img class="size-24 shrink-0" src="{{ $image?->temporaryUrl() }}">
    <input wire:model="image" type="file" accept="image/*">
</div>
