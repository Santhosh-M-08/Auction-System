<?php

// =========================
// MANUAL FALLBACK: process queue.txt via browser
// (Normally mailer.py handles this automatically)
// =========================

include_once '../includes/send_email.php';

$queue_file = __DIR__."/queue.txt";

if(file_exists($queue_file) && filesize($queue_file) > 0) {

    $fp = fopen($queue_file, "r+");

    if(flock($fp, LOCK_EX)) {

        $lines = [];

        while(($line = fgets($fp)) !== false) {

            $lines[] = $line;
        }

        // CLEAR FILE
        ftruncate($fp, 0);

        flock($fp, LOCK_UN);

        fclose($fp);

        foreach($lines as $line) {

            $parts = explode("|||", trim($line));

            if(count($parts) === 3) {

                sendEmail($parts[0], $parts[1], $parts[2]);
            }
        }

        echo "Processed ".count($lines)." emails";

    } else {

        fclose($fp);

        echo "Queue locked, try again";
    }

} else {


}

?>
