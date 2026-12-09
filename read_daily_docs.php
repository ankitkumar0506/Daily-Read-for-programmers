<?php
// 2026-12-09 13:14:21

/* PHP
Topic: PHP Generators  

Explanation:  
Generators allow you to create iterators without building an entire array in memory.  
They use the yield keyword to return values one at a time, preserving the function’s state between calls.  
This makes them ideal for processing large data sets, reading files line‑by‑line, or streaming results from a database.  
When a generator is exhausted, it automatically releases any resources it was using.  
Because the values are produced lazily, memory consumption stays low even with millions of items.  

Code example:  
<?php  
// A simple generator that yields numbers from 1 up to $max  
function generateNumbers(int $max): Generator {  
    for ($i = 1; $i <= $max; $i++) {  
        // yield pauses the function and returns $i to the caller  
        yield $i;  
    }  
}  

// Using the generator in a foreach loop  
foreach (generateNumbers(5) as $num) {  
    // Each number is printed as it is generated  
    echo $num . PHP_EOL;  
}  
?>
*/

/* Laravel
Topic: Laravel Service Container & Automatic Dependency Injection  

Explanation:  
The Laravel service container is a powerful tool that manages class dependencies and performs dependency injection automatically. It resolves classes by inspecting their constructors and provides the required dependencies from the container. This allows you to type‑hint concrete classes or interfaces in controllers, jobs, listeners, and other classes without manually instantiating them. By binding interfaces to implementations, you can swap out concrete classes easily, which promotes loose coupling and makes testing simpler. The container also supports contextual bindings, singleton bindings, and deferred service providers for more advanced scenarios.  

Code example (a controller that receives a repository via constructor injection):  

<?php  
namespace App\Http\Controllers;  

use App\Http\Controllers\Controller;  
use App\Repositories\UserRepositoryInterface;  

class UserController extends Controller  
{  
    // The repository will be injected automatically by the service container  
    protected $users;  

    public function __construct(UserRepositoryInterface $users)  
    {  
        $this->users = $users; // store the injected repository  
    }  

    // Example action that uses the repository  
    public function index()  
    {  
        // The repository handles data retrieval, keeping the controller thin  
        $allUsers = $this->users->all();  

        return response()->json($allUsers);  
    }  
}  

// In a service provider you bind the interface to a concrete class  
<?php  
namespace App\Providers;  

use Illuminate\Support\ServiceProvider;  
use App\Repositories\UserRepositoryInterface;  
use App\Repositories\EloquentUserRepository;  

class RepositoryServiceProvider extends ServiceProvider  
{  
    public function register()  
    {  
        // When the container sees UserRepositoryInterface, resolve to EloquentUserRepository  
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);  
    }  
}  

// The concrete repository implementation  
<?php  
namespace App\Repositories;  

use App\Models\User;  

class EloquentUserRepository implements UserRepositoryInterface  
{  
    public function all()  
    {  
        // Retrieve all users using Eloquent ORM  
        return User::all();  
    }  

    // Additional repository methods can be defined here  
}  

// Interface that defines the contract for the repository  
<?php  
namespace App\Repositories;  

interface UserRepositoryInterface  
{  
    public function all(); // Return a collection of users  
}  
*/

/* MySQL
Topic: Recursive Common Table Expressions (CTE) in MySQL

Explanation:
A Recursive CTE lets you generate hierarchical or sequential data directly in a SELECT statement. 
It consists of an anchor query (the base case) and a recursive member that refers to the CTE itself. 
MySQL evaluates the anchor first, then repeatedly executes the recursive part until no new rows are produced. 
Recursive CTEs are useful for traversing trees, generating number series, or calculating factorials. 
The syntax requires the keywords WITH RECURSIVE and a UNION ALL between the two query parts.

Code example (generating a simple employee hierarchy and a numbers series):
-- Define a recursive CTE named numbers that produces integers from 1 to 10
WITH RECURSIVE numbers AS (
    SELECT 1 AS n                 -- anchor query: start with 1
    UNION ALL
    SELECT n + 1 FROM numbers    -- recursive step: add 1 to the previous value
    WHERE n < 10                 -- stop condition
)
SELECT n FROM numbers ORDER BY n;

-- Example: employee hierarchy (manager_id references the same table)
CREATE TABLE employees (
    emp_id INT PRIMARY KEY,
    name   VARCHAR(50),
    manager_id INT NULL
);

INSERT INTO employees VALUES
(1,'Alice',NULL),
(2,'Bob',1),
(3,'Carol',1),
(4,'Dave',2),
(5,'Eve',2);

-- Recursive CTE to list each employee with their chain of managers
WITH RECURSIVE emp_path AS (
    SELECT emp_id, name, manager_id, CAST(name AS CHAR(200)) AS path
    FROM employees
    WHERE manager_id IS NULL                     -- top‑level manager(s)

    UNION ALL

    SELECT e.emp_id, e.name, e.manager_id,
           CONCAT(p.path, ' > ', e.name)
    FROM employees e
    JOIN emp_path p ON e.manager_id = p.emp_id   -- link child to parent
)
SELECT emp_id, name, path FROM emp_path ORDER BY emp_id;
*/

