<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('app:user')]
#[Description('Créer le compte unique de l\'application, ou changer son mot de passe')]
class CreateUser extends Command
{
    public function handle(): int
    {
        $user = User::query()->first();

        $data = [
            'name' => $this->ask('Votre prénom', $user?->name),
            'email' => $this->ask('Votre adresse e-mail', $user?->email),
            'password' => $this->secret('Mot de passe (8 caractères minimum)'),
            'password_confirmation' => $this->secret('Confirmez le mot de passe'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user ??= new User;
        $user->fill($validator->safe()->only(['name', 'email', 'password']))->save();

        $this->info('Compte enregistré.');

        return self::SUCCESS;
    }
}
