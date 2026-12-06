<?php
// 2026-12-06 09:11:13

/* PHP
Topic: Using PDO for Secure Database Access  

Explanation:  
PDO (PHP Data Objects) provides a consistent interface for accessing many different databases.  
It supports prepared statements, which separate SQL code from data and protect against SQL injection.  
You can configure error handling to throw exceptions, making debugging easier.  
Named placeholders improve readability when binding multiple parameters.  
After executing a statement, PDO can return results in various fetch styles or simply report success.  

Code example with comments:  

<?php
// Database connection using PDO
$dsn = 'mysql:host=localhost;dbname=testdb;charset=utf8mb4';
$username = 'dbuser';
$password = 'dbpass';

try {
    // Create PDO instance
    $pdo = new PDO($dsn, $username, $password);
    // Throw exceptions on error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Prepare an INSERT statement with named placeholders
    $stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (:email, :hash)');
    
    // Values to insert
    $email = 'alice@example.com';
    $hash  = password_hash('secret123', PASSWORD_DEFAULT);
    
    // Execute the prepared statement with bound values
    $stmt->execute([':email' => $email, ':hash' => $hash]);
    
    echo 'User added successfully';
} catch (PDOException $e) {
    // Handle any connection or query errors
    echo 'Database error: ' . $e->getMessage();
}
?>
*/

/* Laravel
Topic: Eloquent Mutators and Accessors  

Explanation:  
Mutators allow you to modify attribute values before they are saved to the database, ensuring data consistency and formatting.  
Accessors let you transform attribute values when you retrieve them, providing a convenient way to present data.  
Both are defined as methods on your Eloquent model using the getXAttribute and setXAttribute naming conventions.  
They are useful for tasks such as hashing passwords, formatting dates, or appending custom attributes.  
Laravel automatically calls these methods during model hydration and persistence, keeping your controllers clean.

Code example:  
<?php  
namespace App\Models;  

use Illuminate\Database\Eloquent\Model;  

class User extends Model  
{  
    // The attributes that are mass assignable.  
    protected $fillable = ['name', 'email', 'password'];  

    // Mutator: automatically hash the password when it is set.  
    public function setPasswordAttribute($value)  
    {  
        $this->attributes['password'] = bcrypt($value); // hash using bcrypt  
    }  

    // Accessor: always return the user's name in title case.  
    public function getNameAttribute($value)  
    {  
        return ucwords(strtolower($value)); // convert to Title Case  
    }  

    // Accessor: append a full_name attribute combining first and last name.  
    public function getFullNameAttribute()  
    {  
        return $this->attributes['first_name'] . ' ' . $this->attributes['last_name']; // virtual attribute  
    }  

    // Ensure the appended attribute is included in array/JSON representations.  
    protected $appends = ['full_name'];  
}  

// Usage in a controller or elsewhere:  
$user = new User();  
$user->name = 'jANE doe';      // Mutator will store "Jane Doe" after accessor runs on retrieval  
$user->password = 'secret123'; // Mutator hashes the password before saving  
$user->first_name = 'Jane';  
$user->last_name = 'Doe';  
$user->save();  

echo $user->name;      // Outputs: Jane Doe (title case)  
echo $user->full_name; // Outputs: Jane Doe (appended accessor)  
*/

/* MySQL
Topic: Common Table Expressions (CTEs) and Recursive Queries

Explanation:
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement. It is defined using the WITH clause and can improve readability by breaking complex queries into logical building blocks. CTEs can be recursive, allowing you to perform hierarchical or tree‑structured queries such as traversing organization charts or folder structures. The recursive part consists of an anchor member (base case) and a recursive member that references the CTE itself. Recursive CTEs continue to execute until the result set stops growing, which must be controlled to avoid infinite loops.

Code Example (MySQL 8.0+):
-- Create a sample table representing an employee hierarchy
CREATE TABLE employees (
    emp_id INT PRIMARY KEY,
    emp_name VARCHAR(50),
    manager_id INT NULL   -- NULL for top‑level manager
);

-- Insert sample data
INSERT INTO employees (emp_id, emp_name, manager_id) VALUES
(1, 'Alice', NULL),   -- CEO
(2, 'Bob', 1),
(3, 'Carol', 1),
(4, 'Dave', 2),
(5, 'Eve', 2),
(6, 'Frank', 4);

-- Recursive CTE to list all subordinates of a given manager (e.g., manager_id = 1)
WITH RECURSIVE subordinates AS (
    -- Anchor member: start with the direct reports of the chosen manager
    SELECT emp_id, emp_name, manager_id, 1 AS level
    FROM employees
    WHERE manager_id = 1

    UNION ALL

    -- Recursive member: find employees whose manager is in the current result set
    SELECT e.emp_id, e.emp_name, e.manager_id, s.level + 1
    FROM employees e
    INNER JOIN subordinates s ON e.manager_id = s.emp_id
)
SELECT emp_id, emp_name, manager_id, level
FROM subordinates
ORDER BY level, emp_id;

-- The query returns:
-- emp_id | emp_name | manager_id | level
--   2    | Bob      |     1      | 1
--   3    | Carol    |     1      | 1
--   4    | Dave     |     2      | 2
--   5    | Eve      |     2      | 2
--   6    | Frank    |     4      | 3

-- The CTE 'subordinates' builds the hierarchy step by step, assigning a depth level to each employee.
*/

