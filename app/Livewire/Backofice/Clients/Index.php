<?php

namespace App\Livewire\Backofice\Clients;

use App\Models\Client;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Index extends Component
{
    public $name, $email, $ccphone = "+221", $phone, $type;
    public $choosed_client;
    public $finished;

    public function choose($reference)
    {

        $client = Client::where('reference', $reference)->first();
        if ($client) {
            $this->choosed_client = $client;
            $this->name = $client->name;
            $this->email = $client->email;
            $this->phone = $client->phone;
            $this->type = $client->type;

        }
    }

    public function store()
    {
        $client = $this->choosed_client;
        $msg = 'Client mise a jour avec succès';
        if (!$client){
            $client = new Client();
            $client->reference = uniqid();
            $msg = 'Client ajouté avec succès';
        }

        $client->type = $this->type;
        $client->name = $this->name;
        $client->email = $this->email;
        $client->phone = $this->phone;
        $client->ccphone = $this->ccphone;
        $client->save();

        Session::flash('success', $msg);

        $this->finished = true;
    }

    public function clear()
    {
        $this->reset('name', 'email', 'phone', 'type', 'choosed_client',  'finished');
    }



    public function destroy()
    {
        $client = $this->choosed_client;
        if ($client){
            $client->delete();
        }
        Session::flash('success', 'Client supprimé avec succès');

        $this->finished = true;
    }


    public function render()
    {
        $clients = Client::latest()->get();
        return view('livewire.backofice.clients.index', compact('clients'));
    }
}
