<?php
/**
 * Tests for ChainNodeKit
 */

use PHPUnit\Framework\TestCase;
use Chainnodekit\Chainnodekit;

class ChainnodekitTest extends TestCase {
    private Chainnodekit $instance;

    protected function setUp(): void {
        $this->instance = new Chainnodekit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainnodekit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
