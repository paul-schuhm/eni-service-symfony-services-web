<?php

require_once ABS_PATH . '/src/config.php';

/**
 * Retourne un message à ... Docblock
 * @param string $to Receiver
 * @return string
 */
function create_message(string $to): string{
    return RECIPIENT_PREFIX . " : $to";
}