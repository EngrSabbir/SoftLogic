<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Date & Time Formats
    |--------------------------------------------------------------------------
    |
    | This configuration file defines the global date and time formats used
    | throughout the application for consistent display across all pages.
    |
    */

    // Date Formats
    'date_format' => 'M d, Y',              // Example: Jan 15, 2026
    'date_full_format' => 'd M Y',          // Example: 15 Jan 2026
    'date_numeric_format' => 'Y-m-d',       // Example: 2026-01-15

    // Time Formats (12-hour)
    'time_format' => 'h:i A',               // Example: 02:30 PM
    'time_format_seconds' => 'h:i:s A',     // Example: 02:30:45 PM

    // DateTime Formats (12-hour)
    'datetime_format' => 'M d, Y h:i A',        // Example: Jan 15, 2026 02:30 PM
    'datetime_format_seconds' => 'M d, Y h:i:s A',  // Example: Jan 15, 2026 02:30:45 PM
    'datetime_full_format' => 'd M Y h:i A',    // Example: 15 Jan 2026 02:30 PM

    // Default timezone for date/time display
    'timezone' => 'Asia/Dhaka',

    // Timestamps
    'timestamp_format' => 'd M Y h:i:s A',  // Example: 15 Jan 2026 02:30:45 PM

];
