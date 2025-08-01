<?php

namespace App\Livewire;

use App\Services\PocketBaseService;
use Livewire\Component;
use Livewire\WithFileUploads;

class PocketBaseManager extends Component
{
    use WithFileUploads;

    public $records = [];
    public $name, $email, $password, $record_id;
    public $cover_image;
    public $perPage = 10;
    public $page = 1;
    public $total = 0;
    public $isEditing = false;
    public $isLoading = false;

    protected $rules = [
        'name' => 'required|string',
        'email' => 'required|email',
        'password' => 'required|string|min:6',
        'cover_image' => 'nullable|image|max:1024',
    ];

    public function mount()
    {
        $this->loadRecords();
    }

    public function loadRecords()
    {
        $this->isLoading = true;
        $response = PocketBaseService::fetchAllRecords([
            'page' => $this->page,
            'perPage' => $this->perPage
        ]);
        $this->records = $response['items'] ?? [];
        $this->total = $response['total'] ?? 0;
        $this->isLoading = false;
    }

    public function save()
    {
        try {
            $this->validate();

            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password,
                'passwordConfirm' => $this->password,
            ];

            if ($this->isEditing && $this->record_id) {
                PocketBaseService::updateRecord($this->record_id, $data, $this->cover_image);
                session()->flash('message', 'Record updated successfully!');
            } else {
                PocketBaseService::createRecord($data, $this->cover_image);
                session()->flash('message', 'Record created successfully!');
            }

            $this->resetForm();
            $this->loadRecords();
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $record = PocketBaseService::fetchRecord($id);
        $this->record_id = $record['id'];
        $this->name = $record['name'] ?? '';
        $this->email = $record['email'] ?? '';
        $this->isEditing = true;
    }

    public function delete($id)
    {
        try {
            PocketBaseService::deleteRecord($id);
            session()->flash('message', 'Record deleted successfully!');
            $this->loadRecords();
        } catch (\Exception $e) {
            session()->flash('error', 'Delete failed: ' . $e->getMessage());
        }
    }

    public function resetForm()
    {
        $this->reset(['name', 'email', 'password', 'cover_image', 'isEditing', 'record_id']);
    }

    public function render()
    {
        return view('livewire.pocket-base-manager');
    }
}
