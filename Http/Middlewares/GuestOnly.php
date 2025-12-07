<?php

    namespace Http\Middlewares;

    use Core\Session;

    class GuestOnly
    {
        public function handle() {
            if(Session::has('user')) {
                $user = Session::get('user');
                
                // Redirect admin users to admin panel
                if($user['role'] === 'admin') {
                    redirect("/admin-control");
                } else {
                    // Redirect regular users to home
                    redirect("/");
                }
            }
        }
    }
