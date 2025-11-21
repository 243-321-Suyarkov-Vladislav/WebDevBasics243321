<?php
function delete_form() {

    $conn = new mysqli('localhost', 'root', '', 'contacts');
    if ($conn->connect_error) {
        return '<p class="error">Ошибка подключения к БД</p>';
    }

    $message = '';

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conn->prepare("SELECT surname FROM contacts WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $surname = $row['surname'];
        $stmt->close();

        $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $message = '<p class="success">Запись с фамилией ' . htmlspecialchars($surname) . ' удалена</p>';
        } else {
            $message = '<p class="error">Ошибка удаления</p>';
        }
        $stmt->close();
    }

    $list_html = '<div class="div-edit">';
    $result = $conn->query("SELECT id, surname, name FROM contacts ORDER BY surname ASC, name ASC");
    while ($row = $result->fetch_assoc()) {
        $list_html .= "<a href='index.php?action=delete&id={$row['id']}'>{$row['surname']} {$row['name'][0]}.</a><br>";
    }
    $list_html .= '</div>';

    $conn->close();
    return $message . $list_html;
}
?>
