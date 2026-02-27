<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Input extends Component
{

    public $lable;

    public $type;

    public $name;

    public $placeholder;

    public $required;

    public $value;

    public $id;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($lable,$name,$required=true,$value=null,$type='text',$id=null,$placeholder=null)
    {
        $this->lable=$lable;
        $this->name=$name;
        $this->required=$required;
        $this->value=$value;
        $this->type=$type;
        $this->id=$id;
        $this->placeholder=$placeholder;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.input');
    }
}
