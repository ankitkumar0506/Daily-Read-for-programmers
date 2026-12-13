<?php
// 2026-12-13 14:47:37

/* PHP
Topic: PHP PDO Prepared Statements

Explanation: 
Prepared statements in PDO separate the SQL code from the data, which protects against SQL injection attacks. 
They allow the database engine to compile the query once and reuse it with different parameter values, improving performance. 
Placeholders can be named (e.g., :name) or positional (e.g., ?), giving flexibility in how you bind values. 
When you bind parameters, PDO automatically handles quoting and type conversion. 
If an error occurs, PDO can throw exceptions, making debugging easier.

Code example:
<?php
// Create a new PDO instance (adjust DSN, username, password as needed)
$pdo = new PDO('mysql:host=localhost;dbname=testdb;charset=utf8mb4', 'dbuser', 'dbpass');
// Enable exceptions for error handling
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Prepare an INSERT statement with named placeholders
$stmt = $pdo->prepare('INSERT INTO users (username, email, created_at) VALUES (:username, :email, NOW())');

// Bind values to the placeholders
$username = 'alice';
$email = 'alice@example.com';
$stmt->bindParam(':username', $username, PDO::PARAM_STR);
$stmt->bindParam(':email', $email, PDO::PARAM_STR);

// Execute the statement
$stmt->execute();

// Get the ID of the newly inserted row
$newUserId = $pdo->lastInsertId();
echo "New user inserted with ID: $newUserId\n";

// Prepare a SELECT statement with a positional placeholder
$selectStmt = $pdo->prepare('SELECT id, username, email FROM users WHERE id = ?');
// Execute with the ID we just inserted
$selectStmt->execute([$newUserId]);

// Fetch the result as an associative array
$user = $selectStmt->fetch(PDO::FETCH_ASSOC);
if ($user) {
    echo "User retrieved: {$user['username']} ({$user['email']})\n";
} else {
    echo "No user found.\n";
}
?>
*/

/* Laravel
Topic: Laravel Queues and Jobs

Explanation:  
Laravel queues allow you to defer time‑consuming tasks such as sending emails, processing files, or making API calls, so the user does not have to wait for them to complete.  
A job is a plain PHP class that represents a single unit of work to be placed onto a queue.  
When a job is dispatched, Laravel serializes the class, stores it in the chosen queue driver, and a worker later processes it in the background.  
You can configure multiple queue connections (database, Redis, SQS, etc.) and control how many workers run simultaneously.  
Failed jobs are automatically recorded, and you can retry or delete them using Artisan commands.

Code example (Job class and dispatch):

<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user; // The user instance to receive the email

    // Constructor receives the data needed by the job
    public function __construct($user)
    {
        $this->user = $user;
    }

    // The handle method contains the logic that runs in the background
    public function handle()
    {
        // Send the welcome email using Laravel's Mailable class
        Mail::to($this->user->email)->send(new WelcomeMail($this->user));
    }
}

// Dispatching the job from a controller or any other place
use App\Jobs\SendWelcomeEmail;

// Assume $newUser is an Eloquent model instance just created
SendWelcomeEmail::dispatch($newUser); // Pushes the job onto the default queue

// Optional: specify a delay or a different queue
SendWelcomeEmail::dispatch($newUser)
    ->delay(now()->addMinutes(5))   // job will be processed after 5 minutes
    ->onQueue('emails');            // use the "emails" queue connection

// To run the queue worker (execute in terminal)
// php artisan queue:work --queue=emails --tries=3   // processes "emails" queue, retries failed jobs up to 3 times

?>
*/

