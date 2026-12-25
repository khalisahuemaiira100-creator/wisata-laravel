<?php
use Illuminate\Support\Facades\Schedule;

Schedule::command('pemesanan:kedaluwarsa')->everyFiveMinutes();
