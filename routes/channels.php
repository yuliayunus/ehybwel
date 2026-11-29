<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('lab.{sessionId}.{studentId}', function ($user, $sessionId, $studentId) {
    return true;
});

Broadcast::channel('lab.session.{sessionId}', function ($user, $sessionId) {
    return true;
});