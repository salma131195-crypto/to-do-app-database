# مشروع To-Do List: شرح قاعدة البيانات بالتفصيل

الملف ده بيشرح كل حاجة: إزاي تشغّلوا الداتا بيز على جهازكم من الصفر، وإيه اللي جواها، وإزاي تستخدموها في كودكم.

## محتويات الفولدر

| الملف | ده إيه؟ |
|---|---|
| `database.sql` | كود إنشاء الداتا بيز والجداول (فاضية) |
| `db.php` | ملف الاتصال بالداتا بيز (كل صفحة PHP بتحتاجه) |
| `ERD.png` | رسمة بتوضح الجداول والعلاقات |
| `README.md` | الملف ده |

---

# الجزء الأول: التشغيل على جهازك (من الصفر)

## الخطوة 1: تثبيت XAMPP

XAMPP برنامج مجاني بيشغّل على جهازك: **MySQL** (بيخزن البيانات) و**Apache** (بيشغّل صفحات PHP) و**phpMyAdmin** (واجهة بتتحكموا منها في الداتا بيز).

1. نزّلوا XAMPP من الموقع الرسمي: **apachefriends.org**
2. شغّلوا ملف التثبيت.
3. لو ظهر تحذير UAC عن Program Files اضغطوا **OK** وكملوا. ده تحذير عادي.
4. في شاشة **Installation folder** خلّوا المسار **`C:\xampp`** (متثبتوش في `C:\Program Files`).
5. كملوا **Next** واستنوا لحد ما يخلص تماماً، وبعدين **Finish**.

لو ظهرت شاشة "Windows protected your PC" اضغطوا **More info** ثم **Run anyway** (بشرط إنكم نزّلتوه من الموقع الرسمي).

## الخطوة 2: تشغيل Apache وMySQL

1. افتحوا **XAMPP Control Panel** (دوروا عليه في قايمة Start).
2. اضغطوا **Start** جنب **Apache**.
3. اضغطوا **Start** جنب **MySQL**.
4. لازم الاتنين يتلونوا **بالأخضر**.

> **كل مرة** هتفتحوا فيها جهازكم وتشتغلوا على المشروع لازم تعملوا Start للاتنين. لو قفلتوا الـ Control Panel أو الجهاز، الداتا بيز بتقف.

## الخطوة 3: فتح phpMyAdmin

افتحوا المتصفح واكتبوا في شريط العنوان بالظبط (من غير نقطة أو مسافات):

```
localhost/phpmyadmin
```

هتظهر صفحة فيها قايمة على الشمال.

## الخطوة 4: استيراد الداتا بيز (Import)

1. في phpMyAdmin اضغطوا تبويب **Import** (من القايمة فوق).
2. اضغطوا **Choose File** واختاروا ملف `database.sql`.
3. انزلوا لآخر الصفحة واضغطوا **Import** (أو **Go**).

**المفروض يظهر:** رسالة خضرا فيها "Import has been successfully finished"، وعلى الشمال تظهر داتا بيز اسمها **todo_app** وتحتها 4 جداول: `users` و`categories` و`tasks` و`comments`.

> الاستيراد بيمسح الداتا بيز القديمة (لو موجودة) ويعملها من جديد **فاضية**. يعني لو بوّظتوا البيانات وانتم بتجرّبوا، اعملوا Import تاني.

## الخطوة 5: وضع ملف الاتصال في المشروع

صفحات PHP لازم تكون جوه فولدر **htdocs** عشان Apache يشغّلها:

1. افتحوا `C:\xampp\htdocs`.
2. اعملوا فولدر جديد باسم المشروع، مثلاً `todo`.
3. حطوا جواه ملف `db.php`، وكل صفحات المشروع الباقية.
4. صفحات المشروع بتتفتح من المتصفح بالشكل ده: `localhost/todo/اسم_الصفحة.php`

---

# الجزء التاني: شرح الداتا بيز

## الفكرة العامة

