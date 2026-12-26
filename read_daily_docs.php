<?php
// 2026-12-26 07:36:21

/* PHP
Topic: PDO Prepared Statements  

Explanation:  
PDO (PHP Data Objects) provides a consistent interface for accessing databases in PHP.  
Prepared statements separate SQL code from data, preventing SQL injection attacks.  
They allow the database engine to compile the query once and reuse it with different parameters, improving performance.  
Placeholders (named or positional) are used in the SQL, and values are bound before execution.  
If an error occurs, PDO can throw exceptions, making debugging easier.  

Code example:  

<?php
// Create a new PDO instance for a MySQL database
$dsn = 'mysql:host=localhost;dbname=example_db;charset=utf8mb4';
$username = 'db_user';
$password = 'db_pass';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch results as associative arrays
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Handle connection errors
    die('Connection failed: ' . $e->getMessage());
}

// Prepare an INSERT statement with named placeholders
$sql = 'INSERT INTO users (username, email, created_at) VALUES (:username, :email, NOW())';
$stmt = $pdo->prepare($sql);

// Bind values to the placeholders
$stmt->bindValue(':username', 'johndoe', PDO::PARAM_STR);
$stmt->bindValue(':email', 'johndoe@example.com', PDO::PARAM_STR);

// Execute the prepared statement
if ($stmt->execute()) {
    echo 'New user inserted with ID: ' . $pdo->lastInsertId();
} else {
    echo 'Insert failed.';
}
?>
*/

/* Laravel
Topic: Service Container and Dependency Injection in Laravel

Explanation:
The Laravel service container is a powerful tool that manages class dependencies and performs automatic resolution of objects. It allows you to bind abstractions (interfaces) to concrete implementations, making it easy to swap components without changing the consuming code. When a class is resolved through the container, Laravel injects the required dependencies into its constructor. This promotes loose coupling, improves testability, and simplifies configuration of complex services. Using the container directly or via type‑hinting in controller methods leverages Laravel’s automatic injection capabilities.

Code example (binding an interface and resolving it via a controller):

<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\PaymentGateway;
use App\Services\StripeGateway;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the PaymentGateway contract to the StripeGateway implementation
        $this->app->bind(PaymentGateway::class, function ($app) {
            // You could retrieve configuration values here if needed
            $apiKey = config('services.stripe.secret');
            return new StripeGateway($apiKey);
        });
    }
}
?>

<?php
namespace App\Contracts;

interface PaymentGateway
{
    public function charge(float $amount, string $currency, array $metadata = []): bool;
}
?>

<?php
namespace App\Services;

use App\Contracts\PaymentGateway;
use Stripe\StripeClient;

class StripeGateway implements PaymentGateway
{
    protected $stripe;

    public function __construct(string $apiKey)
    {
        // Initialise the Stripe client with the provided API key
        $this->stripe = new StripeClient($apiKey);
    }

    public function charge(float $amount, string $currency, array $metadata = []): bool
    {
        // Perform a charge using Stripe's API
        $charge = $this->stripe->charges->create([
            'amount' => (int)($amount * 100), // amount in cents
            'currency' => $currency,
            'source' => $metadata['source'] ?? 'tok_visa',
            'description' => $metadata['description'] ?? 'Laravel Charge',
        ]);

        return $charge->status === 'succeeded';
    }
}
?>

<?php
namespace App\Http\Controllers;

use App\Contracts\PaymentGateway;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $gateway;

    // Laravel automatically injects the concrete implementation bound to PaymentGateway
    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function store(Request $request)
    {
        $amount = $request->input('amount');
        $currency = $request->input('currency', 'usd');

        // Use the injected gateway to process the payment
        $success = $this->gateway->charge($amount, $currency, [
            'source' => $request->input('stripe_token'),
            'description' => 'Order #' . $request->input('order_id'),
        ]);

        return $success
            ? response()->json(['message' => 'Payment successful'], 200)
            : response()->json(['message' => 'Payment failed'], 422);
    }
}
?>
*/

