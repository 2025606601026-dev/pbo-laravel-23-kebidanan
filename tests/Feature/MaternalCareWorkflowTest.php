<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Mother;
use App\Models\User;
use App\Exceptions\MaternalCareException;
use App\Services\HealthRecordService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class MaternalCareWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_log_in_and_reach_the_dashboard(): void
    {
        $user = User::factory()->create(['email' => 'bidan@example.test', 'password' => 'BidanCare123!', 'role' => 'user']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'BidanCare123!'])
            ->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertOk()->assertSee('Ringkasan pelayanan');
    }

    public function test_admin_can_create_and_search_for_a_mother(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('mothers.store'), [
            'name' => 'Aulia Contoh', 'national_id' => 'TEST-001', 'date_of_birth' => '1998-01-01',
            'phone' => '081234567890', 'address' => 'Pringsewu', 'blood_type' => 'O', 'gravida' => 2, 'status' => 'active',
        ])->assertRedirect();

        $this->assertDatabaseHas('mothers', ['name' => 'Aulia Contoh', 'national_id' => 'TEST-001']);
        $this->get(route('mothers.index', ['q' => 'Aulia']))->assertOk()->assertSee('Aulia Contoh');
    }

    public function test_user_can_create_an_antenatal_visit_related_to_a_mother(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $mother = Mother::create(['name' => 'Ibu Pemeriksaan', 'gravida' => 1, 'status' => 'active']);

        $this->actingAs($user)->post(route('records.store', 'visits'), [
            'mother_id' => $mother->id, 'visit_date' => '2026-12-01', 'gestational_week' => 24,
            'blood_pressure' => '110/70', 'weight_kg' => 58.4, 'complaints' => 'Kontrol rutin',
            'next_visit' => '2026-12-15', 'notes' => 'Catatan demo',
        ])->assertRedirect();

        $this->assertDatabaseHas('antenatal_visits', [
            'mother_id' => $mother->id, 'user_id' => $user->id, 'gestational_week' => 24,
        ]);
        $this->get(route('mothers.show', $mother))->assertOk()->assertSee('Pemeriksaan kehamilan');
    }

    public function test_user_cannot_delete_a_mother_but_admin_can(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $mother = Mother::create(['name' => 'Ibu Akses', 'gravida' => 1, 'status' => 'active']);

        $this->actingAs($user)->delete(route('mothers.destroy', $mother))->assertForbidden();
        $this->actingAs($admin)->delete(route('mothers.destroy', $mother))->assertRedirect(route('mothers.index'));
        $this->assertDatabaseMissing('mothers', ['id' => $mother->id]);
    }

    public function test_report_filters_appointments_by_date_range(): void
    {
        $user = User::factory()->create();
        $mother = Mother::create(['name' => 'Ibu Laporan', 'gravida' => 1, 'status' => 'active']);
        Appointment::create([
            'mother_id' => $mother->id, 'user_id' => $user->id, 'scheduled_at' => '2026-12-15 09:00:00',
            'reason' => 'Kontrol rutin', 'status' => 'scheduled',
        ]);

        $this->actingAs($user)->get(route('reports.index', ['start' => '2026-12-01', 'end' => '2026-12-31']))
            ->assertOk()->assertSee('Ibu Laporan')->assertSee('Kontrol rutin');
    }

    public function test_health_record_service_wraps_storage_failures_in_a_domain_exception(): void
    {
        $mother = new class extends Mother
        {
            public function healthRecords(): HasMany
            {
                throw new \RuntimeException('Simulated storage failure');
            }
        };

        try {
            (new HealthRecordService($mother))->createRecord([
                'record_type' => 'Pemeriksaan', 'recorded_at' => '2026-12-01', 'details' => 'Contoh',
            ]);
            self::fail('Expected the service to wrap the persistence error.');
        } catch (MaternalCareException $exception) {
            self::assertSame('Catatan kesehatan gagal disimpan.', $exception->getMessage());
            self::assertSame('Simulated storage failure', $exception->getPrevious()?->getMessage());
        }
    }


    public function test_invalid_login_credentials_are_rejected(): void
    {
        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'bidan@example.test',
            'password' => 'kata-sandi-salah',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');

        $this->assertGuest();
    

    public function test_logout_ends_the_authenticated_session(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    

    public function test_mother_form_rejects_gravida_outside_the_allowed_range(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->from(route('mothers.create'))->post(route('mothers.store'), [
            'name' => 'Ibu Validasi',
            'gravida' => 0,
            'status' => 'active',
        ])->assertRedirect(route('mothers.create'))->assertSessionHasErrors('gravida');

        $this->assertDatabaseMissing('mothers', ['name' => 'Ibu Validasi']);
    

    public function test_mother_form_rejects_a_duplicate_national_id(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Mother::create(['name' => 'Ibu Pertama', 'national_id' => 'TEST-DUPLICATE', 'gravida' => 1, 'status' => 'active']);

        $this->actingAs($admin)->from(route('mothers.create'))->post(route('mothers.store'), [
            'name' => 'Ibu Kedua',
            'national_id' => 'TEST-DUPLICATE',
            'gravida' => 2,
            'status' => 'active',
        ])->assertRedirect(route('mothers.create'))->assertSessionHasErrors('national_id');

        $this->assertDatabaseMissing('mothers', ['name' => 'Ibu Kedua']);
    

    public function test_next_antenatal_visit_cannot_precede_the_visit_date(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $mother = Mother::create(['name' => 'Ibu Jadwal', 'gravida' => 1, 'status' => 'active']);

        $this->actingAs($user)->from(route('records.create', 'visits'))->post(route('records.store', 'visits'), [
            'mother_id' => $mother->id,
            'visit_date' => '2026-12-15',
            'next_visit' => '2026-12-01',
        ])->assertRedirect(route('records.create', 'visits'))->assertSessionHasErrors('next_visit');

        $this->assertDatabaseCount('antenatal_visits', 0);
    

    public function test_regular_user_cannot_delete_a_service_record(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $mother = Mother::create(['name' => 'Ibu Catatan', 'gravida' => 1, 'status' => 'active']);
        $appointment = Appointment::create([
            'mother_id' => $mother->id,
            'user_id' => $user->id,
            'scheduled_at' => '2026-12-20 09:00:00',
            'reason' => 'Kontrol rutin',
            'status' => 'scheduled',
        ]);

        $this->actingAs($user)->delete(route('records.destroy', ['appointments', $appointment->id]))->assertForbidden();
        $this->assertDatabaseHas('appointments', ['id' => $appointment->id]);
    

    public function test_report_rejects_an_end_date_before_its_start_date(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('reports.index', [
            'start' => '2026-12-20',
            'end' => '2026-12-01',
        ]))->assertSessionHasErrors('end');
    

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('mothers.index'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    

    public function test_report_excludes_appointments_outside_the_selected_period(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $insideMother = Mother::create(['name' => 'Ibu Dalam Periode', 'gravida' => 1, 'status' => 'active']);
        $outsideMother = Mother::create(['name' => 'Ibu Di Luar Periode', 'gravida' => 1, 'status' => 'active']);
        Appointment::create([
            'mother_id' => $insideMother->id,
            'user_id' => $user->id,
            'scheduled_at' => '2026-12-15 09:00:00',
            'reason' => 'Kontrol Desember',
            'status' => 'scheduled',
        ]);
        Appointment::create([
            'mother_id' => $outsideMother->id,
            'user_id' => $user->id,
            'scheduled_at' => '2027-01-05 09:00:00',
            'reason' => 'Kontrol Januari',
            'status' => 'scheduled',
        ]);

        $this->actingAs($user)->get(route('reports.index', ['start' => '2026-12-01', 'end' => '2026-12-31']))
            ->assertOk()
            ->assertSee('Ibu Dalam Periode')
            ->assertDontSee('Ibu Di Luar Periode');
    

    public function test_report_can_be_downloaded_as_a_csv_file(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('reports.export', [
            'start' => '2026-12-01',
            'end' => '2026-12-31',
        ]))->assertOk()
            ->assertDownload('laporan-bidancare.csv')
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }










