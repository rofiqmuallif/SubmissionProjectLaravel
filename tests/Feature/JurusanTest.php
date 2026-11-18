<?php

use App\Models\Jurusan;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows required errors when kode and nama are empty', function () {
    $response = $this->from(route('jurusan.create'))
        ->post(route('jurusan.store'), [
            'kode' => '',
            'nama' => '',
        ]);

    $response->assertInvalid([
        'kode' => 'The kode field is required.',
        'nama' => 'The nama field is required.',
    ]);
});

it('rejects a kode longer than 20 characters', function () {
    $response = $this->from(route('jurusan.create'))
        ->post(route('jurusan.store'), [
            'kode' => str_repeat('A', 21),
            'nama' => 'Teknik Informatika',
        ]);

    $response->assertInvalid([
        'kode' => 'The kode field must not be greater than 20 characters.',
    ]);
});

it('rejects a duplicate kode', function () {
    Jurusan::create([
        'kode' => 'TI',
        'nama' => 'Teknik Informatika',
    ]);

    $response = $this->from(route('jurusan.create'))
        ->post(route('jurusan.store'), [
            'kode' => 'TI',
            'nama' => 'Teknik Industri',
        ]);

    $response->assertInvalid([
        'kode' => 'The kode has already been taken.',
    ]);
});

it('stores a valid jurusan with a 20-character kode', function () {
    $response = $this->post(route('jurusan.store'), [
        'kode' => str_repeat('A', 20),
        'nama' => 'Teknik Informatika',
    ]);

    $response->assertRedirectToRoute('jurusan.index');
    $this->assertDatabaseHas('jurusans', [
        'kode' => str_repeat('A', 20),
        'nama' => 'Teknik Informatika',
    ]);

    $this->get(route('jurusan.index'))
        ->assertSee(str_repeat('A', 20))
        ->assertSee('Teknik Informatika');
});
