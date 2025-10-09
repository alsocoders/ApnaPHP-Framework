<?php

namespace ApnaPHP\Support;

/**
 * ApnaPHP Validation
 * 
 * Comprehensive validation system for form data and API requests
 */
class Validation
{
  private array $rules = [];
  private array $messages = [];
  private array $errors = [];
  private array $data = [];

  public function __construct(array $data = [])
  {
    $this->data = $data;
  }

  /**
   * Set validation rules
   */
  public function rules(array $rules): self
  {
    $this->rules = $rules;
    return $this;
  }

  /**
   * Set custom error messages
   */
  public function messages(array $messages): self
  {
    $this->messages = $messages;
    return $this;
  }

  /**
   * Validate the data
   */
  public function validate(): bool
  {
    $this->errors = [];

    foreach ($this->rules as $field => $ruleSet) {
      $value = $this->data[$field] ?? null;
      $fieldRules = is_string($ruleSet) ? explode('|', $ruleSet) : $ruleSet;

      // Check if field is nullable and empty
      $isNullable = in_array('nullable', $fieldRules);
      $isEmpty = empty($value);

      // If field is nullable and empty, skip all validations
      if ($isNullable && $isEmpty) {
        continue;
      }

      foreach ($fieldRules as $rule) {
        $ruleName = $rule;
        $ruleValue = null;

        if (str_contains($rule, ':')) {
          [$ruleName, $ruleValue] = explode(':', $rule, 2);
        }

        // Skip nullable rule itself
        if ($ruleName === 'nullable') {
          continue;
        }

        $error = $this->validateField($field, $value, $ruleName, $ruleValue, $fieldRules);
        if ($error) {
          $this->errors[$field][] = $error;
        }
      }
    }

    return empty($this->errors);
  }

  /**
   * Validate a single field
   * 
   * @param array $allRules All rules for this field to determine context
   */
  private function validateField(string $field, mixed $value, string $rule, mixed $ruleValue, array $allRules = []): ?string
  {
    $messageKey = "{$field}.{$rule}";
    $customMessage = $this->messages[$messageKey] ?? null;

    // Determine if field should be treated as string or numeric based on rules
    $hasStringRules = array_intersect($allRules, ['string', 'email', 'alpha', 'alpha_dash', 'alpha_num', 'regex', 'not_regex']);
    $hasIntegerRules = array_intersect($allRules, ['integer', 'numeric']);
    $treatAsString = !empty($hasStringRules) || (is_string($value) && empty($hasIntegerRules));

    switch ($rule) {
      case 'required':
        if (empty($value)) {
          return $customMessage ?: "The {$field} field is required.";
        }
        break;

      case 'min':
        // Check based on field type context
        if ($treatAsString) {
          // Treat as string - check length
          if (strlen((string)$value) < $ruleValue) {
            return $customMessage ?: "The {$field} must be at least {$ruleValue} characters.";
          }
        } else {
          // Treat as numeric - check value
          if ($value < $ruleValue) {
            return $customMessage ?: "The {$field} must be at least {$ruleValue}.";
          }
        }
        break;

      case 'max':
        // Check based on field type context
        if ($treatAsString) {
          // Treat as string - check length
          if (strlen((string)$value) > $ruleValue) {
            return $customMessage ?: "The {$field} may not be greater than {$ruleValue} characters.";
          }
        } else {
          // Treat as numeric - check value
          if ($value > $ruleValue) {
            return $customMessage ?: "The {$field} may not be greater than {$ruleValue}.";
          }
        }
        break;

      case 'email':
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
          return $customMessage ?: "The {$field} must be a valid email address.";
        }
        break;

      case 'numeric':
        if (!is_numeric($value)) {
          return $customMessage ?: "The {$field} must be a number.";
        }
        break;

      case 'integer':
        if (!is_int($value) && !ctype_digit($value)) {
          return $customMessage ?: "The {$field} must be an integer.";
        }
        break;

      case 'float':
        if (!is_float($value) && !is_numeric($value)) {
          return $customMessage ?: "The {$field} must be a float.";
        }
        break;

      case 'url':
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
          return $customMessage ?: "The {$field} must be a valid URL.";
        }
        break;

      case 'alpha':
        if (!ctype_alpha($value)) {
          return $customMessage ?: "The {$field} must contain only letters.";
        }
        break;

      case 'alpha_num':
        if (!ctype_alnum($value)) {
          return $customMessage ?: "The {$field} must contain only letters and numbers.";
        }
        break;

