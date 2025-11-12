<div>
    <div class="bg-white p-4 border border-slate-400 rounded-md">
        <h1 class="font-semibold text-center text-xl text-slate-400">Create Poll</h1>
        <form wire:submit="storePoll">
            <div class="grid mb-1">
                <label for="title" class="font-semibold">Title:</label>
                <input wire:model.live.debounce.500ms="title" type="text" id="title" class="border border-slate-600 rounded-md focus:border-2"/>
            </div>
            <div class="mb-4">
                @error('title')
                    <span class="text-sm text-red-500">{{$message}}</span>
                @enderror
            </div>
            <div class="mb-4">
                <button wire:click="createOption" class="border border-slate-400 py-1 px-2 text-xs rounded-sm shadow-sm font-semibold">Add options</button>
                @error('options')
                    <span class="text-sm text-red-500">{{$message}}</span>
                @enderror
            </div>
            <div class="mb-4">
                @foreach ($options as $index=>$option)
                    <div class="mb-1 flex space-x-6">
                        <input wire:model.live="options.{{$index}}" type="text" class="border border-slate-600 rounded-md focus:border-2"/>
                        @if($index !== 0)
                        <button type="button" wire:click="removeOption({{$index}})" class="border border-slate-400 py-1 px-2 text-xs rounded-sm shadow-sm font-semibold">Remove Option</button>
                        @endif
                        <div>{{$option}}</div>
                    </div>
                    <div class="mb-4">
                        @error("options.$index")
                            <span class="text-sm text-red-500">{{$message}}</span>
                        @enderror
                    </div>
                @endforeach
            </div>
            <div class="text-center mb-4">
                <button type="submit" name="submit" class="border border-slate-400 py-1 px-2 rounded-sm shadow-sm font-semibold">Create</button>
            </div>
        </form>
    </div>

</div>
