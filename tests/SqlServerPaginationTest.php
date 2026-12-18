<?php

use Ci3LegacyToolkit\Database\SqlServerPagination;
use PHPUnit\Framework\TestCase;

class SqlServerPaginationTest extends TestCase
{
    public function testBuildsOffsetFetchClauseForRequestedPage()
    {
        $result = SqlServerPagination::build(3, 20);

        $this->assertSame(3, $result['page']);
        $this->assertSame(20, $result['per_page']);
        $this->assertSame(40, $result['offset']);
        $this->assertSame(20, $result['limit']);
        $this->assertSame(
            'OFFSET 40 ROWS FETCH NEXT 20 ROWS ONLY',
            $result['sql']
        );
    }

    public function testNormalizesPageAndPageSizeBelowOne()
    {
        $result = SqlServerPagination::build(0, -5);

        $this->assertSame(1, $result['page']);
        $this->assertSame(1, $result['per_page']);
        $this->assertSame(0, $result['offset']);
        $this->assertSame(
            'OFFSET 0 ROWS FETCH NEXT 1 ROWS ONLY',
            $result['sql']
        );
    }

    public function testCapsPageSizeAtConfiguredMaximum()
    {
        $result = SqlServerPagination::build(2, 250, 100);

        $this->assertSame(100, $result['per_page']);
        $this->assertSame(100, $result['limit']);
        $this->assertSame(100, $result['offset']);
        $this->assertSame(
            'OFFSET 100 ROWS FETCH NEXT 100 ROWS ONLY',
            $result['sql']
        );
    }

    public function testUsesDefaultMaximumWhenConfiguredMaximumIsInvalid()
    {
        $result = SqlServerPagination::build(1, 1200, 0);

        $this->assertSame(1000, $result['per_page']);
        $this->assertSame(1000, $result['limit']);
    }
}
