<?php

    namespace Core;
    
    class Response {
        const NOT_FOUND = 404;
        const FORBIDDEN = 403;
        const UNAUTHORIZED = 401;
        const OK = 200;

        public static function abort(?int $code = 404): void {
            http_response_code($code);

            view("errors/error_view.php", [
                "code" => $code,
                "heading" => "Error $code",
                "error_code" => $code,
            ]);

            die();
        }

        public static function json($data, $status = 200) {
            header('Content-Type: application/json');
            http_response_code($status);
            echo json_encode($data);
            die();
        }

        public static function redirect($url) {
            header("Location: " . \Core\Config::get('app')['base_url'] . $url);
            die();
        }

        public static function view($view, $data = []) {
            extract($data);
            require_once base_path("views/$view.php");
            die();
        }


    }