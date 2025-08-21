<?php

class BaseController {
    public function render($view, $data = []) {
        extract($data);
        require "../app/views/$view.php";
    }
}
