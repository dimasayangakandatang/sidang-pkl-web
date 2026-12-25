<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Role;
use App\Models\Resident;

class ResidentUploadTest extends TestCase
{
    // use RefreshDatabase; // Commented out to avoid wiping the existing database if not desired, but recommended for tests.
    // Since we are in a dev environment, we should be careful about database usage.
    // Ideally we use a separate test database. For now, DatabaseTransactions is used to roll back changes.
    use \Illuminate\Foundation\Testing\DatabaseTransactions;

    public function test_admin_can_upload_ktp_and_kk_when_creating_resident()
    {
        Storage::fake('private_documents');

        $adminRole = Role::where('slug', 'admin')->first();
        if (!$adminRole) {
            $this->markTestSkipped('Admin role not found.');
        }

        $admin = User::whereHas('roles', function($q) {
            $q->where('slug', 'admin');
        })->first();

        if (!$admin) {
             // Create a dummy admin if not exists for test
             $admin = factory(User::class)->create();
             $admin->roles()->attach($adminRole);
        }

        $ktpFile = UploadedFile::fake()->image('ktp.jpg');
        $kkFile = UploadedFile::fake()->image('kk.jpg');

        $this->withoutExceptionHandling();
        
        try {
            $response = $this->actingAs($admin)
                             ->post(route('residents.store'), [
                                 'name' => 'Test Resident',
                                 'kk_number' => '1234567890123456',
                                 'phone_number' => '08123456789',
                                 'house_number' => 'A1',
                                 'residence_status' => 'milik',
                                 'ktp_file' => $ktpFile,
                                 'kk_file' => $kkFile,
                                 'family_members' => [
                                     ['name' => 'Wife', 'relation' => 'Istri']
                                 ]
                             ]);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        if ($response->status() !== 302) {
            dump($response->content());
        }

        $response->assertRedirect();
        
        // Assert the file was stored in private_documents disk
        $resident = Resident::where('kk_number', '1234567890123456')->first();
        
        $this->assertNotNull($resident);
        $this->assertNotNull($resident->ktp_file);
        $this->assertNotNull($resident->kk_file);

        Storage::disk('private_documents')->assertExists($resident->ktp_file);
        Storage::disk('private_documents')->assertExists($resident->kk_file);
    }

    public function test_public_can_upload_ktp_and_kk_via_self_registration()
    {
        $this->withoutExceptionHandling();

        Storage::fake('private_documents');

        $ktpFile = UploadedFile::fake()->image('ktp_self.jpg');
        $kkFile = UploadedFile::fake()->image('kk_self.jpg');

        $response = $this->post(route('public.register.store'), [
            'name' => 'Self Register Resident',
            'email' => 'selfreg@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'kk_number' => '9876543210987654',
            'phone_number' => '08987654321',
            'house_number' => 'B2',
            'residence_status' => 'kontrak',
            'ktp_file' => $ktpFile,
            'kk_file' => $kkFile,
        ]);

        $response->assertRedirect();

        $resident = Resident::where('kk_number', '9876543210987654')->first();

        $this->assertNotNull($resident);
        $this->assertNotNull($resident->ktp_file);
        $this->assertNotNull($resident->kk_file);

        Storage::disk('private_documents')->assertExists($resident->ktp_file);
        Storage::disk('private_documents')->assertExists($resident->kk_file);
    }
}
