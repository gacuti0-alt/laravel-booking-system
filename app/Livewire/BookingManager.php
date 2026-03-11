<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Booking;
use App\Models\Property;

class BookingManager extends Component
{
    public Property $property;

    public $start_date;
    public $end_date;

    public function book()
    {
        $this->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        $exists = Booking::where('property_id', $this->property->id)
            ->whereDate('start_date', '<=', $this->end_date)
            ->whereDate('end_date', '>=', $this->start_date)
            ->exists();

        if ($exists) {
            session()->flash('error', 'This property is already booked for these dates.');
            return;
        }

        Booking::create([
            'user_id' => auth()->id(),
            'property_id' => $this->property->id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ]);

        session()->flash('success', 'Booking created successfully!');

        $this->reset(['start_date','end_date']);
    }

    public function render()
    {
        return view('livewire.booking-manager');
    }
}