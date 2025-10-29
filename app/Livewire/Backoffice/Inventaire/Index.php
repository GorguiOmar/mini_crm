<?php
namespace App\Livewire\Backoffice\Inventaire;

use App\Models\item;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // Propriétés pour les champs du formulaire
    public $name, $type, $price, $stock, $image;

    // Propriétés pour la gestion des modales et des actions
    public $choosed_item = null;
    public $finished = false;
    public $search = '';
    public $sortBy = 'name';

    // Méthode pour sélectionner un article à modifier ou supprimer
    public function choose($id = null)
    {
        $this->resetErrorBag();
        $this->finished = false;

        if ($id) {
            $item = item::find($id);
            if ($item) {
                $this->choosed_item = $item;
                $this->name = $item->name;
                $this->type = $item->type;
                $this->price = $item->price;
                $this->stock = $item->stock;
                $this->image = $item->image;
            }
        } else {
            $this->choosed_item = null;
            $this->reset(['name', 'type', 'price', 'stock', 'image']);
        }
    }

    // Méthode pour enregistrer ou mettre à jour un article
    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string',
        ]);

        if ($this->choosed_item) {
            // Mise à jour de l'article existant
            $this->choosed_item->update([
                'name' => $this->name,
                'type' => $this->type,
                'price' => $this->price,
                'stock' => $this->stock,
                'image' => $this->image,
            ]);
            session()->flash('success', 'Article mis à jour avec succès.');
        } else {
            // Création d'un nouvel article
            item::create([
                'name' => $this->name,
                'type' => $this->type,
                'price' => $this->price,
                'stock' => $this->stock,
                'image' => $this->image,
            ]);
            session()->flash('success', 'Article ajouté avec succès.');
        }

        $this->finished = true;
    }

    // Méthode pour supprimer un article
    public function destroy()
    {
        if ($this->choosed_item) {
            $this->choosed_item->delete();
            session()->flash('success', 'Article supprimé avec succès.');
            $this->finished = true;
        }
    }

    // Méthode pour réinitialiser les champs
    public function clear()
    {
        $this->reset(['name', 'type', 'price', 'stock', 'image', 'choosed_item', 'finished']);
        $this->resetErrorBag();
    }

    // Méthode pour afficher la liste des articles
    public function render()
    {
        $items = item::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('type', 'like', '%' . $this->search . '%');
            })
            ->when($this->sortBy, function ($query) {
                $query->orderBy($this->sortBy);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.backoffice.inventaire.index', compact('items'));
    }
}
