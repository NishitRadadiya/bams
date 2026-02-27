<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Select extends Component
{
	public $name;
	public $lable;
	public $required;

    public $id;
	/**
	 * Create a new component instance.
	 *
	 * @return void
	 */
	public function __construct($lable, $name,$id=null, $required  = true)
	{
		$this->lable    = $lable;
		$this->name     = $name;
		$this->required  = $required;
        $this->id=$id;
	}

	/**
	 * Get the view / contents that represent the component.
	 *
	 * @return \Illuminate\Contracts\View\View|\Closure|string
	 */
	public function render()
	{
		return view('components.select');
	}
}