الداتا بيز زي **4 شيتات إكسيل**، كل شيت فيه نوع واحد من المعلومات، وبيتربطوا ببعض بأرقام. الصف في أي جدول اسمه **record** والعمود اسمه **field**.

- **Primary Key (PK):** عمود `id` في كل جدول. رقم مميز لكل صف، بيتولّد لوحده (1، 2، 3...) ومبيتكررش.
- **Foreign Key (FK):** عمود بيشاور على `id` في جدول تاني، وده اللي بيعمل **العلاقة**. مثلاً `tasks.user_id = 1` معناها "المهمة دي بتاعة المستخدم رقم 1".

## الجداول بالتفصيل

### 1) جدول `users` (المستخدمين)

| العمود | النوع | الشرح |
|---|---|---|
| id | رقم | مفتاح أساسي، بيتولّد تلقائي |
| name | نص (100) | اسم المستخدم |
| email | نص (150) | الإيميل، **فريد (UNIQUE)** يعني مينفعش اتنين بنفس الإيميل |
| password | نص (255) | الباسورد **مشفّر** (مش مكتوب زي ما هو). طوله 255 عشان الهاش طويل |
| created_at | تاريخ ووقت | وقت التسجيل، بيتملى لوحده |

### 2) جدول `categories` (التصنيفات: دراسة، شغل، شخصي)

| العمود | الشرح |
|---|---|
| id | مفتاح أساسي |
| name | اسم التصنيف |
| user_id | **FK** لـ `users.id`: صاحب التصنيف |

كل مستخدم له تصنيفاته الخاصة بيه.

### 3) جدول `tasks` (المهام)

| العمود | النوع | الشرح |
|---|---|---|
| id | رقم | مفتاح أساسي |
| title | نص (200) | عنوان المهمة (مطلوب) |
| description | نص طويل | الوصف (اختياري، ممكن NULL) |
| status | اختيار | `pending` (لسه) أو `done` (خلصت). الافتراضي `pending` |
| priority | اختيار | `low` أو `medium` أو `high`. الافتراضي `medium` |
| due_date | تاريخ | تاريخ التسليم (اختياري) |
| user_id | **FK** | صاحب المهمة |
| category_id | **FK** | تصنيف المهمة. **ممكن يبقى NULL** (مهمة من غير تصنيف) |
| created_at | تاريخ ووقت | وقت الإنشاء، تلقائي |

### 4) جدول `comments` (التعليقات على المهام)

| العمود | الشرح |
|---|---|
| id | مفتاح أساسي |
| content | نص التعليق |
| created_at | وقت التعليق، تلقائي |
| task_id | **FK** لـ `tasks.id`: التعليق ده على أنهي مهمة |
| user_id | **FK** لـ `users.id`: مين كتب التعليق |

## العلاقات (شوفوا `ERD.png`)

كلها علاقة **One-to-Many** (واحد لكتير):

| العلاقة | المعنى |
|---|---|
| users ← categories | مستخدم واحد عنده تصنيفات كتير |
| users ← tasks | مستخدم واحد عنده مهام كتير |
| categories ← tasks | تصنيف واحد فيه مهام كتير |
| tasks ← comments | مهمة واحدة عليها تعليقات كتير |
| users ← comments | مستخدم واحد كتب تعليقات كتير |

## قواعد الحذف (ON DELETE)

دي بتحدد إيه اللي يحصل في الجداول المرتبطة لما حاجة تتحذف:

| لو اتحذف | اللي بيحصل | النوع |
|---|---|---|
| **مستخدم** | تتحذف كل تصنيفاته ومهامه وتعليقاته | CASCADE |
| **مهمة** | تتحذف كل تعليقاتها | CASCADE |
| **تصنيف** | المهام **بتفضل** والـ `category_id` بتاعها بيبقى `NULL` | SET NULL |

**نتيجة عملية:** لما تحذفوا تصنيف، المهام بتاعته تبقى "بدون تصنيف"، فلازم الصفحة تعرض المهام اللي `category_id` بتاعها NULL على إنها "بدون تصنيف".

