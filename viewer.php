<?php
function viewer($sort, $page) {
    $conn = new mysqli('localhost', 'root', '', 'contacts');
    if ($conn->connect_error) {
        return '<p class="error">Ошибка подключения к БД</p>';
    }

    $order_by = match ($sort) {
        'surname' => 'surname ASC, name ASC',
        'birthdate' => 'birthdate ASC',
        default => 'created_at ASC'
    };

    $limit = 10;
    $offset = ($page - 1) * $limit;
    $total_query = "SELECT COUNT(*) as total FROM contacts";
    $total_result = $conn->query($total_query);
    $total_rows = $total_result->fetch_assoc()['total'];
    $total_pages = ceil($total_rows / $limit);

    $query = "SELECT * FROM contacts ORDER BY $order_by LIMIT $limit OFFSET $offset";
    $result = $conn->query($query);

    $html = '<table border="1"><tr><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Пол</th><th>Дата рождения</th><th>Телефон</th><th>Адрес</th><th>Email</th><th>Комментарий</th></tr>';
    while ($row = $result->fetch_assoc()) {
        $html .= "<tr>
            <td>{$row['surname']}</td>
            <td>{$row['name']}</td>
            <td>{$row['lastname']}</td>
            <td>{$row['gender']}</td>
            <td>{$row['birthdate']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['address']}</td>
            <td>{$row['email']}</td>
            <td>{$row['comment']}</td>
        </tr>";
    }
    $html .= '</table>';

    if ($total_pages > 1) {
        $html .= '<div style="text-align: center; margin-top: 20px;">';
        for ($i = 1; $i <= $total_pages; $i++) {
            $class = ($i == $page) ? 'select' : '';
            $html .= "<a href='index.php?action=view&sort=$sort&page=$i' class='$class' style='margin: 0 5px;'>$i</a>";
        }
        $html .= '</div>';
    }

    $conn->close();
    return $html;
}
?>
