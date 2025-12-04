<?php
include '../db.php';

if (isset($_POST['election_id'])) {
    $election_id = $_POST['election_id'];

    $query = $conn->prepare("SELECT candidate_id, fullname FROM candidates WHERE election_id = ?");
    $query->bind_param("i", $election_id);
    $query->execute();
    $result = $query->get_result();

    echo '<option value="">-- Select Candidate --</option>';
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . $row['candidate_id'] . '">' . $row['fullname'] . '</option>';
    }
}
?>
