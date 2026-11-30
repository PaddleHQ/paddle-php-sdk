<?php

declare(strict_types=1);

namespace Paddle\SDK\Tests\Unit\Entities;

use Paddle\SDK\Entities\Event;
use Paddle\SDK\Entities\Report;
use Paddle\SDK\Entities\Report\ReportFilterName;
use Paddle\SDK\Entities\Report\ReportType;
use Paddle\SDK\Notifications\Entities\Report as NotificationReport;
use Paddle\SDK\Notifications\Entities\Report\ReportFilterName as NotificationReportFilterName;
use Paddle\SDK\Notifications\Entities\Report\ReportType as NotificationReportType;
use Paddle\SDK\Notifications\Events\ReportCreated;
use Paddle\SDK\Tests\Utils\ReadsFixtures;
use PHPUnit\Framework\TestCase;

class ReportTest extends TestCase
{
    use ReadsFixtures;

    /**
     * @test
     */
    public function it_accepts_boolean_filter_values(): void
    {
        $report = Report::from(self::readJsonFixture('report/boolean_filters'));

        self::assertCount(5, $report->filters);
        self::assertTrue($report->filters[0]->value);
        self::assertFalse($report->filters[1]->value);
        self::assertTrue($report->filters[2]->value);
        self::assertSame(['completed', 'billed'], $report->filters[3]->value);
        self::assertSame('2024-04-15', $report->filters[4]->value);
    }

    /**
     * @test
     */
    public function it_resolves_payment_attempts_type_and_filter_names(): void
    {
        $report = Report::from(self::readJsonFixture('report/boolean_filters'));

        self::assertTrue($report->type->isKnown());
        self::assertSame(ReportType::PaymentAttempts()->getValue(), $report->type->getValue());
        self::assertSame(ReportFilterName::IsNpaIncluded()->getValue(), $report->filters[0]->name->getValue());
        self::assertTrue($report->filters[0]->name->isKnown());
        self::assertTrue($report->filters[1]->name->isKnown());
        self::assertTrue($report->filters[2]->name->isKnown());
        self::assertTrue($report->filters[3]->name->isKnown());
    }

    /**
     * @test
     */
    public function it_tolerates_unknown_report_types_and_filter_names(): void
    {
        $data = self::readJsonFixture('report/boolean_filters');
        $data['type'] = 'made_up_report';
        $data['filters'][0]['name'] = 'made_up_filter';

        foreach ([Report::from($data), NotificationReport::from($data)] as $report) {
            self::assertFalse($report->type->isKnown());
            self::assertSame('made_up_report', $report->type->getValue());
            self::assertFalse($report->filters[0]->name->isKnown());
            self::assertSame('made_up_filter', $report->filters[0]->name->getValue());
            self::assertTrue($report->filters[0]->value);
            self::assertTrue($report->filters[1]->name->isKnown());
        }
    }

    /**
     * @test
     */
    public function it_accepts_boolean_filter_values_in_notification_entity(): void
    {
        $report = NotificationReport::from(self::readJsonFixture('report/boolean_filters'));

        self::assertCount(5, $report->filters);
        self::assertTrue($report->filters[0]->value);
        self::assertFalse($report->filters[1]->value);
        self::assertTrue($report->filters[2]->value);
        self::assertSame(['completed', 'billed'], $report->filters[3]->value);
        self::assertSame('2024-04-15', $report->filters[4]->value);
        self::assertTrue($report->type->isKnown());
        self::assertTrue($report->filters[0]->name->isKnown());
        self::assertTrue($report->filters[3]->name->isKnown());
        self::assertSame(NotificationReportFilterName::Status()->getValue(), $report->filters[3]->name->getValue());
    }

    /**
     * @test
     */
    public function it_parses_report_created_notification_with_boolean_filter_values(): void
    {
        $event = Event::from([
            'event_id' => 'evt_01h8bzakzx3hm2fmen703n5q45',
            'event_type' => 'report.created',
            'occurred_at' => '2024-04-15T08:24:03.799Z',
            'notification_id' => 'ntf_01h8bzam1z32agrxjwhjgqk8w6',
            'data' => self::readJsonFixture('report/boolean_filters'),
        ]);

        self::assertInstanceOf(ReportCreated::class, $event);
        self::assertInstanceOf(NotificationReport::class, $event->report);
        self::assertSame(NotificationReportType::PaymentAttempts()->getValue(), $event->report->type->getValue());
        self::assertTrue($event->report->type->isKnown());
        self::assertTrue($event->report->filters[0]->value);
        self::assertFalse($event->report->filters[1]->value);
    }
}