## ليه الجداول متقسمة كده؟ (Normalization)

كل معلومة بتتخزن **في مكان واحد بس**. مثلاً مش بنكتب اسم المستخدم وإيميله جوه كل مهمة، بنكتب بس `user_id`. الفايدة:
- لو المستخدم غيّر اسمه، بنعدله في مكان واحد.
- مفيش تكرار ومفيش تضارب.
- كل جدول بيتكلم عن حاجة واحدة بس (مستخدم، تصنيف، مهمة، تعليق).
- الـ Foreign Keys بتمنع بيانات غلط، يعني مينفعش تعملوا مهمة لمستخدم مش موجود.

---

# الجزء التالت: إزاي تستخدموا الداتا بيز في الكود

## الاتصال

في أول أي ملف PHP محتاج الداتا بيز:

```php
<?php
require_once 'db.php';   // بيجهّز متغير اسمه $pdo
```

بعدها استخدموا `$pdo` في كل الاستعلامات.

## قاعدة ذهبية: استخدموا `?` دايماً

**صح** (آمن):
```php
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ?");
$stmt->execute([$userId]);
```

**غلط** (خطر، بيسمح بـ SQL Injection):
```php
$pdo->query("SELECT * FROM tasks WHERE user_id = $userId");
```

## أمثلة جاهزة لكل شخص

### الشخص 2: التسجيل والدخول

**تسجيل مستخدم جديد:**
```php
$hash = password_hash($password, PASSWORD_DEFAULT);   // تشفير الباسورد
try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hash]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "الإيميل مستخدم قبل كده";    // الإيميل UNIQUE
    }
}
```

**تسجيل الدخول:**
```php
session_start();
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];      // بنخزن رقم المستخدم في الـ session
    header("Location: index.php");
} else {
    echo "الإيميل أو الباسورد غلط";
}
```

**حذف الحساب** (بيمسح كل بياناته تلقائياً):
```php
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
```

### الشخص 3: المهام

**إضافة مهمة** (للمستخدم الحالي):
```php
$stmt = $pdo->prepare(
  "INSERT INTO tasks (title, description, priority, due_date, user_id, category_id)
   VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$title, $desc, $priority, $dueDate, $_SESSION['user_id'], $categoryId]);
```
لو مفيش تصنيف مختار ابعتوا `null` في `$categoryId`، ولو مفيش تاريخ ابعتوا `null` في `$dueDate`.

**عرض مهام المستخدم الحالي بس** (مع اسم التصنيف):
```php
$stmt = $pdo->prepare(
  "SELECT t.*, c.name AS category_name
   FROM tasks t
   LEFT JOIN categories c ON t.category_id = c.id
   WHERE t.user_id = ?
   ORDER BY t.due_date");
$stmt->execute([$_SESSION['user_id']]);
$tasks = $stmt->fetchAll();
```
(استخدمنا `LEFT JOIN` عشان المهام اللي من غير تصنيف تظهر برضه.)

**تعديل مهمة** (مع التأكد إنها بتاعته):
```php
$stmt = $pdo->prepare(
  "UPDATE tasks SET title = ?, description = ?, priority = ?, due_date = ?, category_id = ?
   WHERE id = ? AND user_id = ?");
$stmt->execute([$title, $desc, $priority, $dueDate, $categoryId, $taskId, $_SESSION['user_id']]);
```

**حذف مهمة:**
```php
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$taskId, $_SESSION['user_id']]);
```

**تغيير الحالة (pending ↔ done):**
```php
$stmt = $pdo->prepare(
  "UPDATE tasks SET status = IF(status = 'pending', 'done', 'pending')
   WHERE id = ? AND user_id = ?");
$stmt->execute([$taskId, $_SESSION['user_id']]);
```

