<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlamatValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_with_numbers_only_alamat_fails()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'jenis_kelamin' => 'Laki-laki',
            'no_telepon' => '08123456789',
            'alamat' => '123456789',  // Only numbers - should fail
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertSessionHasErrors('alamat');
    }

    public function test_register_with_letters_and_numbers_alamat_succeeds()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'jenis_kelamin' => 'Laki-laki',
            'no_telepon' => '08123456789',
            'alamat' => 'Jalan 123 Bandung',  // Has letters - should pass
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');
    }

    public function test_register_with_only_letters_alamat_succeeds()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'jenis_kelamin' => 'Laki-laki',
            'no_telepon' => '08123456789',
            'alamat' => 'Jalan Pendidikan Bandung',  // Only letters and spaces - should pass
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');
    }

    public function test_register_with_empty_alamat_fails()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'jenis_kelamin' => 'Laki-laki',
            'no_telepon' => '08123456789',
            'alamat' => '',  // Empty - should fail
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertSessionHasErrors('alamat');
    }

    public function test_register_alamat_with_special_characters_and_letters()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'jenis_kelamin' => 'Laki-laki',
            'no_telepon' => '08123456789',
            'alamat' => 'Jl. Merdeka No. 123, Bandung',  // Has letters and special chars - should pass
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');
    }
}
