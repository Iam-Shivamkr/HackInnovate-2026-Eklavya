<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function require_role(string $role): void {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  if (($_SESSION['role'] ?? '') !== $role) { header('Location: ../login.php'); exit; }
}
