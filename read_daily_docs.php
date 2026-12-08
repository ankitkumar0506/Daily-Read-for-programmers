<?php
// 2026-12-08 12:06:08

/* PHP
Topic: Using PHP PDO with Prepared Statements for Secure Database Access

Explanation:  
PHP Data Objects (PDO) provides a uniform interface for accessing many different databases. By using prepared statements, you separate SQL code from user‑supplied data, which prevents SQL injection attacks. PDO also supports named and positional placeholders, making queries easier to read and maintain. Errors can be handled with exceptions, giving you detailed debugging information. Additionally, PDO allows you to fetch results as associative arrays, objects, or even into custom classes.

Code Example (MySQL connection, INSERT, and SELECT using prepared statements):
<?php
// Enable PDO exceptions for error handling
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Create a new PDO instance (replace credentials as needed)
$dsn = 'mysql:host=localhost;dbname=testdb;charset=utf8mb4';
$username = 'dbuser';
$password = 'dbpass';
$pdo = new PDO($dsn, $username, $password, $options);

// ---------- INSERT USING A PREPARED STATEMENT ----------
$sqlInsert = 'INSERT INTO users (username, email) VALUES (:username, :email)';
$stmtInsert = $pdo->prepare($sqlInsert);

// Bind values to named placeholders and execute
$stmtInsert->execute([
    ':username' => 'alice',
    ':email'    => 'alice@example.com'
]);

echo "Inserted user ID: " . $pdo->lastInsertId() . PHP_EOL;

// ---------- SELECT USING A PREPARED STATEMENT ----------
$sqlSelect = 'SELECT id, username, email FROM users WHERE email = ?';
$stmtSelect = $pdo->prepare($sqlSelect);

// Execute with positional placeholder (array index 0)
$stmtSelect->execute(['alice@example.com']);

// Fetch all matching rows
$users = $stmtSelect->fetchAll();

foreach ($users as $user) {
    echo "ID: {$user['id']}, Username: {$user['username']}, Email: {$user['email']}" . PHP_EOL;
}
?>
*/

/* Laravel
Topic: Laravel Service Container and Dependency Injection  

Explanation:  
The Laravel service container is a powerful tool that manages class dependencies and performs automatic resolution. It allows you to bind abstractions to concrete implementations, making your code more modular and testable. By type‑hinting dependencies in a class constructor, Laravel will automatically inject the appropriate instances when the class is resolved. This mechanism enables clean separation of concerns and facilitates swapping implementations without changing consumer code. Understanding the container is essential for building scalable Laravel applications.

Code example (app/Providers/AppServiceProvider.php)  

<?php  
namespace App\Providers;  

use Illuminate\Support\ServiceProvider;  
use App\Contracts\PaymentGateway;  
use App\Services\StripePaymentGateway;  

class AppServiceProvider extends ServiceProvider  
{  
    /**  
     * Register any application services.  
     */  
    public function register()  
    {  
        // Bind the PaymentGateway interface to the Stripe implementation  
        $this->app->bind(PaymentGateway::class, function ($app) {  
            // You could retrieve configuration values here if needed  
            return new StripePaymentGateway(config('services.stripe.secret'));  
        });  
    }  

    /**  
     * Bootstrap any application services.  
     */  
    public function boot()  
    {  
        // No boot logic needed for this example  
    }  
}  

// Consumer class that receives the dependency via constructor injection  
namespace App\Http\Controllers;  

use App\Contracts\PaymentGateway;  
use Illuminate\Http\Request;  

class CheckoutController extends Controller  
{  
    protected $gateway;  

    // Laravel will automatically resolve the concrete class bound to PaymentGateway  
    public function __construct(PaymentGateway $gateway)  
    {  
        $this->gateway = $gateway; // assigned for use in controller methods  
    }  

    public function process(Request $request)  
    {  
        $amount = $request->input('amount');  
        // Use the injected payment gateway to charge the customer  
        $this->gateway->charge($amount, $request->user());  

        return response()->json(['status' => 'success']);  
    }  
}  

// Interface definition (app/Contracts/PaymentGateway.php)  

<?php  
namespace App\Contracts;  

interface PaymentGateway  
{  
    public function charge(float $amount, $user); // method contract for charging a user  
}  

// Concrete implementation (app/Services/StripePaymentGateway.php)  

<?php  
namespace App\Services;  

use App\Contracts\PaymentGateway;  

class StripePaymentGateway implements PaymentGateway  
{  
    protected $secretKey;  

    public function __construct(string $secretKey)  
    {  
        $this->secretKey = $secretKey; // store API secret for Stripe calls  
    }  

    public function charge(float $amount, $user)  
    {  
        // Here you would integrate with Stripe's SDK to create a charge  
        // For demonstration, we'll just log the action  
        \Log::info("Charging {$user->id} {$amount} using Stripe.");  
    }  
}  
*/

