<?php

declare(strict_types=1);

namespace BushlanovDev\MaxMessengerBot\Tests\Models;

use BushlanovDev\MaxMessengerBot\Models\Result;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Result::class)]
final class ResultTest extends TestCase
{
    #[Test]
    public function canBeCreatedFromArrayWithNullMessage(): void
    {
        $data = [
            'success' => true,
            'message' => null,
            'code' => null,
        ];
        $result = Result::fromArray($data);

        $this->assertInstanceOf(Result::class, $result);
        $this->assertTrue($result->success);
        $this->assertNull($result->message);

        $array = $result->toArray();

        $this->assertIsArray($array);
        $this->assertSame($data, $array);
    }

    #[Test]
    public function canBeCreatedFromArray(): void
    {
        $data = [
            'success' => false,
            'message' => 'error message',
            'code' => null,
        ];
        $result = Result::fromArray($data);

        $this->assertInstanceOf(Result::class, $result);
        $this->assertFalse($result->success);
        $this->assertSame('error message', $result->message);

        $array = $result->toArray();

        $this->assertIsArray($array);
        $this->assertSame($data, $array);
    }

    #[Test]
    public function readsTheErrorCode(): void
    {
        $data = [
            'success' => false,
            'message' => 'error message',
            'code' => 'error.code',
        ];
        $result = Result::fromArray($data);

        $this->assertFalse($result->success);
        $this->assertSame('error.code', $result->code);
        $this->assertSame($data, $result->toArray());
    }

    #[Test]
    public function keepsTheCodeNullWhenMissing(): void
    {
        $result = Result::fromArray(['success' => true]);

        $this->assertTrue($result->success);
        $this->assertNull($result->message);
        $this->assertNull($result->code);
    }
}
