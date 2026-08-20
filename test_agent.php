<?php

require_once "agent.php";

try {
    $reply = run_agent(
        "Remember that my mentor submission is today.",
        "demo123"
    );

    echo $reply;

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage();
}