<?php
// 2026-12-12 15:52:18

/* PHP
Topic: Namespaces in PHP  

Explanation:  
- Namespaces allow you to group related classes, functions, and constants under a common name, preventing name collisions in large projects or when using third‑party libraries.  
- They are defined with the `namespace` keyword at the top of a PHP file and affect all code that follows in that file.  
- To use a class from another namespace you can either import it with the `use` statement or reference it with its fully qualified name.  
- Namespaces can be nested, creating a hierarchical structure that mirrors directory organization.  
- Autoloaders (e.g., Composer) often map namespace prefixes to file system paths, making class loading automatic.  

Code example (with comments):

<?php
// File: src/Models/User.php
namespace App\Models;               // Declare the namespace for this class

class User {
    private $name;

    public function __construct(string $name) {
        $this->name = $name;        // Initialize the user name
    }

    public function getName(): string {
        return $this->name;         // Return the stored name
    }
}

// File: src/Controllers/UserController.php
namespace App\Controllers;          // Different namespace for controller classes

use App\Models\User;                // Import the User class for easier reference

class UserController {
    public function showUser() {
        $user = new User('Alice');  // Create a User object from the imported class
        echo $user->getName();      // Output: Alice
    }
}

// File: index.php (entry point)
require __DIR__ . '/src/Models/User.php';
require __DIR__ . '/src/Controllers/UserController.php';

use App\Controllers\UserController; // Import the controller

$controller = new UserController(); // Instantiate the controller
$controller->showUser();            // Calls the method that prints the user name.  
*/

/* Laravel
Laravel Custom Validation Rule

A custom validation rule allows you to encapsulate complex validation logic that isn’t covered by Laravel’s built‑in rules. You create a rule class using the artisan make:rule command, implement the passes method for the logic, and the message method for the error text. The rule can be applied directly in form requests or controller validation arrays. It can also accept constructor parameters to make the rule reusable with different configurations. Registering the rule does not require any service provider changes; Laravel resolves it via the container automatically.

php artisan make:rule Uppercase

<?php
namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class Uppercase implements Rule
{
    // Optional: any parameters you want to pass when using the rule
    protected $field;

    public function __construct($field = null)
    {
        $this->field = $field;
    }

    // Determine if the validation rule passes.
    public function passes($attribute, $value)
    {
        // The rule passes only if the value is entirely uppercase
        return strtoupper($value) === $value;
    }

    // Get the validation error message.
    public function message()
    {
        // Use the field name if provided, otherwise default message
        $field = $this->field ? $this->field . ' ' : '';
        return "The {$field}must be uppercase.";
    }
}
?>

// Using the rule in a Form Request or controller
use App\Rules\Uppercase;

$request->validate([
    'title' => ['required', new Uppercase('title')],
    'description' => 'required',
]);

// When the title is not all uppercase, validation will fail with:
// "The title must be uppercase."
*/

/* MySQL
Topic: Common Table Expressions (CTEs) in MySQL  

Explanation:  
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs are defined using the WITH keyword and can improve query readability by breaking complex logic into named subqueries.  
MySQL 8.0 and later support both non‑recursive and recursive CTEs, allowing hierarchical data processing.  
Non‑recursive CTEs are evaluated once, while recursive CTEs repeatedly invoke themselves until a termination condition is met.  
Using CTEs can also enable multiple references to the same derived data without repeating the subquery logic.  

Code example (calculating a running total of sales per day using a non‑recursive CTE):  

WITH daily_sales AS (  
    SELECT sale_date, amount  
    FROM sales  
    WHERE sale_date >= '2024-01-01'  
)  
SELECT  
    ds.sale_date,  
    ds.amount,  
    -- Calculate cumulative sum using the window function SUM() OVER()  
    SUM(ds.amount) OVER (ORDER BY ds.sale_date ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_total  
FROM daily_sales ds  
ORDER BY ds.sale_date;  
*/

/* JavaScript
Topic: Closures in JavaScript  

Explanation:  
A closure is a function that retains access to the variables from its outer (enclosing) scope even after that outer function has finished executing.  
Closures enable data encapsulation, allowing private state that cannot be accessed directly from the global scope.  
They are created every time a function is defined, capturing the lexical environment at that point in time.  
Common use‑cases include factories, memoization, and implementing the module pattern.  
Understanding closures is essential for managing asynchronous callbacks and event handlers correctly.  

Code example:  
function makeCounter() {  
    let count = 0;                     // count is private to makeCounter  
    return function() {               // this inner function forms a closure  
        count += 1;                    // it can read and modify count  
        console.log(count);           // each call shows the updated value  
    };  
}  

const counterA = makeCounter(); // a new closure with its own count  
counterA(); // prints 1  
counterA(); // prints 2  

const counterB = makeCounter(); // separate closure, independent count  
counterB(); // prints 1   (counterA's count is unaffected)  
*/

/* AI
Topic: Few‑Shot Prompt Engineering with the OpenAI Chat Completion API

Explanation:
This technique uses a short set of example interactions (the “few‑shot” prompts) to guide the model’s behavior without fine‑tuning. By placing clear user‑assistant pairs before the actual query, the model infers the desired response style, format, or constraints. Few‑shot prompting is especially useful for tasks like data extraction, structured output, or role‑playing scenarios. The approach is lightweight, works with any GPT‑4/3.5 model, and can be dynamically adjusted at runtime. It leverages the model’s in‑context learning ability, making it a versatile tool for developers building AI‑augmented features.

Code example (Python, using the openai package):
import os
import openai

# Set your API key – replace with your own key or use an environment variable
openai.api_key = os.getenv("OPENAI_API_KEY")

# Define the few‑shot examples as a list of messages
few_shot_prompt = [
    {"role": "system", "content": "You are a helpful assistant that extracts product details into JSON."},
    {"role": "user", "content": "Product: UltraWidget 3000\nPrice: $199.99\nFeatures: lightweight, waterproof, 10‑year battery life"},
    {"role": "assistant", "content": '{\n  "name": "UltraWidget 3000",\n  "price": 199.99,\n  "features": ["lightweight", "waterproof", "10‑year battery life"]\n}'},
    {"role": "user", "content": "Product: MegaGadget Pro\nPrice: $349.50\nFeatures: AI‑driven, 4K display, 2‑year warranty"},
    {"role": "assistant", "content": '{\n  "name": "MegaGadget Pro",\n  "price": 349.50,\n  "features": ["AI‑driven", "4K display", "2‑year warranty"]\n}'}
]

# New user query that we want the model to answer in the same JSON format
new_query = {"role": "user", "content": "Product: HyperPhone X\nPrice: $799\nFeatures: foldable screen, 5G, 108MP camera"}

# Combine the few‑shot examples with the new query
messages = few_shot_prompt + [new_query]

# Call the chat completion endpoint
response = openai.ChatCompletion.create(
    model="gpt-4o-mini",          # or "gpt-4o", "gpt-3.5-turbo"
    messages=messages,
    temperature=0,                # deterministic output for structured data
    max_tokens=200
)

# Print the assistant's JSON response
print(response.choices[0].message.content.strip())
*/

