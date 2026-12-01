<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user_role() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : '';
}

function current_user_name() {
    return isset($_SESSION['full_name']) ? $_SESSION['full_name'] : '';
}

function has_role($required_role) {
    return is_logged_in() && current_user_role() === $required_role;
}