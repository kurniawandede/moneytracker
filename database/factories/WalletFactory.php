<?php

namespace Database\Factories;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Wallet>
 */
class WalletFactory extends Factory
{
    protected $model = Wallet::class; 
    
    public function definition(): array
    {
        return [
            'name_wallet' => $this->faker->randomElement(['BCA', 'Mandiri', 'BNI']),
            'no_rekening' => $this->faker->numerify('##########'),
            'total_saldo' => $this->faker->randomFloat(2, 100000, 10000000),
        ];
    }
}























