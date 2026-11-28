# PHP User-Defined Functions

A function is a reusable block of code that performs a specific task.

## 1. Basic Function

```php
function sayHello() {
    echo "Hello Alamin!";
}

sayHello();
```

**Output:**

```text
Hello Alamin!
```

## 2. Function with Parameters

Parameters are variables passed into a function.

```php
function greet($name) {
    echo "Hello $name";
}

greet("Alamin");
```

**Output:** `Hello Alamin`

## 3. Function with Multiple Parameters

```php
function add($a, $b) {
    echo $a + $b;
}

add(10, 20);
```

**Output:** `30`

## 4. Function with Return

`return` sends a value back from the function.

```php
function add($a, $b) {
    return $a + $b;
}

$result = add(10, 20);

echo $result;
```

**Output:** `30`

## 5. Default Parameter

A default value is used when no argument is provided.

```php
function greet($name = "Guest") {
    echo "Hello $name";
}

greet();
greet("Alamin");
```

**Output:**

```text
Hello Guest
Hello Alamin
```

## 6. Type Declaration

Specify the expected parameter and return types.

```php
function add(int $a, int $b): int {
    return $a + $b;
}

echo add(10, 20);
```

## 7. Passing Arguments by Reference

Use `&` to modify the original variable.

```php
function updateValue(&$number) {
    $number = 100;
}

$value = 50;

updateValue($value);

echo $value;
```

**Output:** `100`

## 8. Variable-Length Arguments

Use `...` to accept multiple arguments.

```php
function sum(...$numbers) {
    return array_sum($numbers);
}

echo sum(10, 20, 30, 40);
```

**Output:** `100`

## 9. Anonymous Function

A function without a name, stored in a variable.

```php
$greet = function($name) {
    return "Hello $name";
};

echo $greet("Alamin");
```

## 10. Arrow Function

A shorter syntax for simple functions.

```php
$add = fn($a, $b) => $a + $b;

echo $add(10, 20);
```

## 11. Recursive Function

A function that calls itself.

```php
function countdown($number) {
    if ($number <= 0) {
        return;
    }

    echo $number . "<br>";

    countdown($number - 1);
}

countdown(5);
```

## Quick Revision

| Function Type       | Purpose                   |
| ------------------- | ------------------------- |
| Basic Function      | Create reusable code      |
| Parameters          | Receive input             |
| Multiple Parameters | Receive multiple inputs   |
| Return              | Send result back          |
| Default Parameter   | Use default values        |
| Type Declaration    | Specify data types        |
| Reference (`&`)     | Modify original variable  |
| Variadic (`...`)    | Accept multiple arguments |
| Anonymous           | Function without a name   |
| Arrow (`fn`)        | Short function syntax     |
| Recursive           | Function calls itself     |
