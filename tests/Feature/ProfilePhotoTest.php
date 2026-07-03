<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Volt\Volt;

test('un usuario puede subir una foto de perfil', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $photo = UploadedFile::fake()->image('avatar.jpg');

    Volt::actingAs($user)
        ->test('settings.profile')
        ->set('photo', $photo)
        ->call('updatePhoto');

    $user->refresh();

    expect($user->profile_photo_path)->not->toBeNull();
    Storage::disk('public')->assertExists($user->profile_photo_path);
    expect($user->profilePhotoUrl())->toContain($user->profile_photo_path);
});

test('un usuario puede quitar su foto de perfil', function () {
    Storage::fake('public');

    $path = UploadedFile::fake()->image('avatar.jpg')->store('profile-photos', 'public');
    $user = User::factory()->create(['profile_photo_path' => $path]);

    Volt::actingAs($user)
        ->test('settings.profile')
        ->call('removePhoto');

    $user->refresh();

    expect($user->profile_photo_path)->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('rechaza archivos que no son imágenes válidas', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $file = UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf');

    Volt::actingAs($user)
        ->test('settings.profile')
        ->set('photo', $file)
        ->call('updatePhoto')
        ->assertHasErrors(['photo']);
});
