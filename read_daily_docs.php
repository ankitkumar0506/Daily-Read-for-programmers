<?php
// 2026-12-19 06:42:47

/* PHP
Topic: PHP Data Objects (PDO) for Secure Database Interaction  

Explanation:  
PDO (PHP Data Objects) provides a consistent interface for accessing different databases using the same functions and methods. It supports prepared statements, which help protect against SQL injection by separating query structure from data. PDO also offers error handling modes, transaction support, and the ability to fetch results in various formats. By using PDO you can switch the underlying database (e.g., MySQL, PostgreSQL, SQLite) with minimal code changes. It is the recommended way to work with databases in modern PHP applications.  

Code example:  
<?php
// Database connection parameters
$host = 'localhost';
$db   = 'sample_db';
$user = 'db_user';
$pass = 'secure_password';
$charset = 'utf8mb4';

// Data Source Name (DSN) string
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// PDO options for error handling and fetch mode
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch rows as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use native prepared statements
];

try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Handle connection errors gracefully
    die('Connection failed: ' . $e->getMessage());
}

// Example: Insert a new user using a prepared statement
$sql = "INSERT INTO users (username, email, created_at) VALUES (:username, :email, NOW())";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':username' => 'johndoe',
    ':email'    => 'john@example.com',
]);

// Example: Retrieve all users
$stmt = $pdo->query("SELECT id, username, email FROM users ORDER BY created_at DESC");
while ($row = $stmt->fetch()) {
    echo "ID: {$row['id']} - Username: {$row['username']} - Email: {$row['email']}\n";
}
?>
*/

/* Laravel
Laravel Topic: Service Container & Automatic Dependency Injection  

Explanation:  
The Laravel service container is a powerful tool that manages class dependencies and performs dependency injection automatically. When a class type‑hint is declared in a controller or any other class constructor, the container resolves and injects the required instance. This eliminates manual instantiation and keeps your code loosely coupled and testable. You can bind interfaces to concrete classes in a service provider to control which implementation is injected. The container also supports contextual binding, allowing different implementations based on the consuming class.

Code Example (with inline comments):

// app/Services/PaymentGateway.php
namespace App\Services;

class PaymentGateway
{
    public function charge($amount)
    {
        // Simulated charge logic
        return "Charged \$$amount successfully.";
    }
}

// app/Providers/AppServiceProvider.php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\PaymentGateway;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the PaymentGateway class into the container
        $this->app->singleton(PaymentGateway::class, function ($app) {
            return new PaymentGateway(); // you could pass config values here
        });
    }
}

// app/Http/Controllers/OrderController.php
namespace App\Http\Controllers;

use App\Services\PaymentGateway;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $paymentGateway;

    // Laravel automatically injects the bound PaymentGateway instance
    public function __construct(PaymentGateway $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function store(Request $request)
    {
        $amount = $request->input('total');

        // Use the injected service to process payment
        $result = $this->paymentGateway->charge($amount);

        return response()->json(['message' => $result]);
    }
}

// routes/web.php
use App\Http\Controllers\OrderController;

Route::post('/order', [OrderController::class, 'store']);   // When this route is hit, Laravel resolves OrderController, injects PaymentGateway, and executes store()  
*/

/* MySQL
Topic: MySQL Indexes – Improving Query Performance

Explanation:  
Indexes are special lookup tables that MySQL creates to speed up data retrieval.  
When a column is indexed, MySQL can locate rows faster without scanning the entire table.  
There are several index types: PRIMARY KEY (unique, clustered), UNIQUE (enforces uniqueness), and regular (non‑unique) indexes.  
Choosing the right columns to index—typically those used in WHERE clauses, JOIN conditions, and ORDER BY clauses—can dramatically reduce query execution time.  
However, indexes also consume storage space and slow down INSERT, UPDATE, and DELETE operations because the index structures must be maintained.

Code example (creating and using an index):

/* Create a sample table */
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL
);

/* Add a non‑unique index on customer_id to speed up lookups by customer */
CREATE INDEX idx_customer_id ON orders (customer_id);

/* Add a composite index on order_date and total_amount for queries that filter by date range and sort by amount */
CREATE INDEX idx_date_amount ON orders (order_date, total_amount);

/* Example query that benefits from the indexes */
SELECT order_id, order_date, total_amount
FROM orders
WHERE customer_id = 42
  AND order_date BETWEEN '2024-01-01' AND '2024-01-31'
ORDER BY total_amount DESC;

/* Explain the query plan to verify index usage */
EXPLAIN SELECT order_id, order_date, total_amount
FROM orders
WHERE customer_id = 42
  AND order_date BETWEEN '2024-01-01' AND '2024-01-31'
ORDER BY total_amount DESC;
*/

/* JavaScript
Topic: JavaScript Closures

Explanation:
A closure is a function that retains access to the lexical scope in which it was created, even after that outer function has finished executing. This means the inner function can reference variables declared in its outer function’s scope. Closures are useful for data privacy, creating function factories, and maintaining state across multiple calls without using global variables. Because the inner function holds a reference to the outer variables, those variables are not garbage‑collected as long as the closure exists. Understanding closures is essential for mastering asynchronous patterns, callbacks, and module design in JavaScript.

Code example (with comments):

function makeCounter() {                     // outer function creates a private variable
    let count = 0;                          // this variable is scoped to makeCounter
    return function() {                     // return an inner function (the closure)
        count += 1;                         // inner function accesses and updates count
        console.log('Current count:', count);
    };
}

const counterA = makeCounter();               // each call gets its own independent closure
const counterB = makeCounter();

counterA(); // Current count: 1
counterA(); // Current count: 2
counterB(); // Current count: 1   (separate closure, its own count)
*/

/* AI
Topic: Prompt Engineering for Few‑Shot Learning with Large Language Models

Explanation:
Few‑shot prompting supplies a language model with a small number of example input‑output pairs within the same request, enabling it to infer the desired pattern without fine‑tuning. The prompt must clearly separate examples, use consistent formatting, and include a clear instruction before the target query. By varying the number and quality of examples, you can trade off between response accuracy and token cost. This technique works well for tasks like classification, transformation, or data extraction where a full training dataset is unavailable. Careful design of delimiters and placeholder tokens helps the model recognize the structure and produce reliable outputs.

Code example (Python with OpenAI API, comments inline):
import os
import openai

# Load your OpenAI API key from an environment variable
openai.api_key = os.getenv("OPENAI_API_KEY")

def classify_sentiment(text):
    # Define a few‑shot prompt with two labeled examples and a new query
    prompt = (
        "Classify the sentiment of the following sentences as Positive, Negative, or Neutral.\n"
        "\n"
        "Sentence: I love the new features of this app!\n"
        "Sentiment: Positive\n"
        "\n"
        "Sentence: The update broke all the shortcuts I use.\n"
        "Sentiment: Negative\n"
        "\n"
        f"Sentence: {text}\n"
        "Sentiment:"
    )

    # Call the ChatCompletion endpoint using the prompt as a system message
    response = openai.ChatCompletion.create(
        model="gpt-4o-mini",
        messages=[{"role": "user", "content": prompt}],
        temperature=0.0,           # deterministic output for classification
        max_tokens=10
    )
    # Extract the model's answer and strip whitespace
    sentiment = response.choices[0].message.content.strip()
    return sentiment

# Example usage
if __name__ == "__main__":
    test_sentence = "The battery life could be better, but the display is stunning."
    print("Input:", test_sentence)
    print("Predicted sentiment:", classify_sentiment(test_sentence))
*/

