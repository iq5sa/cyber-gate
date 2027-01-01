<?php

return [

    /*
    | Staff addresses that get an email for each new incident report.
    | Comma separated, e.g. REPORT_ALERT_EMAILS="soc@example.org,lead@example.org"
    */
    'alert_emails' => array_values(array_filter(array_map('trim', explode(',', (string) env('REPORT_ALERT_EMAILS', ''))))),

];