/* JavaScript
Topic: Closures in JavaScript  

Explanation:  
A closure is a function that retains access to its lexical scope even after the outer function has finished executing.  
It allows inner functions to remember and use variables from the outer function’s environment.  
Closures are useful for data encapsulation, creating private variables, and implementing function factories.  
Because the inner function holds a reference to the outer variables, they are not garbage‑collected while the closure exists.  
Understanding closures helps avoid common pitfalls such as unintended memory retention or stale variable values.

Code example with comments:  
function createCounter(initialValue) {  
    let count = initialValue;            // private variable, not accessible from outside  
      
    return function() {                 // this inner function forms a closure  
        count += 1;                      // it can read and modify 'count' from the outer scope  
        return count;                    // returns the updated value  
    };  
}  

const counter = createCounter(5); // counter is now a function that remembers 'count'  

console.log(counter()); // 6  
console.log(counter()); // 7  
console.log(counter()); // 8  

// Even though createCounter has finished, the inner function still has access to 'count' because of the closure.
*/

/* AI
Prompt Engineering for Few‑Shot Learning with the OpenAI API  
This topic explores how to craft prompts that guide large language models to perform specific tasks with only a few examples provided. By structuring the input as a clear instruction followed by labeled demonstrations, the model can infer the pattern and apply it to new queries. Effective prompt design balances brevity, context, and explicit formatting to reduce ambiguity. Few‑shot prompts are especially useful when no fine‑tuning data is available but the desired behavior is well‑defined. The technique can be applied to classification, transformation, or generation tasks across many domains.  

# Example: Python code using the OpenAI ChatCompletion endpoint to classify sentiment with a three‑shot prompt  

import os  
import json  
import openai  

# Load your OpenAI API key from an environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

def classify_sentiment(text):  
    # Construct a few‑shot prompt that teaches the model how to label sentiment  
    prompt = [  
        {  
            "role": "system",  
            "content": "You are a helpful assistant that classifies the sentiment of a short sentence as Positive, Negative, or Neutral."  
        },  
        {  
            "role": "user",  
            "content": "Sentence: I love the new design of the app.\nSentiment: Positive"  
        },  
        {  
            "role": "assistant",  
            "content": ""  # model's response to the first example (ignored)  
        },  
        {  
            "role": "user",  
            "content": "Sentence: The update crashed my phone.\nSentiment: Negative"  
        },  
        {  
            "role": "assistant",  
            "content": ""  
        },  
        {  
            "role": "user",  
            "content": "Sentence: It works as expected.\nSentiment: Neutral"  
        },  
        {  
            "role": "assistant",  
            "content": ""  
        },  
        {  
            "role": "user",  
            "content": f"Sentence: {text}\\nSentiment:"  
        }  
    ]  

    # Call the ChatCompletion API with the assembled messages  
    response = openai.ChatCompletion.create(  
        model="gpt-4o-mini",          # choose a suitable model for low‑latency inference  
        messages=prompt,  
        temperature=0.0               # deterministic output for classification tasks  
    )  

    # Extract and return the model's sentiment label  
    sentiment = response.choices[0].message.content.strip()  
    return sentiment  

# Example usage  
if __name__ == "__main__":  
    test_sentence = "The customer support was surprisingly helpful."  
    print(f"Input: {test_sentence}")  
    print("Predicted Sentiment:", classify_sentiment(test_sentence))  
*/

