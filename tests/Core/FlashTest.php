<?php

use App\Core\Flash;
use Tests\TestCase;

class FlashTest extends TestCase
{
    public function test_consume_returns_null_when_nothing_was_set(): void
    {
        $this->assertNull(Flash::consume());
    }

    public function test_success_message_is_consumable_once(): void
    {
        Flash::success('Added to cart');

        $message = Flash::consume();

        $this->assertSame(['type' => 'success', 'message' => 'Added to cart'], $message);
        $this->assertNull(Flash::consume());
    }

    public function test_error_message_is_consumable_once(): void
    {
        Flash::error('Please choose an option.');

        $message = Flash::consume();

        $this->assertSame(['type' => 'error', 'message' => 'Please choose an option.'], $message);
        $this->assertNull(Flash::consume());
    }

    public function test_a_later_message_replaces_an_earlier_unread_one(): void
    {
        Flash::success('First');
        Flash::error('Second');

        $this->assertSame(['type' => 'error', 'message' => 'Second'], Flash::consume());
    }
}
