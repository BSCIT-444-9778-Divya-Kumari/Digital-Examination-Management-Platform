<?php
session_start();
include_once 'dbConnection.php';

// Check if admin is logged in
if (!(isset($_SESSION['email']) && isset($_SESSION['key']) && $_SESSION['key'] == 'sunny7785068889')) {
    header("location:index.php");
    exit;
}

// Include TCPDF library
require_once('tcpdf/TCPDF-main/tcpdf.php');

// Create new PDF document in portrait orientation
$pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('Exam System');
$pdf->SetAuthor('Admin');
$pdf->SetTitle('Exam System Report');
$pdf->SetSubject('Performance Report');

// Set default header data
$pdf->SetHeaderData('', 0, 'EXAM SYSTEM - PERFORMANCE REPORT', 'Generated on: ' . date('F d, Y at H:i:s A'));

// Set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Set font
$pdf->SetFont('helvetica', '', 10);

// Add a page
$pdf->AddPage();

// Get filter parameters
$filterType = isset($_GET['filterType']) ? $_GET['filterType'] : '';
$quizId = isset($_GET['quizId']) ? $_GET['quizId'] : '';
$userId = isset($_GET['userId']) ? $_GET['userId'] : '';
$fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
$toDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
$minScore = isset($_GET['minScore']) ? intval($_GET['minScore']) : 0;
$maxScore = isset($_GET['maxScore']) ? intval($_GET['maxScore']) : 999999;

// Collect data from database with filters
if ($filterType === 'quiz' && !empty($quizId)) {
    // Quiz filter
    $totalUsers = mysqli_num_rows(mysqli_query($con, "SELECT DISTINCT email FROM history WHERE eid='$quizId'"));
    $totalQuiz = 1;
    $totalAttempts = mysqli_num_rows(mysqli_query($con, "SELECT * FROM history WHERE eid='$quizId'"));
} elseif ($filterType === 'user' && !empty($userId)) {
    // User filter
    $totalUsers = 1;
    $totalQuiz = mysqli_num_rows(mysqli_query($con, "SELECT DISTINCT eid FROM history WHERE email='$userId'"));
    $totalAttempts = mysqli_num_rows(mysqli_query($con, "SELECT * FROM history WHERE email='$userId'"));
} elseif ($filterType === 'date' && !empty($fromDate) && !empty($toDate)) {
    // Date range filter
    $totalUsers = mysqli_num_rows(mysqli_query($con, "SELECT DISTINCT email FROM history WHERE DATE(date) BETWEEN '$fromDate' AND '$toDate'"));
    $totalQuiz = mysqli_num_rows(mysqli_query($con, "SELECT DISTINCT eid FROM history WHERE DATE(date) BETWEEN '$fromDate' AND '$toDate'"));
    $totalAttempts = mysqli_num_rows(mysqli_query($con, "SELECT * FROM history WHERE DATE(date) BETWEEN '$fromDate' AND '$toDate'"));
} elseif ($filterType === 'score' && $maxScore >= $minScore) {
    // Score range filter
    $totalUsers = mysqli_num_rows(mysqli_query($con, "SELECT DISTINCT email FROM rank WHERE score BETWEEN $minScore AND $maxScore"));
    $totalQuiz = mysqli_num_rows(mysqli_query($con, "SELECT DISTINCT eid FROM history WHERE email IN (SELECT email FROM rank WHERE score BETWEEN $minScore AND $maxScore)"));
    $totalAttempts = mysqli_num_rows(mysqli_query($con, "SELECT * FROM rank WHERE score BETWEEN $minScore AND $maxScore"));
} else {
    // No filter or invalid filter
    $totalUsers = mysqli_num_rows(mysqli_query($con, "SELECT * FROM user"));
    $totalQuiz = mysqli_num_rows(mysqli_query($con, "SELECT * FROM quiz"));
    $totalAttempts = mysqli_num_rows(mysqli_query($con, "SELECT * FROM history"));
}

