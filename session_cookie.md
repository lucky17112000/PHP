# PHP: HTTP Stateless, Session & Cookie

## 1. HTTP কী?

HTTP-এর পূর্ণরূপ হলো **Hypertext Transfer Protocol**।

এটি একটি Communication Protocol, যার মাধ্যমে Browser (Client) এবং Web Server একে অপরের সঙ্গে Data আদান-প্রদান করে।

- **Request:** Browser থেকে Server-এর কাছে পাঠানো তথ্য।
- **Response:** Server থেকে Browser-এর কাছে পাঠানো উত্তর।

### HTTP Request-Response Flow

```text
Browser (Client)
       |
       | HTTP Request
       ↓
Web Server (Apache + PHP)
       |
       | Process Request
       ↓
HTTP Response
       |
       ↓
Browser (Client)
```

## 2. HTTP Stateless Protocol কী?

HTTP একটি Stateless Protocol। অর্থাৎ HTTP নিজে আগের Request-এর তথ্য মনে রাখে না।

ধরো:

1. User Login করল।
2. Server Login Successful Response দিল।
3. User Dashboard-এ গেল।
4. নতুন Request পাঠানো হলো।

HTTP নিজে থেকে জানে না যে User আগের Request-এ Login করেছিল।

এই সমস্যা সমাধানে Session এবং Cookie ব্যবহার করা হয়।

## 3. Cookie কী?

Cookie হলো ছোট Data, যা Browser-এ Store করা হয়।

**কেন ব্যবহার করি?**

- User-এর Preference মনে রাখতে।
- Language বা Theme সংরক্ষণ করতে।
- Session ID Browser-এ রাখতে।

### Cookie তৈরি করা

```php
<?php

setcookie("username", "Alamin", time() + 3600, "/");

?>
```

### Cookie Read করা

```php
<?php

echo $_COOKIE["username"] ?? "Cookie not found";

?>
```

### Cookie Delete করা

```php
<?php

setcookie("username", "", time() - 3600, "/");

?>
```

**মনে রাখবে:** `setcookie()` অবশ্যই কোনো Output পাঠানোর আগে ব্যবহার করতে হবে।

## 4. Session কী?

Session হলো Server-side Data Storage Mechanism।

এর মাধ্যমে Server একজন User-এর Data একাধিক Request-এর মধ্যে সংরক্ষণ করতে পারে।

**কেন ব্যবহার করি?**

- Login System তৈরি করতে।
- User Authentication করতে।
- Shopping Cart-এর Data রাখতে।
- User-এর Login State বজায় রাখতে।

### Session তৈরি করা

```php
<?php

session_start();

$_SESSION["username"] = "Alamin";
$_SESSION["age"] = 25;

?>
```

### Session Read করা

```php
<?php

session_start();

echo $_SESSION["username"] ?? "User not found";

?>
```

### Session Update করা

```php
<?php

session_start();

$_SESSION["username"] = "Rahim";

?>
```

### নির্দিষ্ট Session Variable Delete করা

```php
<?php

session_start();

unset($_SESSION["username"]);

?>
```

### সম্পূর্ণ Session Destroy করা

```php
<?php

session_start();

session_unset();
session_destroy();

?>
```

## 5. Session এবং Cookie কীভাবে একসঙ্গে কাজ করে?

এটাই সবচেয়ে গুরুত্বপূর্ণ বিষয়!

PHP-এর Default Session System-এ Session ID সাধারণত Cookie-এর মাধ্যমে Browser-এ পাঠানো হয়।

**Step 1: Session শুরু করা**

```php
session_start();
```

`session_start()` কল করলে PHP:

- আগে থেকে Session ID থাকলে সেটি ব্যবহার করে।
- না থাকলে নতুন Session তৈরি করে এবং Session ID Generate করে।
- প্রয়োজন অনুযায়ী Session ID Browser-এ Cookie হিসেবে পাঠায়।

**Step 2: Server-এ Session Data Store করা**

```php
$_SESSION["username"] = "Alamin";
$_SESSION["age"] = 25;
```

Server-এ Session Data Store হয়।

উদাহরণ:

```text
Session ID: abc123

username = Alamin
age = 25
```

**Step 3: Browser-এ Session ID Store করা**

