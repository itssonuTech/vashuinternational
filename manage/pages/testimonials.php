<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/database/connection.php';
use Database\Connection;

$pdo = Connection::get();

if (is_post()) {
    csrf_check();
    $action = $_POST['form_action'] ?? '';

    if ($action === 'add') {
        $name = trim((string)$_POST['name']);
        $designation = trim((string)($_POST['designation'] ?? 'Guest'));
        $reviewText = trim((string)$_POST['review_text']);
        $avatarUrl = trim((string)($_POST['avatar_url'] ?? 'assets/images/testimonials/rahul.jpg'));
        $sortOrder = (int)($_POST['sort_order'] ?? 10);
        $rating = (int)($_POST['rating'] ?? 5);

        if ($name !== '' && $reviewText !== '') {
            $stmt = $pdo->prepare("INSERT INTO testimonials (name, designation, review_text, avatar_url, rating, sort_order, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, NOW())");
            $stmt->execute([$name, $designation, $reviewText, $avatarUrl, $rating, $sortOrder]);
            flash_set('success', 'New guest testimonial added successfully.');
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['testimonial_id'];
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
            $stmt->execute([$id]);
            flash_set('success', 'Testimonial deleted.');
        }
    } elseif ($action === 'update') {
        $id = (int)$_POST['testimonial_id'];
        $name = trim((string)$_POST['name']);
        $designation = trim((string)($_POST['designation'] ?? 'Guest'));
        $reviewText = trim((string)$_POST['review_text']);
        $avatarUrl = trim((string)($_POST['avatar_url'] ?? 'assets/images/testimonials/rahul.jpg'));
        $sortOrder = (int)$_POST['sort_order'];

        if ($id > 0 && $name !== '' && $reviewText !== '') {
            $stmt = $pdo->prepare("UPDATE testimonials SET name = ?, designation = ?, review_text = ?, avatar_url = ?, sort_order = ? WHERE id = ?");
            $stmt->execute([$name, $designation, $reviewText, $avatarUrl, $sortOrder, $id]);
            flash_set('success', 'Testimonial updated successfully.');
        }
    }
    redirect('testimonials');
}

$stmt = $pdo->query("SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC");
$testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);

render('cms/testimonials', [
    'title' => 'Guest Reviews & Testimonials Management',
    'active' => 'testimonials',
    'testimonials' => $testimonials,
]);
