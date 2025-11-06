<?php

namespace Database\Factories;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\Categories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{

    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     * 
     * 
     */
    
    public function definition(): array
    {
       
            //Ambil Random waller dan category
          
            $wallet = Wallet::inRandomOrder()->first();
            $category = Categories::inRandomOrder()->first();
     
             //  tentukan amount berdasarkan type category
            $amount = $category && $category->type === 'income'
            ? $this->faker->numberBetween(1000000, 20000000) 
            : $this->faker->numberBetween(10000, 500000);
     
            return [    
                    'wallet_id' => $wallet ? $wallet->id : Wallet::factory(),
                    'category_id' => $category ? $category->id : Categories::factory(),
                    'amount' => $amount,
                    'description' => $this->faker->sentence(6),
                    'transaction_date' => $this->faker->dateTimeBetween('-9 months', 'now')
                    
            ];

    }

    public function income()
    {
        return $this->state(function ()
    {
        $category = Categories::where('type', 'income')->inRandomOrder()->first();
        return [
            'category_id' => $category ? $category->id : Categories::factory()->state(['type' => 'income']),
            'amount' => $this->faker->numberBetween(1000000, 20000000),];

    });
    }

    public function expense()
    {
        return $this->state(function ()
    {
        $category = Categories::where('type', 'expense')->inRandomOrder()->first();

        return [
            'category_id' => $category ? $category->id : Categories::factory()->state(['type' => 'expense']),
            'amount' => $this->faker->numberBetween(10000, 500000),

        ];
    });
    }

    public function thisMonth()
    {
        return $this->state(function (){
            return [
               'transaction_date' => $this->faker->dateTimeBetween('first day of this month', 'now'),

            ];
        });
    }

    public function lastMonth()
    {
        return $this->state(function ()
        
        {
            return [
                'transaction_date' => $this->faker->dateTimeBetween('first day of last month', 'last day of last month'),
            ];
        });
        
    }
}


