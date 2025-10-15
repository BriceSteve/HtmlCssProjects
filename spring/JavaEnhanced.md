Voici les principales nouveautés syntaxiques introduites dans les versions récentes de Java :

## Java 10+ - **`var` pour l'inférence de type local**
```java
// Avant
List<String> list = new ArrayList<>();

// Maintenant
var list = new ArrayList<String>();
var name = "Java"; // String
var count = 10;    // int
```

## Java 14 - **Text Blocks**
```java
// Avant
String json = "{\n" +
              "  \"name\": \"Java\",\n" +
              "  \"version\": 17\n" +
              "}";

// Maintenant
String json = """
    {
      "name": "Java",
      "version": 17
    }
    """;
```

## Java 14 - **`switch` expressions**
```java
// Retourne une valeur
String dayType = switch (day) {
    case "MON", "TUE", "WED", "THU", "FRI" -> "Weekday";
    case "SAT", "SUN" -> "Weekend";
    default -> throw new IllegalArgumentException();
};

// Avec yield pour les blocs
int days = switch (month) {
    case "JAN", "MAR", "MAY" -> 31;
    case "APR" -> {
        System.out.println("Avril");
        yield 30;
    }
    default -> 0;
};
```

## Java 16 - **Pattern Matching pour `instanceof`**
```java
// Avant
if (obj instanceof String) {
    String s = (String) obj;
    System.out.println(s.length());
}

// Maintenant
if (obj instanceof String s) {
    System.out.println(s.length()); // s est directement utilisable
}
```

## Java 17 - **Sealed Classes**
```java
public sealed class Shape 
    permits Circle, Rectangle, Triangle {
    
    // Seules ces classes peuvent hériter de Shape
}

public final class Circle extends Shape {
    private double radius;
}

public non-sealed class Rectangle extends Shape {
    // Peut être étendue
}
```

## Java 21 - **Pattern Matching pour `switch`**
```java
// Pattern matching avancé
String format(Object obj) {
    return switch (obj) {
        case Integer i -> String.format("int %d", i);
        case String s -> String.format("string %s", s);
        case null -> "null";
        default -> obj.toString();
    };
}

// Patterns avec guards
static void test(Object obj) {
    switch (obj) {
        case String s when s.length() > 5 -> 
            System.out.println("Long string: " + s);
        case String s -> 
            System.out.println("Short string: " + s);
        default -> System.out.println("Other");
    }
}
```

## Java 21 - **Record Patterns**
```java
record Point(int x, int y) {}

// Déstructuration des records
void printSum(Object obj) {
    if (obj instanceof Point(int x, int y)) {
        System.out.println(x + y);
    }
}

// Dans les switch
void process(Point p) {
    switch (p) {
        case Point(int x, int y) when x == y -> 
            System.out.println("Sur la diagonale");
        case Point(int x, int y) -> 
            System.out.println("Point: " + x + ", " + y);
    }
}
```

## Java 15+ - **Hidden Classes**
```java
// Pour les frameworks et librairies
Lookup lookup = MethodHandles.lookup();
Class<?> hiddenClass = lookup.defineHiddenClass(
    classBytes, 
    true, 
    ClassOption.NESTMATE
).lookupClass();
```

## Java 11 - **`HttpClient` moderne**
```java
HttpClient client = HttpClient.newHttpClient();
HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://api.example.com"))
    .build();

HttpResponse<String> response = 
    client.send(request, HttpResponse.BodyHandlers.ofString());
```

Ces nouvelles fonctionnalités rendent le code Java plus concis, plus lisible et moins verbeux, tout en maintenant la sécurité et la performance du langage.