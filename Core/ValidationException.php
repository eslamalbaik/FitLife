<?php

    declare(strict_types=1);

    namespace Core;

    class ValidationException extends \Exception {
        public array $errors;
        public array $old;

        public function __construct(array $errors, array $old) {
            $this->errors = $errors;
            $this->old = $old;
        }

        static public function throws(array $errors, array $old) {
            throw new static($errors, $old);
        }
    }