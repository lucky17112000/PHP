## PHP Type Conversion

Type Conversion means changing a variable's data type from one type to another.

### 1. Implicit Type Conversion (Type Juggling)

PHP automatically converts data types when needed.

```php
$num = "10";
$result = $num + 5;

var_dump($result); // int(15)
```

### 2. Explicit Type Conversion (Type Casting)

Programmers manually convert a variable's data type.

```php
$num = "25";

$intNum = (int)$num;
$floatNum = (float)$num;
$stringNum = (string)$num;
$boolNum = (bool)$num;
```

### Common Type Casting

| Casting    | Data Type |
| ---------- | --------- |
| `(int)`    | Integer   |
| `(float)`  | Float     |
| `(string)` | String    |
| `(bool)`   | Boolean   |
| `(array)`  | Array     |
| `(object)` | Object    |

### Quick Revision

- **Implicit:** Automatic conversion by PHP.
- **Explicit:** Manual conversion by programmer.
- `(int)$num` → Converts to Integer.
- `(string)$num` → Converts to String.