      case 'alpha_dash':
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $value)) {
          return $customMessage ?: "The {$field} must contain only letters, numbers, dashes and underscores.";
        }
        break;

      case 'regex':
        if (!preg_match($ruleValue, $value)) {
          return $customMessage ?: "The {$field} format is invalid.";
        }
        break;

      case 'in':
        $allowedValues = explode(',', $ruleValue);
        if (!in_array($value, $allowedValues)) {
          return $customMessage ?: "The selected {$field} is invalid.";
        }
        break;

      case 'not_in':
        $forbiddenValues = explode(',', $ruleValue);
        if (in_array($value, $forbiddenValues)) {
          return $customMessage ?: "The selected {$field} is invalid.";
        }
        break;

      case 'between':
        $limits = explode(',', $ruleValue);
        if (count($limits) === 2) {
          $min = (int)$limits[0];
          $max = (int)$limits[1];
          if (strlen($value) < $min || strlen($value) > $max) {
            return $customMessage ?: "The {$field} must be between {$min} and {$max} characters.";
          }
        }
        break;

      case 'size':
        if (strlen($value) != $ruleValue) {
          return $customMessage ?: "The {$field} must be exactly {$ruleValue} characters.";
        }
        break;

      case 'confirmed':
        $confirmField = $field . '_confirmation';
        if (!isset($this->data[$confirmField]) || $value !== $this->data[$confirmField]) {
          return $customMessage ?: "The {$field} confirmation does not match.";
        }
        break;

      case 'different':
        if (!isset($this->data[$ruleValue]) || $value === $this->data[$ruleValue]) {
          return $customMessage ?: "The {$field} and {$ruleValue} must be different.";
        }
        break;

      case 'same':
        if (!isset($this->data[$ruleValue]) || $value !== $this->data[$ruleValue]) {
          return $customMessage ?: "The {$field} and {$ruleValue} must match.";
        }
        break;

      case 'date':
        if (!strtotime($value)) {
          return $customMessage ?: "The {$field} is not a valid date.";
        }
        break;

      case 'before':
        if (strtotime($value) >= strtotime($ruleValue)) {
          return $customMessage ?: "The {$field} must be a date before {$ruleValue}.";
        }
        break;

      case 'after':
        if (strtotime($value) <= strtotime($ruleValue)) {
          return $customMessage ?: "The {$field} must be a date after {$ruleValue}.";
        }
        break;

      case 'file':
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
          return $customMessage ?: "The {$field} must be a valid file.";
        }
        break;

      case 'image':
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
          $imageInfo = getimagesize($_FILES[$field]['tmp_name']);
          if ($imageInfo === false) {
            return $customMessage ?: "The {$field} must be an image.";
          }
        }
        break;

      case 'mimes':
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
          $allowedMimes = explode(',', $ruleValue);
          $fileMime = mime_content_type($_FILES[$field]['tmp_name']);
          if (!in_array($fileMime, $allowedMimes)) {
            return $customMessage ?: "The {$field} must be a file of type: " . implode(', ', $allowedMimes) . ".";
          }
        }
        break;

      case 'max_file_size':
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
          $maxSize = (int)$ruleValue * 1024; // Convert KB to bytes
          if ($_FILES[$field]['size'] > $maxSize) {
            return $customMessage ?: "The {$field} may not be greater than {$ruleValue} kilobytes.";
          }
        }
        break;

      case 'min_length':
        if (strlen($value) < $ruleValue) {
          return $customMessage ?: "The {$field} must be at least {$ruleValue} characters.";
        }
        break;

      case 'max_length':
        if (strlen($value) > $ruleValue) {
          return $customMessage ?: "The {$field} may not be greater than {$ruleValue} characters.";
        }
        break;

      case 'length':
        if (strlen($value) != $ruleValue) {
          return $customMessage ?: "The {$field} must be exactly {$ruleValue} characters.";
        }
        break;

      case 'boolean':
        if (!in_array($value, [true, false, 1, 0, '1', '0', 'true', 'false', 'on', 'off', 'yes', 'no'], true)) {
          return $customMessage ?: "The {$field} field must be true or false.";
        }
        break;

      case 'array':
        if (!is_array($value)) {
          return $customMessage ?: "The {$field} must be an array.";
        }
        break;

      case 'string':
        if (!is_string($value)) {
          return $customMessage ?: "The {$field} must be a string.";
        }
        break;

      case 'json':
        if (!is_string($value) || json_decode($value) === null) {
          return $customMessage ?: "The {$field} must be a valid JSON string.";
        }
        break;

      case 'ip':
        if (!filter_var($value, FILTER_VALIDATE_IP)) {
          return $customMessage ?: "The {$field} must be a valid IP address.";
        }
        break;

      case 'ipv4':
        if (!filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
          return $customMessage ?: "The {$field} must be a valid IPv4 address.";
        }
        break;

      case 'ipv6':
        if (!filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
          return $customMessage ?: "The {$field} must be a valid IPv6 address.";
        }
        break;

      case 'uuid':
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value)) {
          return $customMessage ?: "The {$field} must be a valid UUID.";
        }
        break;

      case 'credit_card':
        if (!$this->validateCreditCard($value)) {
          return $customMessage ?: "The {$field} must be a valid credit card number.";
        }
        break;

      case 'phone':
        if (!$this->validatePhone($value)) {
          return $customMessage ?: "The {$field} must be a valid phone number.";
        }
        break;

      case 'postal_code':
        if (!$this->validatePostalCode($value)) {
          return $customMessage ?: "The {$field} must be a valid postal code.";
        }
        break;

      case 'timezone':
        if (!in_array($value, timezone_identifiers_list())) {
          return $customMessage ?: "The {$field} must be a valid timezone.";
        }
        break;

      case 'date_format':
        $date = \DateTime::createFromFormat($ruleValue, $value);
        if (!$date || $date->format($ruleValue) !== $value) {
          return $customMessage ?: "The {$field} does not match the format {$ruleValue}.";
        }
        break;

      case 'dimensions':
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
          $imageInfo = getimagesize($_FILES[$field]['tmp_name']);
          if ($imageInfo) {
            [$width, $height] = $imageInfo;
            $dimensions = explode(',', $ruleValue);
            foreach ($dimensions as $dimension) {
              $dimension = trim($dimension);
              if (str_contains($dimension, '=')) {
                [$key, $val] = explode('=', $dimension, 2);
                $val = (int)$val;
                switch ($key) {
                  case 'min_width':
                    if ($width < $val) return $customMessage ?: "The {$field} image width must be at least {$val} pixels.";
                    break;
                  case 'max_width':
                    if ($width > $val) return $customMessage ?: "The {$field} image width must not exceed {$val} pixels.";
                    break;
                  case 'min_height':
                    if ($height < $val) return $customMessage ?: "The {$field} image height must be at least {$val} pixels.";
                    break;
                  case 'max_height':
                    if ($height > $val) return $customMessage ?: "The {$field} image height must not exceed {$val} pixels.";
                    break;
                  case 'width':
                    if ($width != $val) return $customMessage ?: "The {$field} image width must be exactly {$val} pixels.";
                    break;
                  case 'height':
                    if ($height != $val) return $customMessage ?: "The {$field} image height must be exactly {$val} pixels.";
                    break;
                }
              }
            }
          }
        }
        break;

      case 'unique':
        // This would typically check against a database
        // For now, we'll return null (pass validation)
        break;

      case 'exists':
        // This would typically check against a database
        // For now, we'll return null (pass validation)
        break;

      // Advanced conditional validation rules
      case 'required_if':
        $condition = explode(',', $ruleValue, 2);
        $otherField = $condition[0];
        $otherValue = $condition[1] ?? '';
        if (isset($this->data[$otherField]) && $this->data[$otherField] == $otherValue && empty($value)) {
          return $customMessage ?: "The {$field} field is required when {$otherField} is {$otherValue}.";
        }
        break;

      case 'required_unless':
        $condition = explode(',', $ruleValue, 2);
        $otherField = $condition[0];
        $otherValue = $condition[1] ?? '';
        if (!isset($this->data[$otherField]) || $this->data[$otherField] != $otherValue) {
          if (empty($value)) {
            return $customMessage ?: "The {$field} field is required unless {$otherField} is {$otherValue}.";
          }
        }
        break;

      case 'required_with':
        $otherFields = explode(',', $ruleValue);
        $hasOtherField = false;
        foreach ($otherFields as $otherField) {
          if (isset($this->data[$otherField]) && !empty($this->data[$otherField])) {
            $hasOtherField = true;
            break;
          }
        }
        if ($hasOtherField && empty($value)) {
          return $customMessage ?: "The {$field} field is required when " . implode(' or ', $otherFields) . " is present.";
        }
        break;

      case 'required_without':
        $otherFields = explode(',', $ruleValue);
        $hasOtherField = false;
        foreach ($otherFields as $otherField) {
          if (isset($this->data[$otherField]) && !empty($this->data[$otherField])) {
            $hasOtherField = true;
            break;
          }
        }
        if (!$hasOtherField && empty($value)) {
          return $customMessage ?: "The {$field} field is required when " . implode(' or ', $otherFields) . " is not present.";
        }
        break;

      case 'required_with_all':
        $otherFields = explode(',', $ruleValue);
        $allPresent = true;
        foreach ($otherFields as $otherField) {
          if (!isset($this->data[$otherField]) || empty($this->data[$otherField])) {
            $allPresent = false;
            break;
          }
        }
        if ($allPresent && empty($value)) {
          return $customMessage ?: "The {$field} field is required when all of " . implode(', ', $otherFields) . " are present.";
        }
        break;

      case 'required_without_all':
        $otherFields = explode(',', $ruleValue);
        $allAbsent = true;
        foreach ($otherFields as $otherField) {
          if (isset($this->data[$otherField]) && !empty($this->data[$otherField])) {
            $allAbsent = false;
            break;
          }
        }
        if ($allAbsent && empty($value)) {
          return $customMessage ?: "The {$field} field is required when none of " . implode(', ', $otherFields) . " are present.";
        }
        break;

      case 'regex':
        if (!preg_match($ruleValue, $value)) {
          return $customMessage ?: "The {$field} format is invalid.";
        }
        break;

      case 'not_regex':
        if (preg_match($ruleValue, $value)) {
          return $customMessage ?: "The {$field} format is invalid.";
        }
        break;

      case 'alpha':
        if (!ctype_alpha($value)) {
          return $customMessage ?: "The {$field} may only contain letters.";
        }
        break;

      case 'alpha_dash':
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $value)) {
          return $customMessage ?: "The {$field} may only contain letters, numbers, dashes and underscores.";
        }
        break;

      case 'alpha_num':
        if (!ctype_alnum($value)) {
          return $customMessage ?: "The {$field} may only contain letters and numbers.";
        }
        break;

      case 'starts_with':
        $prefixes = explode(',', $ruleValue);
        $startsWith = false;
        foreach ($prefixes as $prefix) {
          if (str_starts_with($value, $prefix)) {
            $startsWith = true;
            break;
          }
        }
        if (!$startsWith) {
          return $customMessage ?: "The {$field} must start with one of the following: " . implode(', ', $prefixes) . ".";
        }
        break;

      case 'ends_with':
        $suffixes = explode(',', $ruleValue);
        $endsWith = false;
        foreach ($suffixes as $suffix) {
          if (str_ends_with($value, $suffix)) {
            $endsWith = true;
            break;
          }
        }
        if (!$endsWith) {
          return $customMessage ?: "The {$field} must end with one of the following: " . implode(', ', $suffixes) . ".";
        }
        break;

      case 'in_array':
        $allowedValues = explode(',', $ruleValue);
        if (!in_array($value, $allowedValues)) {
          return $customMessage ?: "The selected {$field} is invalid.";
        }
        break;

      case 'not_in':
        $forbiddenValues = explode(',', $ruleValue);
        if (in_array($value, $forbiddenValues)) {
          return $customMessage ?: "The selected {$field} is invalid.";
        }
        break;

      case 'distinct':
        if (is_array($value)) {
          if (count($value) !== count(array_unique($value))) {
            return $customMessage ?: "The {$field} field has duplicate values.";
          }
        }
        break;

      case 'file':
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
          return $customMessage ?: "The {$field} must be a valid file.";
        }
        break;

      case 'image':
        if (isset($_FILES[$field])) {
          $imageInfo = getimagesize($_FILES[$field]['tmp_name']);
          if ($imageInfo === false) {
            return $customMessage ?: "The {$field} must be an image.";
          }
        }
        break;

      case 'mimes':
        if (isset($_FILES[$field])) {
          $allowedMimes = explode(',', $ruleValue);
          $fileMime = mime_content_type($_FILES[$field]['tmp_name']);
          if (!in_array($fileMime, $allowedMimes)) {
            return $customMessage ?: "The {$field} must be a file of type: " . implode(', ', $allowedMimes) . ".";
          }
        }
        break;

      case 'mimetypes':
        if (isset($_FILES[$field])) {
          $allowedMimes = explode(',', $ruleValue);
          $fileMime = mime_content_type($_FILES[$field]['tmp_name']);
          if (!in_array($fileMime, $allowedMimes)) {
            return $customMessage ?: "The {$field} must be a file of type: " . implode(', ', $allowedMimes) . ".";
          }
        }
        break;

      case 'between':
        $limits = explode(',', $ruleValue, 2);
        $min = (int) $limits[0];
        $max = (int) $limits[1];
        if (is_numeric($value)) {
          if ($value < $min || $value > $max) {
            return $customMessage ?: "The {$field} must be between {$min} and {$max}.";
          }
        } else {
          $length = strlen($value);
          if ($length < $min || $length > $max) {
            return $customMessage ?: "The {$field} must be between {$min} and {$max} characters.";
          }
        }
        break;

      case 'gt':
        if (is_numeric($value) && is_numeric($ruleValue)) {
          if ($value <= $ruleValue) {
            return $customMessage ?: "The {$field} must be greater than {$ruleValue}.";
          }
        } elseif (isset($this->data[$ruleValue])) {
          $otherValue = $this->data[$ruleValue];
          if (is_numeric($value) && is_numeric($otherValue) && $value <= $otherValue) {
            return $customMessage ?: "The {$field} must be greater than {$ruleValue}.";
          }
        }
        break;

      case 'gte':
        if (is_numeric($value) && is_numeric($ruleValue)) {
          if ($value < $ruleValue) {
            return $customMessage ?: "The {$field} must be greater than or equal to {$ruleValue}.";
          }
        } elseif (isset($this->data[$ruleValue])) {
          $otherValue = $this->data[$ruleValue];
          if (is_numeric($value) && is_numeric($otherValue) && $value < $otherValue) {
            return $customMessage ?: "The {$field} must be greater than or equal to {$ruleValue}.";
          }
        }
        break;

      case 'lt':
        if (is_numeric($value) && is_numeric($ruleValue)) {
          if ($value >= $ruleValue) {
            return $customMessage ?: "The {$field} must be less than {$ruleValue}.";
          }
        } elseif (isset($this->data[$ruleValue])) {
          $otherValue = $this->data[$ruleValue];
          if (is_numeric($value) && is_numeric($otherValue) && $value >= $otherValue) {
            return $customMessage ?: "The {$field} must be less than {$ruleValue}.";
          }
        }
        break;

      case 'lte':
        if (is_numeric($value) && is_numeric($ruleValue)) {
          if ($value > $ruleValue) {
            return $customMessage ?: "The {$field} must be less than or equal to {$ruleValue}.";
          }
        } elseif (isset($this->data[$ruleValue])) {
          $otherValue = $this->data[$ruleValue];
          if (is_numeric($value) && is_numeric($otherValue) && $value > $otherValue) {
            return $customMessage ?: "The {$field} must be less than or equal to {$ruleValue}.";
          }
        }
        break;

      default:
        // Custom validation rule
        if (method_exists($this, 'validate' . ucfirst($rule))) {
          $method = 'validate' . ucfirst($rule);
          if (!$this->$method($value, $ruleValue)) {
            return $customMessage ?: "The {$field} is invalid.";
          }
        }
        break;
    }

    return null;
  }

  /**
   * Get validation errors
   */
  public function errors(): array
  {
    return $this->errors;
  }

  /**
   * Get first error for a field
   */
  public function firstError(string $field): ?string
  {
    return $this->errors[$field][0] ?? null;
  }

  /**
   * Check if field has errors
   */
  public function hasError(string $field): bool
  {
    return isset($this->errors[$field]) && !empty($this->errors[$field]);
  }

  /**
   * Get all errors as a flat array
   */
  public function allErrors(): array
  {
    $allErrors = [];
    foreach ($this->errors as $fieldErrors) {
      $allErrors = array_merge($allErrors, $fieldErrors);
    }
    return $allErrors;
  }

  /**
   * Get validated data
   */
  public function validated(): array
  {
    $validated = [];
    foreach ($this->rules as $field => $ruleSet) {
      if (isset($this->data[$field])) {
        $validated[$field] = $this->data[$field];
      }
    }
    return $validated;
  }

  /**
   * Get only specified fields
   */
  public function only(array $fields): array
  {
    $result = [];
    foreach ($fields as $field) {
      if (isset($this->data[$field])) {
        $result[$field] = $this->data[$field];
      }
    }
    return $result;
  }

  /**
   * Get all except specified fields
   */
  public function except(array $fields): array
  {
    return array_diff_key($this->data, array_flip($fields));
  }

  /**
   * Check if validation passed
   */
  public function passes(): bool
  {
    return empty($this->errors);
  }

  /**
   * Check if validation failed
   */
  public function fails(): bool
  {
    return !empty($this->errors);
  }

  /**
   * Get data for a specific field
   */
  public function get(string $field, mixed $default = null): mixed
  {
    return $this->data[$field] ?? $default;
  }

  /**
   * Set data for a specific field
   */
  public function set(string $field, mixed $value): self
  {
    $this->data[$field] = $value;
    return $this;
  }

  /**
   * Check if field exists in data
   */
  public function has(string $field): bool
  {
    return isset($this->data[$field]);
  }

  /**
   * Get all data
   */
  public function all(): array
  {
    return $this->data;
  }

  /**
   * Validate credit card using Luhn algorithm
   */
  private function validateCreditCard(string $value): bool
  {
    // Remove spaces and dashes
    $value = preg_replace('/[\s-]/', '', $value);

    // Check if it's numeric and has valid length
    if (!ctype_digit($value) || strlen($value) < 13 || strlen($value) > 19) {
      return false;
    }

    // Luhn algorithm
    $sum = 0;
    $length = strlen($value);

    for ($i = 0; $i < $length; $i++) {
      $digit = (int) $value[$length - $i - 1];

      if ($i % 2 === 1) {
        $digit *= 2;
        if ($digit > 9) {
          $digit -= 9;
        }
      }

      $sum += $digit;
    }

    return $sum % 10 === 0;
  }

  /**
   * Validate phone number
   */
  private function validatePhone(string $value): bool
  {
    // Remove all non-digit characters
    $phone = preg_replace('/[^\d]/', '', $value);

    // Check if it's a valid phone number length (7-15 digits)
    return strlen($phone) >= 7 && strlen($phone) <= 15;
  }

  /**
   * Validate postal code
   */
  private function validatePostalCode(string $value): bool
  {
    // Common postal code patterns
    $patterns = [
      '/^\d{5}(-\d{4})?$/', // US ZIP
      '/^[A-Z]\d[A-Z] \d[A-Z]\d$/', // Canadian postal
      '/^\d{5}$/', // German postal
      '/^\d{4}$/', // Australian postal
    ];

    foreach ($patterns as $pattern) {
      if (preg_match($pattern, strtoupper($value))) {
        return true;
      }
    }

    return false;
  }

  /**
   * Add custom validation rule
   */
  public function addRule(string $name, callable $callback): self
  {
    $this->customRules[$name] = $callback;
    return $this;
  }

  /**
   * Validate with custom rules
   */
  public function validateWithCustomRules(): bool
  {
    $this->errors = [];

    foreach ($this->rules as $field => $ruleSet) {
      $value = $this->data[$field] ?? null;
      $fieldRules = is_string($ruleSet) ? explode('|', $ruleSet) : $ruleSet;

      foreach ($fieldRules as $rule) {
        $ruleName = $rule;
        $ruleValue = null;

        if (str_contains($rule, ':')) {
          [$ruleName, $ruleValue] = explode(':', $rule, 2);
        }

        // Check if it's a custom rule
        if (isset($this->customRules[$ruleName])) {
          $error = call_user_func($this->customRules[$ruleName], $value, $ruleValue, $field, $this->data);
          if ($error) {
            $this->errors[$field][] = $error;
          }
        } else {
          $error = $this->validateField($field, $value, $ruleName, $ruleValue);
          if ($error) {
            $this->errors[$field][] = $error;
          }
        }
      }
    }

    return empty($this->errors);
  }

  /**
   * Get validation summary
   */
  public function summary(): array
  {
    return [
      'passed' => $this->passes(),
      'failed' => $this->fails(),
      'total_fields' => count($this->rules),
      'error_count' => count($this->allErrors()),
      'errors' => $this->errors,
    ];
  }

  /**
   * Get field validation status
   */
  public function fieldStatus(string $field): array
  {
    return [
      'field' => $field,
      'value' => $this->get($field),
      'has_errors' => $this->hasError($field),
      'errors' => $this->errors()[$field] ?? [],
      'first_error' => $this->firstError($field),
    ];
  }

  private array $customRules = [];
}
