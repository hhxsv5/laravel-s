<?php

namespace Hhxsv5\LaravelS\Tests\Unit\Components;

use Hhxsv5\LaravelS\Components\Prometheus\Exporter;
use Hhxsv5\LaravelS\Tests\TestCase;

class PrometheusExporterTest extends TestCase
{
    public function testEscapesDefaultAndMetricLabelValues(): void
    {
        $exporter = $this->getMockBuilder(Exporter::class)
            ->setConstructorArgs([['application' => "app\\\"\nname"]])
            ->onlyMethods(['getMetrics'])
            ->getMock();
        $exporter->method('getMetrics')->willReturn([[
            'name' => 'test_metric',
            'help' => '',
            'type' => 'gauge',
            'value' => 1,
            'labels' => ['uri' => "/api/x\"}\\\n", 'status' => 204],
        ]]);

        $this->assertSame(
            "# HELP test_metric \n# TYPE test_metric gauge\ntest_metric{application=\"app\\\\\\\"\\nname\",uri=\"/api/x\\\"}\\\\\\n\",status=\"204\",} 1",
            $exporter->render()
        );
    }
}
