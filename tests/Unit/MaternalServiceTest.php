<?php

namespace Tests\Unit;

use App\Domain\AntenatalCare;
use App\Domain\ImmunizationService;
use App\Models\Mother;
use App\Interfaces\HealthRecordInterface;
use App\Services\HealthRecordService;
use PHPUnit\Framework\TestCase;

class MaternalServiceTest extends TestCase
{
    public function test_domain_services_keep_mother_state_and_can_change_it_through_setter(): void
    {
        $firstMother = new Mother(['name' => 'Ibu Pertama']);
        $secondMother = new Mother(['name' => 'Ibu Kedua']);
        $care = new AntenatalCare($firstMother);

        self::assertSame($firstMother, $care->mother());
        $care->setMother($secondMother);
        self::assertSame($secondMother, $care->mother());
    }

    public function test_child_services_override_follow_up_behavior(): void
    {
        $mother = new Mother(['name' => 'Ibu Contoh']);
        $antenatal = new AntenatalCare($mother);
        $immunization = new ImmunizationService($mother);

        self::assertStringContainsString('minggu ke-24', $antenatal->recommendedFollowUp(24));
        self::assertStringContainsString('dosis', $immunization->recommendedFollowUp());
        self::assertNotSame($antenatal->recommendedFollowUp(), $immunization->recommendedFollowUp());
    }

    public function test_static_helper_and_trait_formatting_are_available(): void
    {
        $service = new HealthRecordService(new Mother(['name' => 'Ibu Contoh']));

        self::assertInstanceOf(HealthRecordInterface::class, $service);
        self::assertSame('Ibu aktif', HealthRecordService::activeMotherLabel());
        self::assertSame('58,4 kg', $service->formatRecordedWeight(58.4));
        self::assertSame('Belum dicatat', $service->formatRecordedWeight(null));
        self::assertTrue((new \ReflectionClass(\App\Domain\MaternalService::class))->isAbstract());
    }
}