// Start building HTML content for PDF
$html = '<style>
    body { font-family: Arial, sans-serif; margin: 12px; background: white; color: black; }
    h1 { color: #2c3e50; text-align: center; font-size: 24px; margin-bottom: 10px; }
    h2 { color: #3498db; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-top: 30px; font-size: 18px; }
    .timestamp { text-align: center; color: #777; margin-bottom: 20px; font-size: 13px; }
    .filter-info { background: #e8f4ff; padding: 12px 14px; margin-bottom: 20px; border-left: 6px solid #3498db; font-size: 13px; line-height: 1.5; color: #1f334d; }
    .filter-info strong { font-size: 14px; color: #1a2e4a; }
    .filter-info span { font-weight: normal; }
    .stats { width: 100%; margin: 18px 0; }
    .stats table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
    .stats th, .stats td { border: 1px solid #ddd; padding: 10px; }
    .stats td { text-align: center; vertical-align: middle; }
    .stats .stat-label { color: #444; font-size: 18px; font-weight: bold; margin-bottom: 6px; display: block; }
    .stats .stat-number { font-size: 18px; font-weight: bold; color: #667eea; display: block; margin-top: 4px; }
    table { width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 10px; }
    th { background: #3498db; color: white; padding: 8px; text-align: left; font-weight: bold; border: 1px solid #ddd; }
    td { padding: 8px; border: 1px solid #ddd; }
    tr:nth-child(even) { background: #f8f9fa; }
    .footer { margin-top: 30px; padding-top: 16px; border-top: 1px solid #ecf0f1; text-align: center; color: #999; font-size: 11px; }
</style>';

$html .= '<h1>EXAM SYSTEM - PERFORMANCE REPORT</h1>';
$html .= '<div class="timestamp">Generated on: ' . date('F d, Y at H:i:s A') . '</div>';

// Filter info
if ($filterType === 'quiz' && !empty($quizId)) {
    $quizInfo = mysqli_fetch_array(mysqli_query($con, "SELECT title FROM quiz WHERE eid='$quizId'"));
    $quizTitle = $quizInfo && isset($quizInfo['title']) ? htmlspecialchars($quizInfo['title']) : 'Unknown Quiz';
    $html .= '<div class="filter-info"><strong>Filter Applied:</strong> <span>Quiz - ' . $quizTitle . '</span></div>';
} elseif ($filterType === 'user' && !empty($userId)) {
    $userInfo = mysqli_fetch_array(mysqli_query($con, "SELECT name FROM user WHERE email='$userId'"));
    $userName = $userInfo && isset($userInfo['name']) ? htmlspecialchars($userInfo['name']) : 'Unknown User';
    $html .= '<div class="filter-info"><strong>Filter Applied:</strong> <span>User - ' . $userName . '</span></div>';
} elseif ($filterType === 'date' && !empty($fromDate) && !empty($toDate)) {
    $html .= '<div class="filter-info"><strong>Filter Applied:</strong> <span>Date Range - ' . htmlspecialchars($fromDate) . ' to ' . htmlspecialchars($toDate) . '</span></div>';
} elseif ($filterType === 'score' && $maxScore >= $minScore) {
    $html .= '<div class="filter-info"><strong>Filter Applied:</strong> <span>Score Range - ' . $minScore . ' to ' . $maxScore . '</span></div>';
}

// $html .= '<div class="stats"><table cellpadding="0" cellspacing="0">
//     <tr>
//         <td><span class="stat-label">Total Users Registered</span><span class="stat-number">' . $totalUsers . '</span></td>
//         <td><span class="stat-label">Total Quizzes Available</span><span class="stat-number">' . $totalQuiz . '</span></td>
//         <td><span class="stat-label">Total Quiz Attempts</span><span class="stat-number">' . $totalAttempts . '</span></td>
//     </tr>
// </table></div>';

// Executive Summary
$html .= '<h2>1. EXECUTIVE SUMMARY</h2>';
$html .= '<div style="background: #f8f9fa; padding: 16px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3498db;">
    <h3 style="margin-top: 0; color: #2c3e50;">Key Performance Indicators</h3>
    <table border="1" cellpadding="4" cellspacing="0" style="width:100%; margin-top: 15px; border-collapse: collapse;">
        <tr style="background: #ecf0f1;">
            <th style="width:33%; font-size: 14px; color: #2c3e50;"> Users Registered</th>
            <th style="width:33%; font-size: 14px; color: #2c3e50;">Total Quizzes Available</th>
            <th style="width:34%; font-size: 14px; color: #2c3e50;">Total Quiz Attempts</th>
        </tr>
        <tr>
            <td style="font-size: 18px; font-weight: bold; color: #e74c3c;">' . $totalUsers . '</td>
            <td style="font-size: 18px; font-weight: bold; color: #27ae60;">' . $totalQuiz . '</td>
            <td style="font-size: 18px; font-weight: bold; color: #f39c12;">' . $totalAttempts . '</td>
        </tr>
    </table>';

// Average score calculation
$avgScoreQuery = "SELECT AVG(score) as avg_score FROM rank";
if ($filterType === 'quiz' && !empty($quizId)) {
    $avgScoreQuery = "SELECT AVG(h.score) as avg_score FROM history h WHERE h.eid='$quizId'";
} elseif ($filterType === 'user' && !empty($userId)) {
    $avgScoreQuery = "SELECT AVG(h.score) as avg_score FROM history h WHERE h.email='$userId'";
} elseif ($filterType === 'date' && !empty($fromDate) && !empty($toDate)) {
    $avgScoreQuery = "SELECT AVG(h.score) as avg_score FROM history h WHERE DATE(h.date) BETWEEN '$fromDate' AND '$toDate'";
} elseif ($filterType === 'score' && $maxScore >= $minScore) {
    $avgScoreQuery = "SELECT AVG(score) as avg_score FROM rank WHERE score BETWEEN $minScore AND $maxScore";
}
$avgResult = mysqli_query($con, $avgScoreQuery);
$avgRow = mysqli_fetch_array($avgResult);
$avgScore = round($avgRow['avg_score'], 1);

$html .= '<div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #dee2e6;">
    <strong style="color: #9b59b6;">Average Score:</strong> ' . $avgScore . '/100 across all assessments
</div></div>';

// Top 10 Users
$html .= '<h2>2. TOP 10 USERS BY SCORE</h2>';
$html .= '<table border="1" cellpadding="4" cellspacing="0">
        <tr style="background: #3498db; color: #ffffff;">
            <th style="padding: 8px;">Rank</th>
            <th style="padding: 8px;">Name</th>
            <th style="padding: 8px;">Email</th>
            <th style="padding: 8px;">Score</th>
            <th style="padding: 8px;">College</th>
        </tr>
    <tbody>';

// Build top users query with filters
$rankQuery = "SELECT * FROM rank ORDER BY score DESC LIMIT 10";
if ($filterType === 'quiz' && !empty($quizId)) {
    $rankQuery = "SELECT rank.* FROM rank INNER JOIN history ON rank.email = history.email
                 WHERE history.eid='$quizId' ORDER BY rank.score DESC LIMIT 10";
} elseif ($filterType === 'user' && !empty($userId)) {
    $rankQuery = "SELECT * FROM rank WHERE email='$userId' ORDER BY score DESC LIMIT 10";
} elseif ($filterType === 'date' && !empty($fromDate) && !empty($toDate)) {
    $rankQuery = "SELECT DISTINCT rank.* FROM rank INNER JOIN history ON rank.email = history.email
                 WHERE DATE(history.date) BETWEEN '$fromDate' AND '$toDate' ORDER BY rank.score DESC LIMIT 10";
} elseif ($filterType === 'score' && $maxScore >= $minScore) {
    $rankQuery = "SELECT * FROM rank WHERE score BETWEEN $minScore AND $maxScore ORDER BY score DESC LIMIT 10";
}

$q = mysqli_query($con, $rankQuery);
$rankCount = 1;
while ($row = mysqli_fetch_array($q)) {
    $email = $row['email'];
    $score = $row['score'];
    $userQuery = mysqli_query($con, "SELECT * FROM user WHERE email='$email'");
    $userRow = mysqli_fetch_array($userQuery);

    $userName = ($userRow && isset($userRow['name'])) ? htmlspecialchars($userRow['name']) : 'N/A';
    $userCollege = ($userRow && isset($userRow['college'])) ? htmlspecialchars($userRow['college']) : 'N/A';

    $html .= "<tr>
        <td>$rankCount</td>
        <td>$userName</td>
        <td>$email</td>
        <td style='font-weight: bold; color: #e74c3c;'>$score</td>
        <td>$userCollege</td>
    </tr>";
    $rankCount++;
}
$html .= '</tbody></table>';

// Quiz Performance Summary
$html .= '<h2>3. QUIZ PERFORMANCE SUMMARY</h2>';
$html .= '<table border="1" cellpadding="4" cellspacing="0">
        <tr style="background: #3498db; color: #ffffff;">
            <th style="padding: 8px;">S.No</th>
            <th style="padding: 8px;">Quiz Title</th>
            <th style="padding: 8px;">Questions</th>
            <th style="padding: 8px;">Total Marks</th>
            <th style="padding: 8px;">Attempts</th>
            <th style="padding: 8px;">Created Date</th>
        </tr>
    <tbody>';

// Build quiz query with filters
$quizFilterQuery = "SELECT * FROM quiz ORDER BY date DESC LIMIT 10";
if ($filterType === 'quiz' && !empty($quizId)) {
    $quizFilterQuery = "SELECT * FROM quiz WHERE eid='$quizId' ORDER BY date DESC LIMIT 10";
} elseif ($filterType === 'user' && !empty($userId)) {
    $quizFilterQuery = "SELECT DISTINCT quiz.* FROM quiz INNER JOIN history ON quiz.eid = history.eid
                       WHERE history.email='$userId' ORDER BY quiz.date DESC LIMIT 10";
} elseif ($filterType === 'date' && !empty($fromDate) && !empty($toDate)) {
    $quizFilterQuery = "SELECT DISTINCT quiz.* FROM quiz INNER JOIN history ON quiz.eid = history.eid
                       WHERE DATE(history.date) BETWEEN '$fromDate' AND '$toDate' ORDER BY quiz.date DESC LIMIT 10";
}

$quizQuery = mysqli_query($con, $quizFilterQuery);
$quizCount = 1;
while ($quizRow = mysqli_fetch_array($quizQuery)) {
    $eid = $quizRow['eid'];
    $title = htmlspecialchars($quizRow['title']);
    $total = $quizRow['total'];
    $correct = isset($quizRow['correct']) ? $quizRow['correct'] : $total;
    $date = isset($quizRow['date']) ? date('M d, Y', strtotime($quizRow['date'])) : 'N/A';

    // Get attempts for this quiz with filters
    $attemptsQuery = "SELECT COUNT(*) as attempts FROM history WHERE eid='$eid'";
    if ($filterType === 'user' && !empty($userId)) {
        $attemptsQuery .= " AND email='$userId'";
    } elseif ($filterType === 'date' && !empty($fromDate) && !empty($toDate)) {
        $attemptsQuery .= " AND DATE(date) BETWEEN '$fromDate' AND '$toDate'";
    }
    $attemptsResult = mysqli_query($con, $attemptsQuery);
    $attemptsRow = mysqli_fetch_array($attemptsResult);
    $attempts = $attemptsRow['attempts'];

    $html .= "<tr>
        <td>$quizCount</td>
        <td style='font-weight: bold;'>$title</td>
        <td style='text-align: center;'>$total</td>
        <td style='text-align: center; color: #27ae60;'>$correct</td>
        <td style='text-align: center; font-weight: bold; color: #e67e22;'>$attempts</td>
        <td>$date</td>
    </tr>";
    $quizCount++;
}
$html .= '</tbody></table>';

// Recent Quiz Attempts
$html .= '<h2>4. RECENT QUIZ ATTEMPTS</h2>';
$html .= '<table border="1" cellpadding="4" cellspacing="0">
        <tr style="background: #3498db; color: #ffffff;">
            <th style="padding: 8px;">User</th>
            <th style="padding: 8px;">Quiz</th>
            <th style="padding: 8px;">Score</th>
            <th style="padding: 8px;">Date & Time</th>
            <th style="padding: 8px;">Status</th>
        </tr>
    <tbody>';

// Build history query with filters
$historyQuery = "SELECT h.*, q.title as quiz_title, u.name as user_name
               FROM history h
               LEFT JOIN quiz q ON h.eid = q.eid
               LEFT JOIN user u ON h.email = u.email
               ORDER BY h.date DESC LIMIT 20";

if ($filterType === 'quiz' && !empty($quizId)) {
    $historyQuery = "SELECT h.*, q.title as quiz_title, u.name as user_name
                   FROM history h
                   LEFT JOIN quiz q ON h.eid = q.eid
                   LEFT JOIN user u ON h.email = u.email
                   WHERE h.eid='$quizId'
                   ORDER BY h.date DESC LIMIT 20";
} elseif ($filterType === 'user' && !empty($userId)) {
    $historyQuery = "SELECT h.*, q.title as quiz_title, u.name as user_name
                   FROM history h
                   LEFT JOIN quiz q ON h.eid = q.eid
                   LEFT JOIN user u ON h.email = u.email
                   WHERE h.email='$userId'
                   ORDER BY h.date DESC LIMIT 20";
} elseif ($filterType === 'date' && !empty($fromDate) && !empty($toDate)) {
    $historyQuery = "SELECT h.*, q.title as quiz_title, u.name as user_name
                   FROM history h
                   LEFT JOIN quiz q ON h.eid = q.eid
                   LEFT JOIN user u ON h.email = u.email
                   WHERE DATE(h.date) BETWEEN '$fromDate' AND '$toDate'
                   ORDER BY h.date DESC LIMIT 20";
} elseif ($filterType === 'score' && $maxScore >= $minScore) {
    $historyQuery = "SELECT h.*, q.title as quiz_title, u.name as user_name
                   FROM history h
                   LEFT JOIN quiz q ON h.eid = q.eid
                   LEFT JOIN user u ON h.email = u.email
                   WHERE h.score BETWEEN $minScore AND $maxScore
                   ORDER BY h.date DESC LIMIT 20";
}

$historyResult = mysqli_query($con, $historyQuery);
while ($historyRow = mysqli_fetch_array($historyResult)) {
    $userName = htmlspecialchars($historyRow['user_name'] ?? 'Unknown');
    $quizTitle = htmlspecialchars($historyRow['quiz_title'] ?? 'Unknown Quiz');
    $score = $historyRow['score'];
    $dateTime = date('M d, Y H:i', strtotime($historyRow['date']));
    $status = 'Completed';
    $statusColor = '#27ae60';

    $html .= "<tr>
        <td>$userName</td>
        <td>$quizTitle</td>
        <td style='text-align: center; font-weight: bold; color: #e74c3c;'>$score</td>
        <td>$dateTime</td>
        <td style='text-align: center;'><span style='color: $statusColor; font-weight: bold;'>$status</span></td>
    </tr>";
}
$html .= '</tbody></table>';

// User Registration Summary
$html .= '<h2>5. USER REGISTRATION SUMMARY</h2>';
$html .= '<table border="1" cellpadding="4" cellspacing="0">
        <tr style="background: #3498db; color: #ffffff;">
            <th style="padding: 8px;">Name</th>
            <th style="padding: 8px;">Email</th>
            <th style="padding: 8px;">College</th>
            <th style="padding: 8px;">Registration Date</th>
            <th style="padding: 8px;">Total Attempts</th>
        </tr>
    <tbody>';

// Build user query with filters
$userQuery = "SELECT u.*, COUNT(h.email) as total_attempts
             FROM user u
             LEFT JOIN history h ON u.email = h.email
             GROUP BY u.email
             ORDER BY u.email LIMIT 15";

if ($filterType === 'user' && !empty($userId)) {
    $userQuery = "SELECT u.*, COUNT(h.email) as total_attempts
                 FROM user u
                 LEFT JOIN history h ON u.email = h.email
                 WHERE u.email='$userId'
                 GROUP BY u.email";
} elseif ($filterType === 'date' && !empty($fromDate) && !empty($toDate)) {
    $userQuery = "SELECT u.*, COUNT(h.email) as total_attempts
                 FROM user u
                 LEFT JOIN history h ON u.email = h.email AND DATE(h.date) BETWEEN '$fromDate' AND '$toDate'
                 GROUP BY u.email
                 ORDER BY u.email LIMIT 15";
} elseif ($filterType === 'score' && $maxScore >= $minScore) {
    $userQuery = "SELECT u.*, COUNT(h.email) as total_attempts
                 FROM user u
                 LEFT JOIN history h ON u.email = h.email
                 INNER JOIN rank r ON u.email = r.email
                 WHERE r.score BETWEEN $minScore AND $maxScore
                 GROUP BY u.email
                 ORDER BY u.email LIMIT 15";
}

$userResult = mysqli_query($con, $userQuery);
while ($userRow = mysqli_fetch_array($userResult)) {
    $name = htmlspecialchars($userRow['name'] ?? 'N/A');
    $email = htmlspecialchars($userRow['email']);
    $college = htmlspecialchars($userRow['college'] ?? 'N/A');
    $regDate = isset($userRow['reg_date']) ? date('M d, Y', strtotime($userRow['reg_date'])) : 'N/A';
    $attempts = $userRow['total_attempts'] ?? 0;

    $html .= "<tr>
        <td style='font-weight: bold;'>$name</td>
        <td>$email</td>
        <td>$college</td>
        <td>$regDate</td>
        <td style='text-align: center; font-weight: bold; color: #9b59b6;'>$attempts</td>
    </tr>";
}
$html .= '</tbody></table>';

// Footer
$html .= '<div class="footer">
    <p><strong>📊 EXAM SYSTEM - COMPREHENSIVE REPORT</strong></p>
    <p>Report generated by Exam System Admin Panel on ' . date('F d, Y at H:i:s A') . '</p>
    <p style="margin-top: 10px; font-size: 11px; color: #666;">
        This report contains confidential information. Please handle with care.
    </p>
</div>';

// Write HTML content to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Output PDF
$pdf->Output('Exam_System_Report_' . date('Y-m-d_H-i-s') . '.pdf', 'D');
exit;
?>
