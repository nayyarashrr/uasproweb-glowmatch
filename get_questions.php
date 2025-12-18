<?php
include "koneksi.php";

$type = $_GET['type']; // skin / makeup

// cari quiz type id
$stmt = $conn->prepare("SELECT id FROM quiz_types WHERE name=?");
$stmt->bind_param("s", $type);
$stmt->execute();
$res = $stmt->get_result();
$typeRow = $res->fetch_assoc();

if (!$typeRow) {
    echo json_encode([]);
    exit;
}

$typeId = $typeRow['id'];

// ambil pertanyaan
$q = $conn->prepare("
   SELECT id, question FROM quiz_questions 
   WHERE quiz_type_id = ?
");
$q->bind_param("i", $typeId);
$q->execute();
$qres = $q->get_result();

$questions = [];

while ($row = $qres->fetch_assoc()) {
    $qid = $row['id'];

    // ambil jawaban
    $a = $conn->prepare("
       SELECT answer_text FROM quiz_answers 
       WHERE question_id = ?
    ");
    $a->bind_param("i", $qid);
    $a->execute();
    $ares = $a->get_result();

    $options = [];
    while ($opt = $ares->fetch_assoc()) {
        $options[] = $opt['answer_text'];
    }

    $questions[] = [
        "id" => $qid,
        "question" => $row['question'],
        "options" => $options
    ];
}

echo json_encode($questions);
