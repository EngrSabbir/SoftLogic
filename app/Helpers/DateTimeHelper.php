<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateTimeHelper
{
    protected static function timezone(): string
    {
        return config('datetime.timezone', 'Asia/Dhaka');
    }

    /**
     * Format date
     */
    public static function formatDate($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)
            ->setTimezone(self::timezone())
            ->format(config('datetime.date_format'));
    }

    /**
     * Format time (12-hour)
     */
    public static function formatTime($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)
            ->setTimezone(self::timezone())
            ->format(config('datetime.time_format'));
    }

    /**
     * Format time with seconds (12-hour)
     */
    public static function formatTimeWithSeconds($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)
            ->setTimezone(self::timezone())
            ->format(config('datetime.time_format_seconds'));
    }

    /**
     * Format datetime (12-hour)
     */
    public static function formatDateTime($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)
            ->setTimezone(self::timezone())
            ->format(config('datetime.datetime_format'));
    }

    /**
     * Format datetime with seconds (12-hour)
     */
    public static function formatDateTimeWithSeconds($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)
            ->setTimezone(self::timezone())
            ->format(config('datetime.datetime_format_seconds'));
    }

    /**
     * Format full datetime (12-hour)
     */
    public static function formatFullDateTime($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)
            ->setTimezone(self::timezone())
            ->format(config('datetime.datetime_full_format'));
    }

    /**
     * Format timestamp
     */
    public static function formatTimestamp($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)
            ->setTimezone(self::timezone())
            ->format(config('datetime.timestamp_format'));
    }

    /**
     * Current date and time in Bangladesh
     */
    public static function now(): string
    {
        return Carbon::now(self::timezone())
            ->format(config('datetime.datetime_format'));
    }
}