PHP সাধারণত `PHPSESSID` নামে Cookie পাঠায়।

```text
Browser Cookie:

PHPSESSID = abc123
```

মনে রাখবে, Browser-এ পুরো Session Data যায় না। শুধু Session ID যায়।

**Step 4: পরবর্তী Request**

Browser পরবর্তী Request-এ Cookie-এর Session ID Server-এ পাঠায়।

```text
Cookie: PHPSESSID=abc123
```

Server এই ID ব্যবহার করে নিজের Session Storage থেকে সংশ্লিষ্ট Data খুঁজে বের করে।

### Complete Session Flow

```mermaid
flowchart TD
    A["Browser sends request"] --> B["PHP: session_start()"]
    B --> C{"Existing Session ID?"}
    C -->|No| D["Generate new Session ID"]
    C -->|Yes| E["Use existing Session ID"]
    D --> F["Store Session Data on Server"]
    E --> F
    F --> G["Send Session ID as Cookie"]
    G --> H["Browser stores PHPSESSID"]
    H --> I["Browser sends Cookie in next Request"]
    I --> J["Server finds Session using ID"]
    J --> K["Access Session Data"]
```

## 6. Session vs Cookie

| বিষয়          | Session                      | Cookie                  |
| ------------- | ---------------------------- | ----------------------- |
| Data Location | Server                       | Browser                 |
| PHP Access    | `$_SESSION`                  | `$_COOKIE`              |
| Start/Create  | `session_start()`            | `setcookie()`           |
| Main Purpose  | User Data ও Login State রাখা | Browser-এ Data রাখা     |
| Expiration    | Server Configuration অনুযায়ী | Expiry নির্ধারণ করা যায় |

## 7. গুরুত্বপূর্ণ বিষয়

- Cookie তৈরি করতে Session বাধ্যতামূলক নয়।
- Session এবং Cookie আলাদাভাবেও কাজ করতে পারে।
- PHP-এর Default Session System-এ Session ID Cookie দিয়ে Browser-এ পাঠানো হয়।
- `session_start()` Session তৈরি বা Resume করে।
- `session_start()` অবশ্যই Output পাঠানোর আগে কল করতে হবে।
- Session-এর Data Server-এ থাকে, Browser-এ শুধু Session ID থাকে।
- Session ID কাউকে প্রকাশ করা উচিত নয়।

## 8. Real-Life Example

ধরো, তুমি একটি Website-এ Login করলে।

1. Username এবং Password দিয়ে Login করলে।
2. PHP `session_start()` দিয়ে Session শুরু করল।
3. Server তোমার Login Information Session-এ রাখল।
4. PHP Browser-এ Session ID Cookie পাঠাল।
5. পরবর্তী Page Request-এ Browser Session ID পাঠাল।
6. Server Session ID দিয়ে তোমার Login Data খুঁজে পেল।
7. তুমি বারবার Login না করেই Dashboard ব্যবহার করতে পারলে।

## Quick Revision

| Concept           | Meaning                                    |
| ----------------- | ------------------------------------------ |
| HTTP              | Browser ও Server-এর Communication Protocol |
| Stateless         | HTTP নিজে আগের Request মনে রাখে না         |
| Request           | Client থেকে Server-এ তথ্য পাঠানো           |
| Response          | Server থেকে Client-এ উত্তর পাঠানো          |
| Cookie            | Browser-এ Data Store করে                   |
| Session           | Server-এ User Data Store করে               |
| Session ID        | User-এর Session শনাক্ত করে                 |
| `session_start()` | Session তৈরি বা Resume করে                 |
| `$_SESSION`       | Session Data Access করে                    |
| `$_COOKIE`        | Cookie Data Access করে                     |
| `setcookie()`     | Cookie তৈরি বা পরিবর্তন করে                |

**মনে রাখার মূল Concept:**

HTTP Stateless → Session User-এর Data Server-এ রাখে → Cookie Browser-এ Session ID রাখে → Server Session ID দিয়ে User-এর Data খুঁজে পায়।

## Official Documentation

- [PHP Sessions](https://www.php.net/manual/en/book.session.php)
- [PHP Cookies](https://www.php.net/manual/en/features.cookies.php)
