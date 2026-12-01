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
        'jenjang' => 'S1',
        'akreditasi' => 'Unggul',
        'keterangan' => 'Program sarjana',
    ]);

    $response->assertRedirectToRoute('jurusan.index');
    $this->assertDatabaseHas('jurusans', [
        'kode' => str_repeat('A', 20),
        'nama' => 'Teknik Informatika',
        'jenjang' => 'S1',
        'akreditasi' => 'Unggul',
        'keterangan' => 'Program sarjana',
    ]);

    $this->get(route('jurusan.index'))
        ->assertSee(str_repeat('A', 20))
        ->assertSee('Teknik Informatika');
});

it('shows and updates a jurusan using its kode', function () {
    $jurusan = Jurusan::create([
        'kode' => 'TI',
        'nama' => 'Teknik Informatika',
    ]);

    $this->get(route('jurusan.edit', $jurusan))
        ->assertSee('name="kode"', false)
        ->assertSee('value="TI"', false);

    $response = $this->put(route('jurusan.update', $jurusan), [
        'kode' => 'TIF',
        'nama' => 'Teknik Informatika Baru',
        'jenjang' => 'S1',
        'akreditasi' => 'Unggul',
        'keterangan' => 'Program sarjana',
    ]);

    $response->assertRedirectToRoute('jurusan.index');
    $this->assertDatabaseHas('jurusans', [
        'id' => $jurusan->id,
        'kode' => 'TIF',
        'nama' => 'Teknik Informatika Baru',
        'jenjang' => 'S1',
        'akreditasi' => 'Unggul',
        'keterangan' => 'Program sarjana',
    ]);
});

it('allows keeping the current kode while updating a jurusan', function () {
    $jurusan = Jurusan::create([
        'kode' => 'TI',
        'nama' => 'Teknik Informatika',
    ]);

    $response = $this->put(route('jurusan.update', $jurusan), [
        'kode' => 'TI',
        'nama' => 'Teknik Informatika Baru',
        'jenjang' => 'S1',
        'akreditasi' => 'Unggul',
    ]);

    $response->assertRedirectToRoute('jurusan.index');
    $this->assertDatabaseHas('jurusans', [
        'id' => $jurusan->id,
        'kode' => 'TI',
        'nama' => 'Teknik Informatika Baru',
    ]);
});

it('rejects a kode already used by another jurusan', function () {
    $jurusan = Jurusan::create([
        'kode' => 'TI',
        'nama' => 'Teknik Informatika',
    ]);

    Jurusan::create([
        'kode' => 'SI',
        'nama' => 'Sistem Informasi',
    ]);

    $response = $this->from(route('jurusan.edit', $jurusan))
        ->put(route('jurusan.update', $jurusan), [
            'kode' => 'SI',
            'nama' => 'Teknik Informatika Baru',
        ]);

    $response->assertInvalid([
        'kode' => 'The kode has already been taken.',
    ]);
    $this->assertDatabaseHas('jurusans', [
        'id' => $jurusan->id,
        'kode' => 'TI',
        'nama' => 'Teknik Informatika',
    ]);
});
