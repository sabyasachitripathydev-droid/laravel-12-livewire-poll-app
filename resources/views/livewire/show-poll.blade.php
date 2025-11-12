<div class="bg-white p-4 border border-slate-400 rounded-md mt-4">
    <h1 class="font-semibold text-center text-xl text-slate-400 mb-5">Active Poles</h1>
    @forelse($polls as $poll)
        <div class="mb-6 border border-slate-300 p-4 rounded-md bg-blue-50">
            <h1 class="font-semibold text-slate-700 text-2xl mb-4">{{$poll->title}}</h1>
            @foreach ( $poll->options as $option)
                <div class="text-slate-700 flex space-x-4 items-center text-sm mb-2">
                    <div>{{$option->name}} <span class="font-light">({{$option->votes->count()}})</span></div>
                    <div>
                        <button wire:click="voteOption({{$option->id}})" class="border border-slate-400 py-1 px-2 text-xs rounded-sm shadow-sm font-semibold">Vote</button>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <div class="text-slate-300 text-center text-xs">No polls to show</div>
    @endforelse
</div>
