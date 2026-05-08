// api/get-registration-counts.php
<?php
header('Content-Type: application/json');

// Get counts from your database
$donorCount = $db->query("SELECT COUNT(*) FROM donors")->fetchColumn();
$partnerCount = $db->query("SELECT COUNT(*) FROM partners")->fetchColumn();
$sponsorCount = $db->query("SELECT COUNT(*) FROM sponsors")->fetchColumn();
$childCount = $db->query("SELECT COUNT(*) FROM children")->fetchColumn();

echo json_encode([
    'donors' => $donorCount,
    'partners' => $partnerCount,
    'sponsors' => $sponsorCount,
    'children' => $childCount
]);
?>