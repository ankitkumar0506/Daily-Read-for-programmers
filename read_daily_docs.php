<?php
// 2026-12-07 10:15:12

/* PHP
Topic Name: Prepared Statements using PDO

Explanation:  
Prepared statements separate SQL code from its data, which prevents SQL injection attacks by sending the query structure to the database first and then binding the user‑supplied values. PDO (PHP Data Objects) provides a unified API for many database engines, making prepared statements easy to use across different systems. When a statement is prepared, the database parses and compiles it once, improving performance for repeated executions. Values are bound to placeholders using bindParam, bindValue, or execute with an array, allowing automatic type handling. Errors can be caught with exceptions, giving clearer debugging information.

Code Example (with inline comments):

<?php
// Enable PDO exceptions for error handling
$dsn = 'mysql:host=localhost;dbname=testdb;charset=utf8mb4';
$username = 'dbuser';
$password = 'dbpass';

try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,   // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Fetch results as associative arrays
    ]);

    // Prepare an INSERT statement with named placeholders
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, email, created_at) VALUES (:username, :email, NOW())'
    );

    // Sample data that might come from a form
    $data = [
        ':username' => $_POST['username'] ?? 'guest',
        ':email'    => $_POST['email']    ?? 'guest@example.com'
    ];

    // Execute the prepared statement with the data array
    $stmt->execute($data);

    echo 'User added successfully.';

} catch (PDOException $e) {
    // Handle any errors (e.g., connection failure, SQL syntax error)
    echo 'Database error: ' . $e->getMessage();
}
?>
*/

/* Laravel
Topic: Form Request Validation

Explanation:
Form Request Validation is a dedicated class that encapsulates validation logic for incoming HTTP requests. It keeps controller methods clean by moving rules, messages, and authorization checks out of the controller. The class extends Illuminate\Foundation\Http\FormRequest and provides authorize() and rules() methods. You can also define custom error messages and attribute names within the same class. When type‑hinted in a controller method, Laravel automatically runs the validation before the method executes.

Code example:
<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    // Determine if the user is authorized to make this request.
    public function authorize()
    {
        return true; // Adjust authorization logic as needed.
    }

    // Define validation rules for the incoming request data.
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
            'tags'  => 'array',
            'tags.*'=> 'integer|exists:tags,id',
        ];
    }

    // Optional: customize validation error messages.
    public function messages()
    {
        return [
            'title.required' => 'Please provide a title for the post.',
            'body.required'  => 'The post body cannot be empty.',
        ];
    }
}

<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;

class PostController extends Controller
{
    // Store a new post using the validated data from StorePostRequest.
    public function store(StorePostRequest $request)
    {
        // At this point the request has passed validation.
        $validatedData = $request->validated();

        // Create the post using mass assignment.
        $post = Post::create($validatedData);

        // Redirect to the newly created post's detail page.
        return redirect()->route('posts.show', $post);
    }
}
*/

/* MySQL
Topic: Recursive Common Table Expressions (CTEs)

Explanation:  
Recursive CTEs allow you to define a temporary result set that references itself, enabling hierarchical or tree‑like data traversal directly in a single query.  
They consist of an anchor member (the base case) and a recursive member that repeatedly references the CTE until a termination condition is met.  
MySQL 8.0+ supports the WITH RECURSIVE clause, making it possible to generate sequences, parse organization charts, or calculate aggregates across parent‑child relationships without procedural code.  
The recursion depth is limited by the max_execution_time and the system variable cte_max_recursion_depth (default 1000) to prevent infinite loops.  
Recursive CTEs can be combined with other SELECT features such as JOIN, ORDER BY, and LIMIT for flexible result shaping.

Code example (generating a simple employee hierarchy):
-- Anchor member: select top‑level managers (no manager_id)
WITH RECURSIVE emp_hierarchy AS (
    SELECT 
        employee_id,
        employee_name,
        manager_id,
        1 AS level
    FROM employees
    WHERE manager_id IS NULL

    UNION ALL

    -- Recursive member: join children to their parent rows
    SELECT 
        e.employee_id,
        e.employee_name,
        e.manager_id,
        eh.level + 1 AS level
    FROM employees e
    INNER JOIN emp_hierarchy eh
        ON e.manager_id = eh.employee_id
)
SELECT 
    employee_id,
    employee_name,
    manager_id,
    level
FROM emp_hierarchy
ORDER BY level, manager_id;
*/

