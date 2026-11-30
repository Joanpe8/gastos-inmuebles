<?php

namespace App\Application\Commands\CreateProperty;

use App\Models\Property;

class CreatePropertyHandler
{
    public function handle(CreatePropertyCommand $command): Property
    {
        return Property::create([
            'cadastral_reference' => $command->cadastralReference,
            'address' => $command->address,
        ]);
    }
}
