<?php
/**
 * Tests for ExExotic
 */

use PHPUnit\Framework\TestCase;
use Exexotic\Exexotic;

class ExexoticTest extends TestCase {
    private Exexotic $instance;

    protected function setUp(): void {
        $this->instance = new Exexotic(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Exexotic::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