**بحث وفلترة** (حسب الحالة والعنوان):
```php
$stmt = $pdo->prepare(
  "SELECT * FROM tasks
   WHERE user_id = ? AND status = ? AND title LIKE ?");
$stmt->execute([$_SESSION['user_id'], 'pending', '%' . $search . '%']);
```

### الشخص 4: التصنيفات والتعليقات

**عرض تصنيفات المستخدم:**
```php
$stmt = $pdo->prepare("SELECT * FROM categories WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
```

**إضافة تعليق:**
```php
$stmt = $pdo->prepare("INSERT INTO comments (content, task_id, user_id) VALUES (?, ?, ?)");
$stmt->execute([$content, $taskId, $_SESSION['user_id']]);
```

**عرض تعليقات مهمة (مع اسم اللي كتبها):**
```php
$stmt = $pdo->prepare(
  "SELECT c.*, u.name AS author
   FROM comments c JOIN users u ON c.user_id = u.id
   WHERE c.task_id = ? ORDER BY c.created_at");
$stmt->execute([$taskId]);
```

**حذف تعليق (بتاعه هو بس):**
```php
$stmt = $pdo->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
$stmt->execute([$commentId, $_SESSION['user_id']]);
```

## ملاحظات مهمة للكل

- `created_at` بيتملى **لوحده**، متبعتوهوش في الـ INSERT.
- قيم `status` بس: `pending` أو `done`. وقيم `priority` بس: `low` أو `medium` أو `high`. أي قيمة تانية هتدّي error.
- كل صفحة داخلية لازم تبدأ بـ `session_start();` وتتأكد إن `$_SESSION['user_id']` موجود.
- لو عدّلتوا أي حاجة في الداتا بيز نفسها، قولوا للشخص 1 عشان الكل يبقى على نفس النسخة.

---

# الجزء الرابع: حل المشاكل الشائعة

| المشكلة | الحل |
|---|---|
| Apache أو MySQL مش بيشتغل ولونه أحمر | غالباً برنامج تاني واخد نفس البورت. اضغطوا **Logs** جنبه واقروا آخر سطر، أو قفلوا Skype أو أي برنامج بيستخدم بورت 80 أو 3306 |
| phpMyAdmin مش بيفتح | اتأكدوا إن Apache و MySQL الاتنين **أخضر**، وإن الرابط `localhost/phpmyadmin` من غير نقطة في الآخر |
| `The mysqli extension is missing` في phpMyAdmin | افتحوا `C:\xampp\php\php.ini` وتأكدوا إن سطر `extension=mysqli` من غير `;` في أوله، ثم اعملوا Stop و Start لـ Apache. لو فضلت المشكلة، اتأكدوا إن XAMPP متثبت في `C:\xampp` مش جوه `Program Files` |
| `Cannot create file xampp-control.ini. Access is denied` | شغّلوا `xampp-control.exe` بـ **Run as administrator**، وتأكدوا إن XAMPP في `C:\xampp` |
| `Database connection failed` | اتأكدوا إن MySQL **أخضر** وإنكم عملتوا Import للـ `database.sql` وإن الداتا بيز اسمها `todo_app` |
| `Access denied for user 'root'` | الباسورد في `db.php` (السطر `$pass`) مش مطابق لباسورد MySQL عندكم. في XAMPP الافتراضي بيكون فاضي |
| `Unknown database 'todo_app'` | لسه معملتوش Import لملف `database.sql` (خطوة 4) |
| الحروف العربي بتظهر ؟؟؟ | اتأكدوا إن الصفحة فيها `<meta charset="UTF-8">` وإن الملف محفوظ بترميز UTF-8 |
| `Duplicate entry ... for key 'email'` | الإيميل ده مسجّل قبل كده (ده شغل الـ UNIQUE، الكود لازم يمسك الخطأ ده ويعرض رسالة) |
| الصفحة بتفتح كنص PHP بدل ما تتنفّذ | الملف لازم يتفتح من `localhost/...` مش بدابل كليك عليه، ولازم يكون جوه `C:\xampp\htdocs` |
