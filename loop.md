# PHP Loops

Loops are used to execute a block of code repeatedly while a condition is true.

## 1. For Loop

Used when the number of iterations is known.

```php
for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}
```

## 2. While Loop

Runs while the condition is true.

```php
$i = 1;

while ($i <= 5) {
    echo $i . "<br>";
    $i++;
}
```

## 3. Do-While Loop

Executes the code at least once, then checks the condition.

```php
$i = 1;

do {
    echo $i . "<br>";
    $i++;
} while ($i <= 5);
```

## 4. Foreach Loop

Used to loop through arrays.

```php
$colors = ["Red", "Green", "Blue"];

foreach ($colors as $color) {
    echo $color . "<br>";
}
```

Access array keys and values:

```php
$person = [
    "name" => "Alamin",
    "age" => 25
];

foreach ($person as $key => $value) {
    echo "$key: $value <br>";
}
```

## 5. Break and Continue

**Break:** Stops the loop completely.

```php
for ($i = 1; $i <= 5; $i++) {
    if ($i == 3) {
        break;
    }
    echo $i;
}
```

**Continue:** Skips the current iteration.

```php
for ($i = 1; $i <= 5; $i++) {
    if ($i == 3) {
        continue;
    }
    echo $i;
}
```

## Quick Revision

| Loop       | Purpose                      |
| ---------- | ---------------------------- |
| `for`      | Known number of iterations   |
| `while`    | Runs while condition is true |
| `do-while` | Executes at least once       |
| `foreach`  | Iterates through arrays      |
| `break`    | Stops the loop               |
| `continue` | Skips current iteration      |
