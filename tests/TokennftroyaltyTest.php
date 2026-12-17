<?php
/**
 * Tests for TokenNFTRoyalty
 */

use PHPUnit\Framework\TestCase;
use Tokennftroyalty\Tokennftroyalty;

class TokennftroyaltyTest extends TestCase {
    private Tokennftroyalty $instance;

    protected function setUp(): void {
        $this->instance = new Tokennftroyalty(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennftroyalty::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
