<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Button extends Component
{

    public $type;

    public $name;

    public $value;

    public $text;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($text='submit',$type='submit',$name='submit',$value='submit')
    {
        $this->type=$type;
        $this->name=$name;
        $this->value=$value;
        $this->text=$text;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.button');
    }
}
