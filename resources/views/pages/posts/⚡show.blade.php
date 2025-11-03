<?php

use Livewire\Component;

new class extends Component {
    public string $name = 'Show Post';
};
?>

<div class="space-y-4">
    <div x-data="counter">
        <flux:heading>Alpine Js Counter</flux:heading>
        <flux:text x-text="count"/>
        <flux:button @click="increment">Increment</flux:button>
    </div>
    <div class="flex items-center justify-between gap-4">
        <flux:button wire:click="$js.doSomething()">Click Me and Check console</flux:button>
        <flux:link href="{{ route('posts.list') }}">Post List</flux:link>
    </div>
</div>

@script
<script>
    // work only when the script is wraped in  @ script tag
    Alpine.data('counter', () => ({
        count: 0,
        increment() {
            this.count++
        }
    }))

    // work in both cases with or with @ script tag
    // this.js.doSomething = function (e) {
    //     console.log(this.name);
    //     console.log(this.$wire.name)
    //     console.log($wire.name)
    // }

    // work only when the script is wraped in @ script tag
    $wire.js.doSomething = function (e) {
        console.log(this.name);
        console.log(this.$wire.name)
        console.log($wire.name)
    }

</script>
@endscript
