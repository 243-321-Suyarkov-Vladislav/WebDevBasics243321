<?php
function edit_form() {
    $conn = new mysqli('localhost', 'root', '', 'contacts');
    if ($conn->connect_error) {
        return '<p class="error">Ошибка подключения к БД</p>';
    }

    $id = $_GET['id'] ?? null;
    $message = '';

    $list_html = '<div class="div-edit">';
    $result = $conn->query("SELECT id, surname, name FROM contacts ORDER BY surname ASC, name ASC");
    while ($row = $result->fetch_assoc()) {
        $class = ($row['id'] == $id) ? 'currentRow' : '';
        $list_html .= "<a href='index.php?action=edit&id={$row['id']}' class='$class'>{$row['surname']} {$row['name']}</a><br>";
    }
    $list_html .= '</div>';

    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM contacts WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $surname = $_POST['surname'] ?? '';
            $name = $_POST['name'] ?? '';
            $lastname = $_POST['lastname'] ?? '';
            $gender = $_POST['gender'] ?? '';
            $birthdate = $_POST['date'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['location'] ?? '';
            $email = $_POST['email'] ?? '';
            $comment = $_POST['comment'] ?? '';

            $stmt = $conn->prepare("UPDATE contacts SET surname=?, name=?, lastname=?, gender=?, birthdate=?, phone=?, address=?, email=?, comment=? WHERE id=?");
            $stmt->bind_param('sssssssssi', $surname, $name, $lastname, $gender, $birthdate, $phone, $address, $email, $comment, $id);
            if ($stmt->execute()) {
                $message = '<p class="success">Запись обновлена</p>';

                $stmt = $conn->prepare("SELECT * FROM contacts WHERE id = ?");
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc();
                $stmt->close();
            } else {
                $message = '<p class="error">Ошибка обновления</p>';
            }
            $stmt->close();
        }

        $form = $message . '<form name="form_edit" method="post" class="column">
            <div class="add"><label>Фамилия</label><input type="text" name="surname" value="' . htmlspecialchars($row['surname']) . '" required></div>
            <div class="add"><label>Имя</label><input type="text" name="name" value="' . htmlspecialchars($row['name']) . '" required></div>
            <div class="add"><label>Отчество</label><input type="text" name="lastname" value="' . htmlspecialchars($row['lastname']) . '"></div>
            <div class="add"><label>Пол</label><select name="gender" required><option value="' . $row['gender'] . '">' . $row['gender'] . '</option><option value="мужской">мужской</option><option value="женский">женский</option></select></div>
            <div class="add"><label>Дата рождения</label><input type="date" name="date" value="' . $row['birthdate'] . '" required></div>
            <div class="add"><label>Телефон</label><input type="text" name="phone" value="' . htmlspecialchars($row['phone']) . '"></div>
            <div class="add"><label>Адрес</label><input type="text" name="location" value="' . htmlspecialchars($row['address']) . '"></div>
            <div class="add"><label>Email</label><input type="email" name="email" value="' . htmlspecialchars($row['email']) . '"></div>
            <div class="add"><label>Комментарий</label><textarea name="comment">' . htmlspecialchars($row['comment']) . '</textarea></div>
            <button type="submit" class="form-btn">Сохранить</button>
        </form>';
    } else {
        $form = ''; 
    }

    $conn->close();
    return $list_html . $form;
}
?>
