<?php

namespace ApnaPHP\Support;

/**
 * ApnaPHP Form Helper
 * 
 * Form generation and CSRF protection utilities
 */
class Form
{
  /**
   * Generate CSRF token
   */
  public static function csrfToken(): string
  {
    if (!isset($_SESSION)) {
      session_start();
    }

    if (!isset($_SESSION['_token'])) {
      $_SESSION['_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_token'];
  }

  /**
   * Generate CSRF token input field
   */
  public static function csrf(): string
  {
    return '<input type="hidden" name="_token" value="' . self::csrfToken() . '">';
  }

  /**
   * Verify CSRF token
   */
  public static function verifyCsrfToken(string $token): bool
  {
    if (!isset($_SESSION)) {
      session_start();
    }

    return isset($_SESSION['_token']) && hash_equals($_SESSION['_token'], $token);
  }

  /**
   * Generate form open tag
   */
  public static function open(string $action = '', string $method = 'POST', array $attributes = []): string
  {
    $defaultAttributes = [
      'method' => $method,
      'action' => $action
    ];

    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    return "<form{$attributeString}>" . self::csrf();
  }

  /**
   * Generate form close tag
   */
  public static function close(): string
  {
    return '</form>';
  }

  /**
   * Generate input field
   */
  public static function input(string $type, string $name, mixed $value = '', array $attributes = []): string
  {
    $defaultAttributes = [
      'type' => $type,
      'name' => $name,
      'value' => $value
    ];

    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    return "<input{$attributeString}>";
  }

  /**
   * Generate text input
   */
  public static function text(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('text', $name, $value, $attributes);
  }

  /**
   * Generate email input
   */
  public static function email(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('email', $name, $value, $attributes);
  }

  /**
   * Generate password input
   */
  public static function password(string $name, array $attributes = []): string
  {
    return self::input('password', $name, '', $attributes);
  }

  /**
   * Generate hidden input
   */
  public static function hidden(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('hidden', $name, $value, $attributes);
  }

  /**
   * Generate textarea
   */
  public static function textarea(string $name, mixed $value = '', array $attributes = []): string
  {
    $defaultAttributes = ['name' => $name];
    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    return "<textarea{$attributeString}>{$value}</textarea>";
  }

  /**
   * Generate select dropdown
   */
  public static function select(string $name, array $options = [], mixed $selected = null, array $attributes = []): string
  {
    $defaultAttributes = ['name' => $name];
    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    $html = "<select{$attributeString}>";

    foreach ($options as $value => $label) {
      $isSelected = ($selected !== null && $value == $selected) ? ' selected' : '';
      $html .= "<option value=\"{$value}\"{$isSelected}>{$label}</option>";
    }

    $html .= '</select>';
    return $html;
  }

  /**
   * Generate checkbox
   */
  public static function checkbox(string $name, mixed $value = 1, bool $checked = false, array $attributes = []): string
  {
    $defaultAttributes = [
      'type' => 'checkbox',
      'name' => $name,
      'value' => $value
    ];

    if ($checked) {
      $defaultAttributes['checked'] = 'checked';
    }

    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    return "<input{$attributeString}>";
  }

  /**
   * Generate radio button
   */
  public static function radio(string $name, mixed $value, bool $checked = false, array $attributes = []): string
  {
    $defaultAttributes = [
      'type' => 'radio',
      'name' => $name,
      'value' => $value
    ];

    if ($checked) {
      $defaultAttributes['checked'] = 'checked';
    }

    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    return "<input{$attributeString}>";
  }

  /**
   * Generate submit button
   */
  public static function submit(string $text = 'Submit', array $attributes = []): string
  {
    $defaultAttributes = [
      'type' => 'submit',
      'value' => $text
    ];

    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    return "<input{$attributeString}>";
  }

  /**
   * Generate button
   */
  public static function button(string $text, array $attributes = []): string
  {
    $defaultAttributes = ['type' => 'button'];
    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    return "<button{$attributeString}>{$text}</button>";
  }

  /**
   * Generate label
   */
  public static function label(string $text, string $for = '', array $attributes = []): string
  {
    $defaultAttributes = [];
    if ($for) {
      $defaultAttributes['for'] = $for;
    }

    $attributes = array_merge($defaultAttributes, $attributes);
    $attributeString = self::buildAttributes($attributes);

    return "<label{$attributeString}>{$text}</label>";
  }

  /**
   * Generate method spoofing input for PUT/PATCH/DELETE
   */
  public static function method(string $method): string
  {
    return self::hidden('_method', strtoupper($method));
  }

  /**
   * Build HTML attributes string
   */
  private static function buildAttributes(array $attributes): string
  {
    $attributeString = '';

    foreach ($attributes as $key => $value) {
      if ($value === true) {
        $attributeString .= " {$key}";
      } elseif ($value !== false && $value !== null) {
        $attributeString .= " {$key}=\"" . htmlspecialchars($value) . "\"";
      }
    }

    return $attributeString;
  }

  /**
   * Generate file input
   */
  public static function file(string $name, array $attributes = []): string
  {
    return self::input('file', $name, '', $attributes);
  }

  /**
   * Generate number input
   */
  public static function number(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('number', $name, $value, $attributes);
  }

  /**
   * Generate date input
   */
  public static function date(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('date', $name, $value, $attributes);
  }

  /**
   * Generate time input
   */
  public static function time(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('time', $name, $value, $attributes);
  }

  /**
   * Generate datetime-local input
   */
  public static function datetime(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('datetime-local', $name, $value, $attributes);
  }

  /**
   * Generate URL input
   */
  public static function url(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('url', $name, $value, $attributes);
  }

  /**
   * Generate tel input
   */
  public static function tel(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('tel', $name, $value, $attributes);
  }

  /**
   * Generate search input
   */
  public static function search(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('search', $name, $value, $attributes);
  }

  /**
   * Generate color input
   */
  public static function color(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('color', $name, $value, $attributes);
  }

  /**
   * Generate range input
   */
  public static function range(string $name, mixed $value = '', array $attributes = []): string
  {
    return self::input('range', $name, $value, $attributes);
  }
}
