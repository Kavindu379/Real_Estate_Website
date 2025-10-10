<?php

/**
 * Checks if a user is an administrator.
 * @return bool True if the user is an admin, false otherwise.
 */
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Fetches a piece of content from the site_content table.
 * @param string $section The 'section' name to fetch.
 * @param mysqli $conn The database connection object.
 * @return string The content.
 */
function get_site_content($section, $conn) {
    $stmt = $conn->prepare("SELECT content FROM site_content WHERE section = ?");
    $stmt->bind_param("s", $section);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        return $row['content'];
    }
    
    return "Default Content";
}