/* MySQL
Topic: Prepared Statements in MySQL

Explanation:
Prepared statements let you separate SQL code from data values, improving security by preventing SQL injection.  
They are parsed and compiled once by the server, then can be executed many times with different parameters, which boosts performance for repetitive queries.  
MySQL supports both server‑side prepared statements (using the PREPARE/EXECUTE syntax) and client‑side ones via APIs such as MySQLi or PDO.  
Placeholders in the statement are marked with ? (positional) or named markers, and values are bound before execution.  
Using prepared statements also helps the optimizer generate a better execution plan because the query structure remains constant.  

Code example (server‑side PREPARE/EXECUTE):
-- Define the SQL with a placeholder for the employee ID
SET @sql = 'SELECT first_name, last_name, salary FROM employees WHERE employee_id = ?';

-- Prepare the statement; MySQL creates a server‑side object named stmt1
PREPARE stmt1 FROM @sql;

-- Declare a variable to hold the employee ID you want to query
SET @emp_id = 1024;

-- Execute the prepared statement, substituting the placeholder with @emp_id
EXECUTE stmt1 USING @emp_id;

-- Deallocate the prepared statement when done to free resources
DEALLOCATE PREPARE stmt1;
*/

/* JavaScript
Topic: Asynchronous Iteration with Async Generators

Explanation:
An async generator is a function that can pause execution using the await keyword and yield multiple values over time. It combines the power of promises with the iterator protocol, allowing you to process streams of data that arrive asynchronously (e.g., reading lines from a file, fetching paginated API results). Each call to next() returns a promise that resolves to an object { value, done }. This pattern simplifies handling of asynchronous sequences without nesting callbacks or manually managing state. Async iterators can be consumed with for‑await‑of loops, making the code appear synchronous while still being non‑blocking.

Code example:
// Define an async generator that yields numbers with a delay
async function* delayedNumbers(limit, delayMs) {
    for (let i = 1; i <= limit; i++) {
        // Pause for the specified delay before producing the next value
        await new Promise(resolve => setTimeout(resolve, delayMs));
        yield i; // Emit the current number
    }
}

// Consume the async generator using a for‑await‑of loop
(async () => {
    console.log('Starting to read numbers...');
    // The loop automatically awaits each yielded promise
    for await (const num of delayedNumbers(5, 1000)) {
        console.log('Received:', num); // Logs 1, then 2, … each second
    }
    console.log('All numbers processed.');
})();
*/

/* AI
Topic: Few‑Shot Prompt Engineering with OpenAI’s ChatCompletion API  

Explanation:  
Few‑shot prompting supplies a small number of example input‑output pairs within the same request, guiding the model toward the desired behavior without fine‑tuning.  
By structuring the conversation as a list of messages, you can embed demonstrations that illustrate the pattern you expect.  
The model treats the examples as context, enabling it to generalize to new inputs that follow the same format.  
This technique works well for classification, data extraction, or transformation tasks where labeled data is scarce.  
Adjust the temperature and max_tokens to control creativity and output length, respectively.  

Code example (Python, using the OpenAI API):  
import os  
import openai  

# Set your OpenAI API key (ensure it is stored securely)  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Define a few‑shot prompt as a sequence of messages  
messages = [  
    {"role": "system", "content": "You are a helpful assistant that extracts the city name from a given address."},  
    # Example 1  
    {"role": "user", "content": "123 Main St, Springfield, IL 62704"},  
    {"role": "assistant", "content": "Springfield"},  
    # Example 2  
    {"role": "user", "content": "456 Oak Avenue, Portland, OR 97201"},  
    {"role": "assistant", "content": "Portland"},  
    # New query we want the model to answer  
    {"role": "user", "content": "789 Pine Road, Austin, TX 78701"}  
]  

response = openai.ChatCompletion.create(  
    model="gpt-4o-mini",        # Choose a model that supports chat completions  
    messages=messages,          # Pass the few‑shot prompt  
    temperature=0.0,            # Low temperature for deterministic extraction  
    max_tokens=10               # Small token limit since we expect a short answer  
)  

# Print the extracted city name  
city = response.choices[0].message.content.strip()  
print(f"Extracted city: {city}")  
*/