/* JavaScript
Topic: JavaScript Closures  

Explanation:  
- A closure is a function that retains access to its lexical scope even when that function is executed outside its original context.  
- It allows inner functions to remember variables from the outer (enclosing) function after the outer function has finished running.  
- Closures are created every time a function is created, enabling private variables and data encapsulation.  
- They are heavily used in callbacks, event handlers, and functional programming patterns.  
- Understanding closures helps avoid common pitfalls like unintentionally sharing mutable state across calls.  

Code example (with comments):  

function createCounter(start) {            // outer function, receives initial value
    let count = start;                     // private variable, not accessible from outside
    return function () {                  // inner function forms a closure over 'count'
        count += 1;                        // modifies the captured variable
        console.log('Current count:', count);
    };
}                                          // end of createCounter

const counterA = createCounter(0);         // creates a new closure with its own 'count'
const counterB = createCounter(10);        // another independent closure

counterA(); // Current count: 1               // each call updates its own private 'count'
counterA(); // Current count: 2
counterB(); // Current count: 11
counterA(); // Current count: 3               // counterA's state is preserved separately
counterB(); // Current count: 12  
*/

/* AI
Topic: Few‑Shot Prompt Engineering with OpenAI’s Chat Completion API  

Explanation:  
Few‑shot prompting supplies the model with a small number of example input‑output pairs inside the prompt, guiding it to produce responses in the desired format. This technique works well for tasks like data extraction, code generation, or style transfer without any fine‑tuning. By carefully selecting representative examples and using clear separators, the model can infer the pattern and apply it to new inputs. The approach is lightweight, requires only API calls, and can be iterated quickly during development. It is especially useful for programmers who need custom behavior from a general‑purpose LLM.

Code example (Python, using the openai library):

import os
import openai

# Load your API key from an environment variable for security
openai.api_key = os.getenv("OPENAI_API_KEY")

def extract_entities(text):
    """
    Uses a few‑shot prompt to extract person and location names from a given sentence.
    Returns a dictionary with two lists: persons and locations.
    """
    # Few‑shot examples showing the desired output format
    system_prompt = (
        "You are an assistant that extracts named entities from text. "
        "Return the result as a JSON object with two arrays: \"persons\" and \"locations\"."
    )
    user_prompt = f"""Extract the entities from the following sentences.

Example 1:
Text: "Alice visited Paris last summer."
Answer: {{ "persons": ["Alice"], "locations": ["Paris"] }}

Example 2:
Text: "Bob and Carol traveled from New York to Berlin."
Answer: {{ "persons": ["Bob", "Carol"], "locations": ["New York", "Berlin"] }}

Now extract the entities from this sentence:
Text: "{text}"
Answer:"""

    response = openai.ChatCompletion.create(
        model="gpt-4o-mini",            # choose a model that supports chat completions
        messages=[
            {"role": "system", "content": system_prompt},
            {"role": "user", "content": user_prompt}
        ],
        temperature=0.0,                # deterministic output for extraction tasks
        max_tokens=150
    )

    # The model returns the JSON string in the 'content' field
    answer = response.choices[0].message.content.strip()
    try:
        # Convert the string to a Python dict safely
        import json
        return json.loads(answer)
    except json.JSONDecodeError:
        # Fallback: return raw text if parsing fails
        return {"error": "Invalid JSON", "raw_output": answer}

# Example usage
if __name__ == "__main__":
    sentence = "Diana and Ethan are planning a trip from Tokyo to Sydney."
    entities = extract_entities(sentence)
    print(entities)  # Expected: {'persons': ['Diana', 'Ethan'], 'locations': ['Tokyo', 'Sydney']}
*/

