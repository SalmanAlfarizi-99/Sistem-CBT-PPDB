<?php
/**
 * Siseleb - CBT (Computer-Based Testing) System
 * 
 * This main index.php redirects to the appropriate module:
 * - /admin-cbt/ : Admin panel for managing exams, teachers, students
 * - /cbt/       : Student exam interface
 * - /ppdb/      : PPDB (Student Registration) system
 */

// Redirect to admin panel by default
header('Location: admin-cbt/');
exit;
