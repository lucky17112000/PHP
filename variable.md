## PHP Variables

A variable is a container used to store data.

### Syntax

```php
$name = "Alamin";
$age = 24;
$cgpa = 3.67;
```

### Rules

- Starts with `$` symbol.
- Must start with a letter or `_`.
- Cannot start with a number.
- Case-sensitive.
- No spaces allowed.

### Data Types

- String
- Integer
- Float
- Boolean
- Array
- NULL

### Example

```php
$name = "Alamin";
$age = 24;

echo $name;
echo $age;
```

**Note:** PHP automatically determines the variable's data type.

## PHP Data Type Checking Functions

PHP provides built-in functions to check a variable's data type.

| Function      | Purpose                 |
| ------------- | ----------------------- |
| `gettype()`   | Returns data type       |
| `var_dump()`  | Displays type and value |
| `is_string()` | Checks String           |
| `is_int()`    | Checks Integer          |
| `is_float()`  | Checks Float            |
| `is_bool()`   | Checks Boolean          |
| `is_array()`  | Checks Array            |
| `is_null()`   | Checks NULL             |

### Example

```php
<?php

$age = 25;

echo gettype($age);

var_dump($age);
var_dump(is_int($age));

?>
```

**Output:**

```text
integer
int(25)
bool(true)
```

**Remember:**

- `gettype()` → Data type
- `var_dump()` → Data type + Value
- `is_*()` → Returns true or false
