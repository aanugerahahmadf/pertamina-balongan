<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contact;

class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'email' => $this->faker->email,
            'whatsapp' => $this->faker->phoneNumber,
            'address' => $this->faker->address,
            'instagram' => $this->faker->userName,
            'facebook' => $this->faker->userName,
            'linkedin' => $this->faker->userName,
            'position' => $this->faker->jobTitle,
            'department' => $this->faker->word,
            'phone' => $this->faker->phoneNumber,
            'notes' => $this->faker->sentence,
        ];
    }
}
