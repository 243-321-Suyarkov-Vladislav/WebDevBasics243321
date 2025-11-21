<?php
function menu($active = 'view', $sort = 'created') {
    $menu_html = '<header>';
    $menu_items = [
        'view' => 'Просмотр',
        'add' => 'Добавление записи',
        'edit' => 'Редактирование записи',
        'delete' => 'Удаление записи'
    ];
    foreach ($menu_items as $key => $label) {
        $class = ($key == $active) ? 'select' : '';
        $menu_html .= "<a href='index.php?action=$key' class='$class'>$label</a>";
    }
    $menu_html .= '</header>';

    if ($active == 'view') {
        $submenu_html = '<div class="submenu">';
        $submenu_items = [
            'created' => 'По порядку добавления',
            'surname' => 'По фамилии',
            'birthdate' => 'По дате рождения'
        ];
        foreach ($submenu_items as $key => $label) {
            $class = ($key == $sort) ? 'select' : '';
            $submenu_html .= "<a href='index.php?action=view&sort=$key&page=1' class='$class'>$label</a>";
        }
        $submenu_html .= '</div>';
        $menu_html .= $submenu_html;
    }

    return $menu_html;
}
?>
