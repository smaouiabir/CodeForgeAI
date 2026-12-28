<?php
/**
 * Tests for CodeForgeAI
 */

use PHPUnit\Framework\TestCase;
use Codeforgeai\Codeforgeai;

class CodeforgeaiTest extends TestCase {
    private Codeforgeai $instance;

    protected function setUp(): void {
        $this->instance = new Codeforgeai(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Codeforgeai::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
