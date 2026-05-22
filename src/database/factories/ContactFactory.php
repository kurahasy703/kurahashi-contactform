<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'category_id' => $this->faker->numberBetween(1, 5),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'gender' => $this->faker->numberBetween(1, 3), // 1:男性, 2:女性, 3:その他 [4]
            'email' => $this->faker->safeEmail(),
            'tel' => $this->faker->numerify('#####'), // 5桁までの数字という仕様に注意 [4]
            'address' => $this->faker->address(),
            'building' => $this->faker->secondaryAddress(),
            'detail' => $this->faker->realText(120), // 120文字以内 [4]   
        ];
    }
}
