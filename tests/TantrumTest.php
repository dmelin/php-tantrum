<?php

declare(strict_types=1);

namespace DMelin\Tantrum\Tests;

use DMelin\Tantrum\Tantrum;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class TantrumTest extends TestCase
{
    public function testRageLevel1(): void
    {
        $tantrum = new Tantrum('cant open file.', 1);
        $expected = "CANT OPEN FILE!";
        $this->assertSame($expected, $tantrum->getMessage());
    }

    public function testRageLevel2(): void
    {
        $tantrum = new Tantrum('cant open file.', 2);
        $expected = "CANT. OPEN. FILE!";
        $this->assertSame($expected, $tantrum->getMessage());
    }

    public function testRageLevel3(): void
    {
        $tantrum = new Tantrum('cant open file.', 3);
        $expected = "٩(ఠ益ఠ)۶ CANT! OPEN! FILE!!!";
        $this->assertSame($expected, $tantrum->getMessage());
    }

    public function testDefaultRage(): void
    {
        $tantrum = new Tantrum('error.');
        $expected = "ERROR!";
        $this->assertSame($expected, $tantrum->getMessage());
    }

    public function testPunctuationPreservation(): void
    {
        $tantrum = new Tantrum('cant open file!!! really???', 2);
        $expected = "CANT. OPEN. FILE!!!. REALLY???!";
        $this->assertSame($expected, $tantrum->getMessage());
    }

    public function testCatchableAsRuntimeException(): void
    {
        $this->expectException(RuntimeException::class);
        throw new Tantrum('error');
    }

    public function testRageClamping(): void
    {
        $tantrumLow = new Tantrum('test.', -5);
        $tantrumHigh = new Tantrum('test.', 99);

        // Both should be valid, low clamped to 1, high clamped to 3
        $this->assertSame('TEST!', $tantrumLow->getMessage());
        $this->assertSame('٩(ఠ益ఠ)۶ TEST!!!', $tantrumHigh->getMessage());
    }

    public function testPreviousException(): void
    {
        $previous = new RuntimeException('original error');
        $tantrum = new Tantrum('wrapper error.', 1, $previous);

        $this->assertSame($previous, $tantrum->getPrevious());
    }
}