/* JavaScript
Topic: Closures in JavaScript

Explanation:
A closure is a function that retains access to its lexical scope even when that function is executed outside of its original context.  
Closures enable private variables, data encapsulation, and the creation of function factories.  
When a function is returned from another function, it keeps references to the variables of the outer function.  
This behavior is fundamental for patterns such as memoization, currying, and module design.  
Understanding closures helps avoid common pitfalls like unintentionally sharing mutable state across invocations.

Code Example:
// Outer function creates a private variable `count` and returns an inner function.
function createCounter() {
    // `count` is scoped to createCounter and cannot be accessed directly from outside.
    let count = 0;

    // The inner function forms a closure over `count`.
    return function increment() {
        // Each call updates the same `count` variable.
        count++;
        console.log('Current count:', count);
    };
}

// Obtain a new counter instance; `counter` holds the inner function with its own closure.
const counter = createCounter();

counter(); // Output: Current count: 1
counter(); // Output: Current count: 2
counter(); // Output: Current count: 3

// Creating a second independent counter demonstrates separate closures.
const anotherCounter = createCounter();
anotherCounter(); // Output: Current count: 1 (independent from the first counter)
*/

/* AI
Topic: Retrieval‑Augmented Generation (RAG) Prompt Engineering  

Explanation:  
- RAG combines a large language model with an external knowledge source, letting the model cite up‑to‑date facts while still benefiting from its generative abilities.  
- Effective prompts must clearly separate the user query, the retrieved documents, and the instruction to synthesize an answer.  
- Including explicit markers (e.g., <DOCS> ... </DOCS>) helps the model distinguish context from the question.  
- Adding a “cite sources” directive encourages the model to reference the retrieved snippets, improving transparency.  
- A well‑crafted prompt reduces hallucination and makes the output more reliable for downstream applications.  

Code example (Python, using OpenAI’s chat completion API):  

import os  
import openai  

# Load API key from environment variable  
openai.api_key = os.getenv("OPENAI_API_KEY")  

def retrieve_documents(query):  
    # Placeholder for a vector‑store lookup; returns a list of text chunks  
    # In practice replace this with your similarity search implementation  
    return [  
        "The Eiffel Tower was completed in 1889 and stands 324 m tall.",  
        "Paris is the capital city of France, known for its art, fashion, and gastronomy."  
    ]  

def build_prompt(user_query, docs):  
    # Assemble the prompt with clear sections and a citation instruction  
    docs_section = "\n".join(docs)  
    prompt = (  
        "You are an AI assistant that answers questions using only the provided documents.\n"  
        "Cite the source document numbers in brackets after each fact.\n\n"  
        "<DOCS>\n"  
        f"{docs_section}\n"  
        "</DOCS>\n\n"  
        f"Question: {user_query}\n"  
        "Answer:"  
    )  
    return prompt  

def ask_gpt(prompt):  
    response = openai.ChatCompletion.create(  
        model="gpt-4o-mini",  
        messages=[{"role": "user", "content": prompt}],  
        temperature=0.2,  
        max_tokens=300  
    )  
    return response.choices[0].message.content.strip()  

# Example usage  
query = "When was the Eiffel Tower built and where is it located?"  
documents = retrieve_documents(query)  
prompt = build_prompt(query, documents)  
answer = ask_gpt(prompt)  
print("Generated Answer:")  
print(answer)  
*/

