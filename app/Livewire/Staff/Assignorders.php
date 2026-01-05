<?php

namespace App\Livewire\Staff;
use App\Models\assignorders as ass;
use Livewire\Component;

class Assignorders extends Component
{
     public function render()
    {
        $assignedOrders = ass::all();

        return view('livewire.staff.assignorders', [
            'assignedOrders' => $assignedOrders,
        ]);
    }

}
