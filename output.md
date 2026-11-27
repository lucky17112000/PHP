## PHP Output Functions

PHP provides several output functions to display variable values and information.

### Output Functions

| Function       | Purpose                                   |
| -------------- | ----------------------------------------- |
| `echo`         | Displays output                           |
| `print`        | Displays output, returns `1`              |
| `print_r()`    | Displays readable variable information    |
| `var_dump()`   | Displays data type and value              |
| `var_export()` | Displays PHP representation of a variable |

### Examples

```php
<?php

$name = "Alamin";
$colors = ["Red", "Green", "Blue"];

echo $name;

print "Hello World";

print_r($colors);

var_dump($name);

var_export($name);

?>
```

### Quick Revision

- `echo` → General output
- `print` → Output + returns 1
- `print_r()` → Readable array output
- `var_dump()` → Type + value
- `var_export()` → PHP code representation
