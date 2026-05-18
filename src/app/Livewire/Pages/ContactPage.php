<?php

namespace App\Livewire\Pages;

use App\Models\Contact;
use Livewire\Component;

class ContactPage extends Component
{
    public string $name = '';
    public string $email = '';
    public string $subject = '';
    public string $message = '';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subjek wajib diisi.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter.',
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        Contact::query()->create($validated);

        session()->flash('success', 'Pesan berhasil dikirim. Terima kasih sudah menghubungi saya.');

        $this->reset([
            'name',
            'email',
            'subject',
            'message',
        ]);
    }

    public function render()
    {
        return view('livewire.pages.contact-page')
            ->layout('components.layouts.portfolio', [
                'title' => 'Contact',
            ]);
    }
}