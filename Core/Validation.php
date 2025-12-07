<?php

namespace Core;

class Validation
{
    /**
     * Basic sanitization for scalar values
     */
    public function sanitize($value): string
    {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }

    public function required($field, $value)
    {
        if (empty(trim($value))) {
            throw new \Exception("{$field} is required");
        }
    }

    public function email($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Invalid email format");
        }
    }

    public function minLength($field, $value, $length)
    {
        if (strlen($value) < $length) {
            throw new \Exception("{$field} must be at least {$length} characters long");
        }
    }

    public function minAge($value)
    {
        if (!filter_var($value, FILTER_VALIDATE_INT) || $value < 10 || $value > 120) {
            throw new \Exception("Age must be a valid integer between 10 and 120");
        }
    }

    public function minHeight($value)
    {
        if (!filter_var($value, FILTER_VALIDATE_INT)) {
            throw new \Exception("Height must be a valid integer");
        }

        if ($value < 50 || $value > 300) {
            throw new \Exception("Height must be between 50 and 300 cm");
        }
    }

    public function minWeight($value)
    {
        if (!filter_var($value, FILTER_VALIDATE_INT)) {
            throw new \Exception("Weight must be a valid integer");
        }

        if ($value < 30 || $value > 500) {
            throw new \Exception("Weight must be between 30 and 500 kg");
        }
    }

    /**
     * New helpers for rules engine (non-throwing, return true/false)
     */
    public function isString($value): bool
    {
        return is_string($value);
    }

    public function isEmail($value): bool
    {
        return is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function isInteger($value): bool
    {
        if ($value === '' || $value === null) return false;
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    public function isNumeric($value): bool
    {
        return is_numeric($value);
    }

    public function min($value, $min): bool
    {
        if ($this->isInteger($value) || $this->isNumeric($value)) {
            return (float)$value >= (float)$min;
        }
        return is_string($value) && mb_strlen($value) >= (int)$min;
    }

    public function max($value, $max): bool
    {
        if ($this->isInteger($value) || $this->isNumeric($value)) {
            return (float)$value <= (float)$max;
        }
        return is_string($value) && mb_strlen($value) <= (int)$max;
    }

    public function between($value, $min, $max): bool
    {
        if ($this->isInteger($value) || $this->isNumeric($value)) {
            $num = (float)$value;
            return $num >= (float)$min && $num <= (float)$max;
        }
        $len = mb_strlen((string)$value);
        return $len >= (int)$min && $len <= (int)$max;
    }

    public function in(array $haystack, $value): bool
    {
        return in_array($value, $haystack, true);
    }

    public function regex($value, $pattern): bool
    {
        return is_string($value) && preg_match($pattern, $value) === 1;
    }

    public function confirmed(array $data, string $field, string $confirmationField): bool
    {
        return (string)($data[$field] ?? '') === (string)($data[$confirmationField] ?? '');
    }

    /**
     * Sanitize array values deeply (strings only)
     */
    public function trimSanitizeArray($value)
    {
        if (is_array($value)) {
            $out = [];
            foreach ($value as $k => $v) {
                $out[$k] = $this->trimSanitizeArray($v);
            }
            return $out;
        }
        if (is_string($value)) {
            return $this->sanitize($value);
        }
        return $value;
    }

    /**
     * Validate data against simple rule strings similar to Laravel style.
     * Returns array [$sanitizedData, $errors]
     */
    public function validate(array $data, array $rules): array
    {
        $errors = [];
        $sanitized = [];

        // Pre-sanitize scalars
        foreach ($data as $key => $val) {
            $sanitized[$key] = $this->trimSanitizeArray($val);
        }

        foreach ($rules as $field => $ruleString) {
            $value = $sanitized[$field] ?? null;
            $rulesList = array_filter(array_map('trim', explode('|', $ruleString)));

            foreach ($rulesList as $rule) {
                $name = $rule;
                $params = [];
                if (strpos($rule, ':') !== false) {
                    [$name, $paramStr] = explode(':', $rule, 2);
                    // support comma-separated params
                    $params = array_map('trim', explode(',', $paramStr));
                }

                switch ($name) {
                    case 'required':
                        if ($value === null || (is_string($value) && trim($value) === '') || (is_array($value) && count(array_filter($value, fn($v) => $v !== null && $v !== '')) === 0)) {
                            $errors[$field][] = "$field is required";
                        }
                        break;
                    case 'string':
                        if ($value !== null && !$this->isString($value)) {
                            $errors[$field][] = "$field must be a string";
                        }
                        break;
                    case 'email':
                        if ($value !== null && !$this->isEmail($value)) {
                            $errors[$field][] = "Invalid email format";
                        }
                        break;
                    case 'integer':
                        if ($value !== null && !$this->isInteger($value)) {
                            $errors[$field][] = "$field must be an integer";
                        }
                        break;
                    case 'numeric':
                        if ($value !== null && !$this->isNumeric($value)) {
                            $errors[$field][] = "$field must be numeric";
                        }
                        break;
                    case 'min':
                        $min = (float)($params[0] ?? 0);
                        if ($value !== null && !$this->min($value, $min)) {
                            $errors[$field][] = "$field must be at least {$min}";
                        }
                        break;
                    case 'max':
                        $max = (float)($params[0] ?? 0);
                        if ($value !== null && !$this->max($value, $max)) {
                            $errors[$field][] = "$field must be at most {$max}";
                        }
                        break;
                    case 'between':
                        $min = $params[0] ?? null;
                        $max = $params[1] ?? null;
                        if ($value !== null && ($min === null || $max === null || !$this->between($value, $min, $max))) {
                            $errors[$field][] = "$field must be between {$min} and {$max}";
                        }
                        break;
                    case 'in':
                        if ($value !== null && !$this->in($params, $value)) {
                            $errors[$field][] = "$field must be one of: " . implode(', ', $params);
                        }
                        break;
                    case 'regex':
                        $pattern = $params[0] ?? '';
                        if ($pattern && $value !== null && !$this->regex($value, $pattern)) {
                            $errors[$field][] = "$field format is invalid";
                        }
                        break;
                    case 'confirmed':
                        $other = $params[0] ?? ($field . '_confirmation');
                        if (!$this->confirmed($sanitized, $field, $other)) {
                            $errors[$field][] = "$field does not match $other";
                        }
                        break;
                }
            }
        }

        return [$sanitized, $errors];
    }
}