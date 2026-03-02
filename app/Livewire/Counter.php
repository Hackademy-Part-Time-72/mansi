<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $count = 0;
    public $random = 10;
    public $frase = 'ciao';
    public $status = true;

    public function increment()
    {
        $this->count++;
    }

    public function incrementCustom($int)
    {
        $this->count += $int;
    }

    public function incrementDynamic()
    {
        $this->count += $this->random;
    }


    public function decrement()
    {
        if ($this->count > 0) {
            $this->count--;
        }
    }


    public function showHide()
    {
        if ($this->status) {
            $this->status = false;
        } else {
            $this->status = true;
        }
        //$this->status = !$this->status;
    }
    public function render()
    {
        return view('livewire.counter');
    }
}
