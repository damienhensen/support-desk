<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('app:delete-expired-invites')->dailyAt('03:00');
