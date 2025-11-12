<?php

namespace App\Livewire;

use App\Models\Option;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\Poll;
class ShowPoll extends Component
{
    #[On('pollCreated')]
    public function render()
    {
        $polls = Poll::with('options.votes')->latest()->get();
        return view('livewire.show-poll',['polls'=>$polls]);
    }
    public function voteOption(Option $option){
        $option->votes()->create();
    }
}
