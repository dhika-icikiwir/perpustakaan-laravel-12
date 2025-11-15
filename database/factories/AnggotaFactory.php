<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AnggotaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_anggota' => $this->faker->unique()->numerify('A###'),
            'nama' => $this->faker->name(),
            'jenis_kelamin' => $this->faker->randomElement(['laki laki', 'perempuan']),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->date('Y-m-d', '2010-01-01'),
            'telepon' => $this->faker->numerify('08##########'),
            'alamat' => $this->faker->address(),
        ];
    }
}
