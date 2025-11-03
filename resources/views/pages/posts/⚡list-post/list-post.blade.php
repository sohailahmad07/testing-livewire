<div>
    <div x-data="counter">
        <flux:text x-text="count"/>
        <flux:button @click="increment">Increment</flux:button>
    </div>
    <div class="flex items-center justify-between gap-4">
        <flux:heading>Posts</flux:heading>
        <flux:modal.trigger name="create-post">
            <flux:button>Create Post</flux:button>
        </flux:modal.trigger>
        <flux:link href="{{ route('posts.show') }}">Show Post</flux:link>
    </div>


    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-800 border border-gray-700 rounded-lg shadow-sm">
            <thead class="bg-gray-900">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Title</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Description
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Actions</th>
            </tr>
            </thead>
            <tbody class="bg-gray-800 divide-y divide-gray-700">
            @foreach($this->posts as $post)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $post->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">{{ $post->title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-200">{{ Str::limit($post->description, 50) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">{{ $post->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex gap-2">
                            <flux:button size="sm" variant="ghost">Edit</flux:button>
                            <flux:button size="sm" variant="danger">Delete</flux:button>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <flux:modal name="create-post" class="w-96">
        <div class="space-y-4">
            <flux:heading>Create Post</flux:heading>
            <form class="space-y-2" wire:submit="store">
                <flux:input wire:model="title" type="text" placeholder="Title"/>
                <flux:textarea wire:model="description" label="Description" placeholder="Description..."/>
                {{--                @island(name:'image')--}}
                <livewire:inputs.image-input wire:model="image"/>
                {{--                @endisland--}}
                <input type="file" multiple @input="$js.uploadFiles($event)" accept="image/*">

                <template x-for="file in $wire.files" :key="file.id">
                    <div class="flex items-center flex-nowrap">
                        <flux:text class="line-clamp-1" x-text="file.name"></flux:text>
                        <flux:text class="shrink-0 w-10" x-text="file.progress"></flux:text>
                    </div>
                </template>
                <flux:button type="submit">Create</flux:button>
            </form>
        </div>
    </flux:modal>
</div>
