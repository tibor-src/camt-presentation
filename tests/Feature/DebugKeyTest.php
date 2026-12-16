<?php

use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\Event;

it('logs key, keyCode, and view from POST /debug/key without a csrf token', function () {
    Event::fake([MessageLogged::class]);

    $this->post('/debug/key', [
        'key' => 'Meta',
        'keyCode' => 91,
        'view' => 'presenter',
    ])->assertOk()
        ->assertExactJson(['ok' => true]);

    Event::assertDispatched(MessageLogged::class, function (MessageLogged $event): bool {
        return $event->level === 'info'
            && $event->message === '[key]'
            && $event->context['key'] === 'Meta'
            && (int) $event->context['keyCode'] === 91
            && $event->context['view'] === 'presenter';
    });
});
