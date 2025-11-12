<?php

namespace App\Livewire;

use App\Models\Poll;
use Livewire\Component;

class CreatePoll extends Component
{
    public string $title = '';
    public array $options = [];
    protected $rules = [
        'title' => 'required|string|min:3|max:10',
        'options' => 'required|array|min:1',
        'options.*' => 'required|string|min:4|max:10'
    ];
    protected $messages = [
        'options.*' =>'option is required to be from 4 to 10 characters',
    ];
    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }
    public function render()
    {
        return view('livewire.create-poll');
    }
    public function handleClick(){
        $this->title = "newly updated text";
    }
    public function storePoll(){
        $this->validate();
        Poll::create([
            'title' => $this->title
        ])->options()->createMany(collect($this->options)->map(fn($option)=>['name'=>$option])->toArray());
        $this->reset(['title','options']);
        $this->dispatch('pollCreated');

    }
    public function createOption() {
        array_push($this->options,'');
    }
    public function removeOption($index){
        unset($this->options[$index]);
        $this->options = array_values($this->options);
    }
}
