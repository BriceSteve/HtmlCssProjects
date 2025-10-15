Voici les principaux sucres syntaxiques introduits dans les versions modernes de PHP :

## PHP 5.4+ - **Short Array Syntax**
```php
// Avant
$array = array(1, 2, 3);
$assoc = array('key' => 'value');

// Maintenant
$array = [1, 2, 3];
$assoc = ['key' => 'value'];
```

## PHP 5.4 - **Function Array Dereferencing**
```php
function getArray() {
    return [1, 2, 3];
}

// Accès direct au retour
echo getArray()[0]; // 1
```

## PHP 5.5 - **`yield` pour les générateurs**
```php
function numberGenerator($max) {
    for ($i = 0; $i < $max; $i++) {
        yield $i * 2;
    }
}

foreach (numberGenerator(5) as $number) {
    echo $number; // 0, 2, 4, 6, 8
}
```

## PHP 5.6 - **Spread Operator (`...`)**
```php
// Argument unpacking
function add($a, $b, $c) {
    return $a + $b + $c;
}

$numbers = [1, 2, 3];
echo add(...$numbers); // 6

// Array merging
$array1 = [1, 2];
$array2 = [3, 4];
$merged = [...$array1, ...$array2]; // [1, 2, 3, 4]
```

## PHP 7.0 - **Spaceship Operator (`<=>`)**
```php
// Retourne -1, 0 ou 1
echo 1 <=> 2; // -1
echo 2 <=> 2; // 0
echo 3 <=> 2; // 1

// Utile pour le tri
usort($array, function($a, $b) {
    return $a['price'] <=> $b['price'];
});
```

## PHP 7.0 - **Null Coalescing Operator (`??`)**
```php
// Avant
$value = isset($_GET['value']) ? $_GET['value'] : 'default';

// Maintenant
$value = $_GET['value'] ?? 'default';

// Chaînage
$value = $_GET['value'] ?? $_POST['value'] ?? 'default';
```

## PHP 7.0 - **Constant Arrays avec `define()`**
```php
// Définition de tableaux constants
define('ANIMALS', ['dog', 'cat', 'bird']);
echo ANIMALS[1]; // cat
```

## PHP 7.1 - **Nullable Types**
```php
function getName(): ?string {
    return $this->name; // peut retourner string ou null
}

function setName(?string $name): void {
    $this->name = $name;
}
```

## PHP 7.1 - **Void Return Type**
```php
function logMessage(string $message): void {
    echo $message;
    // pas de return nécessaire
}
```

## PHP 7.1 - **Symmetrical Array Destructuring**
```php
$data = ['John', 'Doe', 30];

// Avant
list($firstName, $lastName, $age) = $data;

// Maintenant
[$firstName, $lastName, $age] = $data;

// Avec clés associatives
$user = ['name' => 'John', 'age' => 30];
['name' => $name, 'age' => $age] = $user;
```

## PHP 7.3 - **Trailing Commas**
```php
// Dans les appels de fonction
myFunction(
    $param1,
    $param2,
    $param3, // virgule finale autorisée
);

// Dans les tableaux
$array = [
    'foo',
    'bar',
    'baz', // virgule finale autorisée
];
```

## PHP 7.4 - **Arrow Functions**
```php
// Avant
$numbers = array_map(function($n) {
    return $n * 2;
}, [1, 2, 3]);

// Maintenant
$numbers = array_map(fn($n) => $n * 2, [1, 2, 3]);

// Avec variables externes (capture automatique)
$factor = 10;
$numbers = array_map(fn($n) => $n * $factor, [1, 2, 3]);
```

## PHP 7.4 - **Typed Properties**
```php
class User {
    public int $id;
    public string $name;
    public ?string $email; // nullable
    private DateTime $createdAt;
    
    public function __construct(int $id, string $name) {
        $this->id = $id;
        $this->name = $name;
        $this->createdAt = new DateTime();
    }
}
```

## PHP 8.0 - **Named Arguments**
```php
function createUser($name, $age = 0, $email = null) {
    // ...
}

// Appel avec noms de paramètres
createUser(
    name: 'John',
    email: 'john@example.com',
    age: 25
);

// Mélange ordonnée et nommée
createUser('John', email: 'john@example.com');
```

## PHP 8.0 - **Attributes (Annotations)**
```php
#[Attribute]
class Route {
    public function __construct(public string $path) {}
}

#[Route('/api/users')]
class UserController {
    #[Route('/api/users/{id}', methods: ['GET'])]
    public function getUser(int $id) {
        // ...
    }
}
```

## PHP 8.0 - **Constructor Property Promotion**
```php
// Avant
class User {
    private string $name;
    private int $age;
    
    public function __construct(string $name, int $age) {
        $this->name = $name;
        $this->age = $age;
    }
}

// Maintenant
class User {
    public function __construct(
        private string $name,
        private int $age
    ) {}
}
```

## PHP 8.0 - **Match Expression**
```php
// Plus puissant que switch
$statusCode = 404;

$message = match ($statusCode) {
    200, 201 => 'Success',
    404 => 'Not Found',
    500 => 'Server Error',
    default => 'Unknown status',
};

// Avec conditions
$result = match (true) {
    $age < 18 => 'Minor',
    $age >= 18 && $age < 65 => 'Adult',
    $age >= 65 => 'Senior',
};
```

## PHP 8.0 - **Nullsafe Operator (`?->`)**
```php
// Avant
$country = null;
if ($user !== null) {
    if ($user->getAddress() !== null) {
        $country = $user->getAddress()->getCountry();
    }
}

// Maintenant
$country = $user?->getAddress()?->getCountry();

// Avec méthodes
$user?->updateLastLogin();
```

## PHP 8.1 - **Enums**
```php
enum Status: string {
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
}

function setStatus(Status $status): void {
    // ...
}

setStatus(Status::APPROVED);
echo Status::APPROVED->value; // 'approved'
```

## PHP 8.1 - **Readonly Properties**
```php
class BlogPost {
    public function __construct(
        public readonly string $title,
        public readonly DateTime $createdAt
    ) {}
}

$post = new BlogPost('Hello World', new DateTime());
// $post->title = 'New Title'; // Error!
```

## PHP 8.2 - **Standalone Types (`null`, `true`, `false`)**
```php
class ApiResponse {
    public function __construct(
        public readonly array $data,
        public readonly null|false $error = null
    ) {}
}

function alwaysReturnsTrue(): true {
    return true;
}
```

## PHP 8.3 - **Typed Class Constants**
```php
class Configuration {
    public const string VERSION = '1.0.0';
    public const array ALLOWED_STATUSES = ['active', 'inactive'];
}
```

Ces fonctionnalités rendent le code PHP plus expressif, plus sûr typiquement, et beaucoup plus concis tout en améliorant la maintenabilité.