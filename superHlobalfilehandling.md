## PHP Superglobals, File Handling & HTML Special Characters

### 1. GET Request

- Sends data through URL.
- Access using `$_GET`.

```php
$name = $_GET['name'];
```

### 2. POST Request

- Sends data through HTTP Request Body.
- Access using `$_POST`.

```php
$name = $_POST['name'];
```

### 3. Cookies

- Stores small data in the user's browser.
- `setcookie()` → Create Cookie.
- `$_COOKIE` → Read Cookie.

```php
setcookie("username", "Alamin", time() + 3600, "/");

echo $_COOKIE['username'] ?? "Not found";
```

### 4. Server Variables (`$_SERVER`)

Provides server and request information.

| Variable                     | Purpose             |
| ---------------------------- | ------------------- |
| `$_SERVER['PHP_SELF']`       | Current Script Path |
| `$_SERVER['SERVER_NAME']`    | Server Hostname     |
| `$_SERVER['REQUEST_METHOD']` | GET / POST          |
| `$_SERVER['HTTP_HOST']`      | Request Host        |
| `$_SERVER['SERVER_PORT']`    | Server Port         |

### 5. File Handling

| Function              | Purpose          |
| --------------------- | ---------------- |
| `fopen()`             | Open File        |
| `fread()`             | Read File        |
| `fwrite()`            | Write File       |
| `fclose()`            | Close File       |
| `file_get_contents()` | Read Entire File |
| `file_put_contents()` | Write File       |
| `file_exists()`       | Check File       |
| `unlink()`            | Delete File      |

**Examples:**

```php
file_put_contents("data.txt", "Hello Alamin!");

echo file_get_contents("data.txt");
```

### 6. File Upload (`$_FILES`)

Used to receive uploaded file information.

```php
$_FILES['myfile']['name'];
$_FILES['myfile']['size'];
$_FILES['myfile']['tmp_name'];
$_FILES['myfile']['error'];
```

HTML Form requires:

```html
<form method="POST" enctype="multipart/form-data">
  <input type="file" name="myfile" />
  <button type="submit">Upload</button>
</form>
```

### 7. htmlspecialchars()

Converts special HTML characters into HTML entities to prevent unwanted HTML execution and reduce XSS risks.

```php
$text = "<h1>Hello</h1>";

echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
```

**Output:**

```text
&lt;h1&gt;Hello&lt;/h1&gt;
```

### Quick Revision

| Topic         | Function / Variable       |
| ------------- | ------------------------- |
| GET           | `$_GET`                   |
| POST          | `$_POST`                  |
| Cookies       | `setcookie()`, `$_COOKIE` |
| Server        | `$_SERVER`                |
| File Upload   | `$_FILES`                 |
| File Read     | `file_get_contents()`     |
| File Write    | `file_put_contents()`     |
| HTML Escaping | `htmlspecialchars()`      |
