<?php
// config/mail.php

/**
 * Mail Configuration for NexCart
 * Optimized for User's Provided Gmail Credentials
 */

return [
    'METHOD'   => 'SMTP', // Use real SMTP
    
    // SMTP Credentials
    'SMTP_HOST' => 'smtp.gmail.com',
    'SMTP_PORT' => 465,
    'SMTP_SEC'  => 'ssl',
    'SMTP_USER' => 'nikhilll00927@gmail.com',
    'SMTP_PASS' => 'ghby eavi gdcq kgar', // Provided App Password
    
    // Sender Details
    'FROM_EMAIL' => 'nikhilll00927@gmail.com',
    'FROM_NAME'  => 'NexCart Access Portal'
];