/* MySQL
Topic: Common Table Expressions (CTE) and Recursive Queries

Explanation:  
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement.  
CTEs are defined using the WITH clause and improve readability by separating complex subqueries from the main query.  
When a CTE references itself, it becomes a recursive CTE, useful for traversing hierarchical data such as organization charts or folder trees.  
Recursive CTEs consist of an anchor member (the base case) and a recursive member that repeatedly references the CTE until no new rows are produced.  
MySQL supports recursive CTEs from version 8.0 onward, allowing you to perform depth‑first or breadth‑first searches directly in SQL.

Code Example (recursive CTE to list an employee hierarchy):
-- Employees table: id, name, manager_id (null for top‑level manager)
CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(50),
    manager_id INT NULL,
    FOREIGN KEY (manager_id) REFERENCES employees(id)
);

-- Sample data
INSERT INTO employees VALUES
(1,'Alice',NULL),
(2,'Bob',1),
(3,'Carol',1),
(4,'Dave',2),
(5,'Eve',2),
(6,'Frank',3);

-- Recursive CTE to get all subordinates of a given manager (e.g., manager_id = 1)
WITH RECURSIVE subordinates AS (
    -- Anchor member: start with the manager itself
    SELECT id, name, manager_id, 0 AS level
    FROM employees
    WHERE id = 1
    UNION ALL
    -- Recursive member: find employees whose manager_id matches any id already in the CTE
    SELECT e.id, e.name, e.manager_id, s.level + 1
    FROM employees e
    JOIN subordinates s ON e.manager_id = s.id
)
SELECT id, name, manager_id, level
FROM subordinates
ORDER BY level, id;   -- level shows depth in the hierarchy, 0 = top manager.
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:  
A closure is a function that retains access to the variables of its outer (enclosing) function even after that outer function has finished executing.  
Closures are created every time a function is defined inside another function, allowing the inner function to “remember” the environment in which it was created.  
They are useful for data privacy, implementing factories, and maintaining state across multiple calls without using global variables.  
Because the inner function holds references to the outer scope’s variables, those variables are not garbage‑collected while the closure exists.  
Understanding closures helps avoid common pitfalls such as unexpected variable sharing in loops or memory leaks.  

Code example (with comments):
function makeCounter(start) {               // outer function creates a private variable
    let count = start;                     // this variable is captured by the inner function

    return function() {                    // the inner function forms a closure
        count += 1;                         // it can read and modify 'count' each call
        console.log(count);
    };
}

const counterA = makeCounter(0);            // each call to makeCounter produces a new closure
const counterB = makeCounter(10);

counterA(); // prints 1
counterA(); // prints 2
counterB(); // prints 11
counterA(); // prints 3

// Even though makeCounter has finished, the inner functions still have access to their own 'count' variables.
*/

/* AI
Topic: Prompt Engineering for Few‑Shot Learning with GPT‑4  

Explanation:  
Few‑shot prompting lets a language model learn a new task from just a handful of examples embedded in the prompt. By carefully formatting the prompt—clearly separating each example, using consistent language, and ending with the desired output label—you guide the model to infer the pattern. This technique works well for classification, extraction, and transformation tasks without any fine‑tuning. The quality of the examples (representative, concise, and error‑free) heavily influences performance. Adding delimiters (e.g., "---") and explicit instructions helps the model recognize boundaries and reduces hallucinations.

Code example (Python with OpenAI API, comments included):

import os
import openai

# Load your OpenAI API key from an environment variable
openai.api_key = os.getenv("OPENAI_API_KEY")

# Define a few‑shot prompt for sentiment classification
prompt = """Classify the sentiment of each review as Positive, Negative, or Neutral.

Review: "I love the camera quality, but the battery dies quickly."
Sentiment: Mixed

Review: "The new update made the app faster and more reliable."
Sentiment: Positive

Review: "Customer service was unhelpful and rude."
Sentiment: Negative

Review: "The packaging was fine."
Sentiment:"""

# Send the prompt to GPT‑4
response = openai.ChatCompletion.create(
    model="gpt-4o-mini",          # lightweight GPT‑4 variant suitable for prompts
    messages=[{"role": "user", "content": prompt}],
    temperature=0.0,              # deterministic output for classification
    max_tokens=10                 # limit to short label
)

# Extract and print the model's answer
sentiment = response.choices[0].message.content.strip()
print("Predicted Sentiment:", sentiment)
*/

