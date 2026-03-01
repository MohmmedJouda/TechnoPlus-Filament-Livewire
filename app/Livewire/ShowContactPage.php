<?php

namespace App\Livewire;

use App\Mail\ContactEmail;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ShowContactPage extends Component
{
    public $name = "";
    public $email = "";
    public $message = "";
    protected $rules = [
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ];
    public function submit()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);
        $mailData = [
            'subject' => 'New Contact Message',
            'name' => $this->name,
            'email' => $this->email,
            'message' => $this->message,
        ];
        Mail::to('admin@example.com')->send(new ContactEmail($mailData));
        $this->reset(['name', 'email', 'message']);
        session()->flash('success', 'Your message has been sent successfully!');
    }

    public function render()
    {
        return view('livewire.show-contact-page');
    }
}
