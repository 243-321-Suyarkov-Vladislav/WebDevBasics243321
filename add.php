<?php
function add_form() {
    $message = '';
    $conn = new mysqli('localhost', 'root', '', 'contacts');
    if ($conn->connect_error) {
        return '<p class="error">Ошибка подключения к БД</p>';
    }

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

        $stmt = $conn->prepare("INSERT INTO contacts (surname, name, lastname, gender, birthdate, phone, address, email, comment) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssssss', $surname, $name, $lastname, $gender, $birthdate, $phone, $address, $email, $comment);
        if ($stmt->execute()) {
            $message = '<p class="success">Запись добавлена</p>';
        } else {
            $message = '<p class="error">Ошибка: запись не добавлена</p>';
        }
        $stmt->close();
    }
    $conn->close();

    $form = $message . '<form name="form_add" method="post" class="column">
        <div class="add"><label>Фамилия</label><input type="text" name="surname" placeholder="Фамилия" required></div>
        <div class="add"><label>Имя</label><input type="text" name="name" placeholder="Имя" required></div>
        <div class="add"><label>Отчество</label><input type="text" name="lastname" placeholder="Отчество"></div>
        <div class="add"><label>Пол</label><select name="gender" required><option value="мужской">мужской</option><option value="женский">женский</option></select></div>
        <div class="add"><label>Дата рождения</label><input type="date" name="date" required></div>
        <div class="add"><label>Телефон</label><input type="text" name="phone" placeholder="Телефон"></div>
        <div class="add"><label>Адрес</label><input type="text" name="location" placeholder="Адрес"></div>
        <div class="add"><label>Email</label><input type="email" name="email" placeholder="Email"></div>
        <div class="add"><label>Комментарий</label><textarea name="comment" placeholder="Краткий комментарий"></textarea></div>
        <button type="submit" class="form-btn">Добавить</button>
    </form>';

    return $form;
}
?>