/* MySQL
Topic: Common Table Expressions (CTE) and Recursive Queries in MySQL

Explanation:  
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs are defined using the WITH clause and improve query readability, especially for complex subqueries.  
MySQL supports both non‑recursive and recursive CTEs; the latter are useful for hierarchical data such as organizational charts or bill‑of‑materials.  
Recursive CTEs repeatedly execute an anchor query and a recursive member until the result set stops growing.  
When using recursive CTEs, you must include a termination condition to avoid infinite loops.

Code example (recursive CTE to list an employee hierarchy):

-- Create a sample employees table
CREATE TABLE employees (
    emp_id   INT PRIMARY KEY,
    emp_name VARCHAR(50),
    manager_id INT NULL   -- references emp_id of the manager
);

-- Insert sample data
INSERT INTO employees (emp_id, emp_name, manager_id) VALUES
(1, 'Alice', NULL),   -- top‑level manager
(2, 'Bob', 1),
(3, 'Carol', 1),
(4, 'David', 2),
(5, 'Eve', 2),
(6, 'Frank', 3);

-- Recursive CTE to retrieve the reporting chain for a given employee (e.g., employee 4)
WITH RECURSIVE hierarchy AS (
    -- Anchor member: start with the selected employee
    SELECT emp_id, emp_name, manager_id, 0 AS level
    FROM employees
    WHERE emp_id = 4

    UNION ALL

    -- Recursive member: join to the manager of the current row
    SELECT e.emp_id, e.emp_name, e.manager_id, h.level + 1
    FROM employees e
    JOIN hierarchy h ON e.emp_id = h.manager_id
)
SELECT emp_id, emp_name, manager_id, level
FROM hierarchy
ORDER BY level;

-- The result shows employee 4 (David) and his managers up to the top level, with a 'level' column indicating the distance from the original employee.
*/

/* JavaScript
Topic: Closures in JavaScript  

Explanation:  
A closure is a function that retains access to the variables of its outer (enclosing) function even after that outer function has finished executing. This happens because the inner function forms a lexical environment that includes references to the outer scope's variables. Closures enable patterns such as data privacy, function factories, and partial application. They are created every time a function is defined inside another function, and they capture the surrounding state at that moment. Understanding closures is essential for writing efficient and modular JavaScript code.  

Code example:  
function makeCounter(initialValue) {               // outer function creates a private variable  
    let count = initialValue;                     // this variable is captured by the inner function  

    return function increment(step = 1) {         // the returned function forms a closure  
        count += step;                            // it can read and modify 'count'  
        return count;                             // expose the updated value  
    };                                            // end of inner function  

}                                                 // end of outer function  

// Using the closure  
const counterA = makeCounter(0);                  // counterA has its own private 'count'  
console.log(counterA()); // 1                     // default step is 1  
console.log(counterA(5)); // 6                    // increment by 5  

const counterB = makeCounter(10);                 // a separate closure with a different state  
console.log(counterB()); // 11  
console.log(counterB()); // 12   // each closure maintains its own independent 'count' variable  
*/

/* AI
Topic: Few‑Shot Prompt Engineering with GPT‑4  

Explanation:  
Few‑shot prompting supplies the model with a handful of input‑output examples before the actual query, guiding it toward the desired response style. This technique works well for tasks like text classification, data extraction, or generating code snippets when a full fine‑tune is unnecessary. By carefully selecting representative examples, you can improve accuracy and reduce hallucinations. The prompt is constructed as a single string that interleaves example pairs followed by the new request. Adjust the number and order of examples to balance context length and performance.  

Code example (Python using OpenAI’s API):  

import os  
import openai  

# Load your API key from an environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

# Define a few‑shot prompt for converting natural‑language dates to ISO format  
few_shot_prompt = (  
    "Convert the given date description to ISO‑8601 (YYYY‑MM‑DD).\n\n"  
    "Input: \"the first Monday of March 2025\"\n"  
    "Output: 2025-03-02\n\n"  
    "Input: \"July 4th, 2022\"\n"  
    "Output: 2022-07-04\n\n"  
    "Input: \"tomorrow\"\n"  
    "Output: 2024-11-23\n\n"  # assume today is 2024‑11‑22 for illustration  
    "Input: \"the day after next Friday\"\n"  
    "Output:"  
)  

response = openai.ChatCompletion.create(  
    model="gpt-4o-mini",  
    messages=[{"role": "user", "content": few_shot_prompt}],  
    temperature=0.0,   # deterministic output for date conversion  
)  

# Extract and print the model’s answer  
iso_date = response.choices[0].message.content.strip()  
print("Converted date:", iso_date)  
*/

