<?php
/**
 * Tests for bridgebazaar
 */

use PHPUnit\Framework\TestCase;
use Bridgebazaar\Bridgebazaar;

class BridgebazaarTest extends TestCase {
    private Bridgebazaar $instance;

    protected function setUp(): void {
        $this->instance = new Bridgebazaar(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Bridgebazaar::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
