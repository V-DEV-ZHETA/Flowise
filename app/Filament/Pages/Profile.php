<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class Profile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static string $view = 'filament.pages.profile';

    protected static ?string $navigationLabel = 'Pengaturan Akun';

    protected static ?string $title = 'Pengaturan Akun';

    protected static ?int $navigationSort = 99;

    public ?array $data = [];

    public function mount(): void
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Profil')
                    ->description('Perbarui informasi profil dan alamat email akun Anda.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255)
                            ->autofocus(),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->rules([
                                function () {
                                    return function (string $attribute, $value, \Closure $fail) {
                                        $user = \Illuminate\Support\Facades\Auth::user();
                                        $existingUser = \App\Models\User::where('email', $value)
                                            ->where('id', '!=', $user->id)
                                            ->first();
                                        
                                        if ($existingUser) {
                                            $fail('Email ini sudah digunakan oleh akun lain.');
                                        }
                                    };
                                },
                            ]),
                    ])
                    ->columns(2),

                Section::make('Ubah Password')
                    ->description('Biarkan kosong jika tidak ingin mengubah password.')
                    ->schema([
                        TextInput::make('current_password')
                            ->label('Password Saat Ini')
                            ->password()
                            ->revealable()
                            ->currentPassword()
                            ->dehydrated(false),

                        TextInput::make('password')
                            ->label('Password Baru')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->rules([Password::defaults()])
                            ->dehydrated(fn ($state) => filled($state))
                            ->confirmed(),

                        TextInput::make('password_confirmation')
                            ->label('Konfirmasi Password Baru')
                            ->password()
                            ->revealable()
                            ->dehydrated(false),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $user = \Illuminate\Support\Facades\Auth::user();

        // Update profile information
        $user->name = $data['name'];
        $user->email = $data['email'];

        // Update password if provided
        if (!empty($data['password'])) {
            // Verify current password
            if (empty($data['current_password']) || !Hash::check($data['current_password'], $user->password)) {
                Notification::make()
                    ->title('Password saat ini tidak benar')
                    ->danger()
                    ->send();
                return;
            }

            $user->password = Hash::make($data['password']);
        }

        $user->save();

        Notification::make()
            ->title('Profil berhasil diperbarui')
            ->success()
            ->send();

        // Refresh form with new data
        $this->form->fill([
            'name' => $user->fresh()->name,
            'email' => $user->fresh()->email,
        ]);
    }

    protected function getForms(): array
    {
        return [
            'form',
        ];
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save')
                ->color('primary'),
        ];
    }
}