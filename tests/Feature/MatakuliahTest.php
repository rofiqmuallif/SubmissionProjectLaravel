<?php

use App\Models\Matakuliah;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the form and all required matakuliah inputs', function () {
    $this->get(route('matakuliah.create'))
        ->assertSee('name="kode_matakuliah"', false)
        ->assertSee('name="nama_matakuliah"', false)
        ->assertSee('name="sks"', false)
        ->assertSee('min="1"', false)
        ->assertSee('max="6"', false);
});

it('shows the requested columns and saved matakuliah on the index page', function () {
    $matakuliah = Matakuliah::create([
        'kode_matakuliah' => 'IF101',
        'nama_matakuliah' => 'Algoritma dan Pemrograman',
        'sks' => 3,
    ]);

    $this->get(route('matakuliah.index'))
        ->assertSee('Nomor')
        ->assertSee('Kode Mata Kuliah')
        ->assertSee('Nama Mata Kuliah')
        ->assertSee('<th>SKS</th>', false)
        ->assertSee('<th>Aksi</th>', false)
        ->assertSee('IF101')
        ->assertSee('Algoritma dan Pemrograman')
        ->assertSee('<td>3</td>', false)
        ->assertSee(route('matakuliah.show', $matakuliah), false)
        ->assertSee('Detail');
});

it('shows details and timestamps for the selected matakuliah', function () {
    $this->travelTo(now()->setDate(2026, 1, 2)->setTime(3, 4, 5));

    $matakuliah = Matakuliah::create([
        'kode_matakuliah' => 'IF101',
        'nama_matakuliah' => 'Algoritma dan Pemrograman',
        'sks' => 3,
    ]);

    $this->travelTo(now()->addHour());
    $matakuliah->nama_matakuliah = 'Algoritma dan Pemrograman Lanjut';
    $matakuliah->save();

    $this->get(route('matakuliah.show', $matakuliah))
        ->assertSee('Kode Mata Kuliah')
        ->assertSee('IF101')
        ->assertSee('Nama Mata Kuliah')
        ->assertSee('Algoritma dan Pemrograman Lanjut')
        ->assertSee('Jumlah SKS')
        ->assertSee('3')
        ->assertSee('Tanggal Dibuat')
        ->assertSee('02-01-2026 03:04:05')
        ->assertSee('Tanggal Diperbarui')
        ->assertSee('02-01-2026 04:04:05');
});

it('returns not found when the matakuliah ID does not exist', function () {
    $this->get(route('matakuliah.show', 999))
        ->assertNotFound();
});

it('shows required errors when all matakuliah inputs are empty', function () {
    $response = $this->from(route('matakuliah.create'))
        ->post(route('matakuliah.store'), [
            'kode_matakuliah' => '',
            'nama_matakuliah' => '',
            'sks' => '',
        ]);

    $response->assertInvalid([
        'kode_matakuliah' => 'The kode matakuliah field is required.',
        'nama_matakuliah' => 'The nama matakuliah field is required.',
        'sks' => 'The sks field is required.',
    ]);
});

it('rejects a duplicate kode matakuliah', function () {
    Matakuliah::create([
        'kode_matakuliah' => 'IF101',
        'nama_matakuliah' => 'Algoritma dan Pemrograman',
        'sks' => 3,
    ]);

    $response = $this->from(route('matakuliah.create'))
        ->post(route('matakuliah.store'), [
            'kode_matakuliah' => 'IF101',
            'nama_matakuliah' => 'Struktur Data',
            'sks' => 4,
        ]);

    $response->assertInvalid([
        'kode_matakuliah' => 'The kode matakuliah has already been taken.',
    ]);
});

it('rejects invalid sks values', function (mixed $sks, string $message) {
    $response = $this->from(route('matakuliah.create'))
        ->post(route('matakuliah.store'), [
            'kode_matakuliah' => 'IF101',
            'nama_matakuliah' => 'Algoritma dan Pemrograman',
            'sks' => $sks,
        ]);

    $response->assertInvalid([
        'sks' => $message,
    ]);
})->with([
    'below the minimum' => [0, 'The sks field must be at least 1.'],
    'above the maximum' => [7, 'The sks field must not be greater than 6.'],
    'fractional number' => [1.5, 'The sks field must be an integer.'],
    'non-numeric value' => ['abc', 'The sks field must be an integer.'],
]);

it('creates a matakuliah with a valid kode, name, and sks', function () {
    $this->post(route('matakuliah.store'), [
        'kode_matakuliah' => 'IF101',
        'nama_matakuliah' => 'Algoritma dan Pemrograman',
        'sks' => 6,
    ])->assertRedirectToRoute('matakuliah.index');

    $this->assertDatabaseHas('matakuliah', [
        'kode_matakuliah' => 'IF101',
        'nama_matakuliah' => 'Algoritma dan Pemrograman',
        'sks' => 6,
    ]);
});
