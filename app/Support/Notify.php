<?php

namespace App\Support;

class Notify
{
    // ইমেইল পাঠাতে গিয়ে সমস্যা হলে অর্ডার বা মেসেজ যেন আটকে না যায়,
    // শুধু সমস্যাটা লগে লেখা থাকবে
    public static function send(callable $job): void
    {
        try {
            $job();
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
