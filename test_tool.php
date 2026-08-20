<?php

require_once "tools/save_note.php";

try {
    $result = save_note_tool(
        [
            "note" => "Mentor submission is today"
        ],
        "demo123"
    );

    echo $result;

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage();
}