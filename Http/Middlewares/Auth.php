<?php

    namespace Http\Middlewares;

    use Core\Session;

    class Auth
    {
        public function handle() {
            if(!Session::has('user')) {
                http_response_code(403);
                redirect("/login");
            }
        }
    }