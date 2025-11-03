<div>
    {{--Uncomment to see the alpine js error --}}
    {{--    <div x-data="counter">--}}
    {{--        <flux:heading>Alpine Js Counter</flux:heading>--}}
    {{--        <flux:text x-text="count"/>--}}
    {{--        <flux:button @click="increment">Increment</flux:button>--}}
    {{--    </div>--}}
    <div class="flex items-center justify-between gap-4">
        <flux:button wire:click="$js.doSomething()">Click Me and Check console</flux:button>
        <flux:link href="{{ route('posts.show') }}">Show Post</flux:link>
    </div>
</div>
