<?php

namespace Database\Factories;

use App\Models\Employer;
use App\Models\JobCategory;
use App\Models\Merchant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Entity>
 */
class EntityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $employer = ["CNEP", "Etat","SONATEL", "SENELEC", "DAKAR DEM DAKAR", "Private Sector", "Self-employed"];
        $jobCategory = ["freelancer","teacher","security","devlopment web" ];
        $city = ["Algiers","oran","constantine","annaba","batna","sétif","blida","tlemcen","béjaïa","skikda"];
        return [
            'merchant_id' => Merchant::factory(),
            'first_name' => fake()->firstName(),
            'familly_name' => fake()->lastName(),
            'phone_number' => fake()->phoneNumber(),
            'neighborhood' => fake()->streetName(),
            'city' => fake()->randomElement($city),
            'postal_code' => fake()->postcode(),
            'job_category' => fake()->randomElement($employer),
            'employer' => fake()->randomElement($employer),
            'salary' => fake()->randomFloat(2, 20000, 200000),
            'ccp' => fake()->numerify('##########'),
        ];
    }
}
