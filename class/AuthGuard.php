<?php
class AuthGuard
{
    private static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function requireAdmin(): void
    {
        self::start();
        if (empty($_SESSION["admin"])) {
            header("Location: /ConsultLink/pages/login.php");
            exit;
        }
    }

    public static function requireInstructor(): void
    {
        self::start();
        if (empty($_SESSION["instructor"])) {
            header("Location: /ConsultLink/pages/login.php");
            exit;
        }
    }

    public static function requireStudent(): void
    {
        self::start();
        if (empty($_SESSION["student"])) {
            header("Location: /ConsultLink/pages/login.php");
            exit;
        }
    }
}
