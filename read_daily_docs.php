<?php
// 2026-12-23 07:36:23

/* PHP
Topic: PHP Generators (using the yield keyword)

Explanation:
PHP generators allow functions to produce a sequence of values lazily, without building an entire array in memory.  
When the function encounters a yield statement it returns the current value and pauses its execution state.  
On the next iteration the function resumes right after the previous yield, preserving local variables.  
Generators are ideal for processing large data sets, reading files line‑by‑line, or streaming results from a database.  
They improve performance and reduce memory consumption compared to returning full collections.

Code Example (with comments):
<?php
// A simple generator that yields numbers from 1 to $limit
function rangeGenerator(int $limit): Generator
{
    for ($i = 1; $i <= $limit; $i++) {
        // Yield the current number and pause execution
        yield $i;
    }
}

// Using the generator
$gen = rangeGenerator(5);   // creates a Generator object, no numbers are produced yet

foreach ($gen as $number) {
    // Each iteration resumes the function and gets the next yielded value
    echo "Number: $number\n";
}

// Output:
// Number: 1
// Number: 2
// Number: 3
// Number: 4
// Number: 5
?>
*/

/* Laravel
Topic: Laravel Job Queues (Dispatching Jobs)

Explanation:
Laravel's queue system allows time‑consuming tasks to run in the background, keeping HTTP responses fast.  
A job is a plain PHP class that contains a handle method where the actual work is performed.  
Jobs can be sent to different queue drivers (database, Redis, SQS, etc.) without changing the job code.  
Dependencies such as services or models are injected through the job’s constructor for easy testing.  
You dispatch a job using the static dispatch method or the global dispatch() helper.  
Workers listen to the queue and execute jobs when they become available, typically started with php artisan queue:work.

Code Example (Job class and dispatching):

<?php
namespace App\Jobs;

use App\Models\Report;
use App\Services\ReportGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * GenerateReportJob handles the creation of a heavy PDF report in the background.
 */
class GenerateReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $reportId;

    /**
     * Receive the identifier of the report to generate.
     *
     * @param  int  $reportId
     * @return void
     */
    public function __construct(int $reportId)
    {
        $this->reportId = $reportId;
    }

    /**
     * Execute the job.
     *
     * @param  ReportGenerator  $generator  // injected automatically by the service container
     * @return void
     */
    public function handle(ReportGenerator $generator)
    {
        $report = Report::findOrFail($this->reportId);
        // Generate the heavy PDF file
        $pdfPath = $generator->createPdf($report);
        // Update the report record with the file location
        $report->update(['file_path' => $pdfPath, 'status' => 'completed']);
    }
}

// Somewhere in a controller or service where you need to start the report generation
use App\Jobs\GenerateReportJob;

// Create a new report record (simplified)
$report = Report::create(['title' => 'Monthly Sales', 'status' => 'pending']);

// Dispatch the job to the default queue
GenerateReportJob::dispatch($report->id);

// Alternatively, using the helper function
dispatch(new GenerateReportJob($report->id));
?>
*/

/* MySQL
Topic: Common Table Expressions (CTEs) and Recursive Queries

Explanation:
A Common Table Expression (CTE) is a temporary result set that you can reference within a SELECT, INSERT, UPDATE, or DELETE statement. CTEs improve readability by allowing you to define subqueries once and reuse them. They are introduced with the WITH keyword and can be named for easy reference. Recursive CTEs enable hierarchical data processing, such as traversing parent‑child relationships. MySQL 8.0 and later support both non‑recursive and recursive CTEs.

Code example (MySQL 8.0+):
WITH RECURSIVE OrgChart AS (                              -- Define the CTE named OrgChart
    SELECT employee_id, manager_id, employee_name, 1 AS level   -- Anchor member: top‑level employees
    FROM employees
    WHERE manager_id IS NULL                                      -- No manager = top of hierarchy
    UNION ALL
    SELECT e.employee_id, e.manager_id, e.employee_name, oc.level + 1   -- Recursive member: walk down the tree
    FROM employees e
    JOIN OrgChart oc ON e.manager_id = oc.employee_id
)
SELECT employee_id, manager_id, employee_name, level
FROM OrgChart
ORDER BY level, manager_id;                                   -- Result shows hierarchy with level numbers.
*/

/* JavaScript
Topic: JavaScript Closures

Explanation:
A closure is a function that retains access to its lexical environment even after the outer function has finished executing.  
It allows the inner function to read or modify variables declared in the outer scope.  
Closures are created every time a function is defined, not just when it is called.  
They are useful for data privacy, partial application, and creating function factories.  
Understanding closures helps avoid common pitfalls with asynchronous code and loops.

Code example with comments:
// Outer function creates a private counter variable
function createCounter() {
    let count = 0;                     // This variable is scoped to createCounter
    
    // Inner function forms a closure over 'count'
    return function increment(step = 1) {
        count += step;                 // Can read and modify 'count' even after createCounter returns
        console.log(`Current count: ${count}`);
    };
}

// Using the closure
const counterA = createCounter();      // counterA has its own 'count' variable
counterA();                            // Current count: 1
counterA(5);                           // Current count: 6

const counterB = createCounter();      // counterB gets a separate 'count' variable
counterB(2);                           // Current count: 2
counterA();                            // Current count: 7   (counterA's count is independent)
*/

/* AI
Topic: Retrieval-Augmented Generation (RAG) with OpenAI’s Chat Completion API

Explanation:
Retrieval‑augmented generation combines a large language model with a vector store of domain‑specific documents. When a user asks a question, the system first searches the vector store for the most relevant passages, then includes those passages in the prompt sent to the LLM. This approach improves factual accuracy and allows the model to answer queries about proprietary or up‑to‑date information without fine‑tuning. It is especially useful for building Q&A bots, knowledge‑base assistants, or code‑lookup tools. Implementing RAG involves three steps: embedding the documents, performing similarity search at query time, and constructing a prompt that mixes retrieved context with the user’s request.

Code example (Python, uses openai and FAISS for similarity search):
import os
import openai
import faiss
import numpy as np

# Set your OpenAI API key
openai.api_key = os.getenv("OPENAI_API_KEY")

# ---------- Step 1: Embed and index documents ----------
documents = [
    "Python’s list comprehension provides a concise way to create lists.",
    "The quicksort algorithm has an average time complexity of O(n log n).",
    "FAISS is a library for efficient similarity search and clustering of dense vectors."
]

def embed_text(text):
    # Call OpenAI embedding endpoint (text-embedding-ada-002)
    response = openai.Embedding.create(input=[text], model="text-embedding-ada-002")
    return np.array(response['data'][0]['embedding'], dtype='float32')

# Create a matrix of embeddings
embeddings = np.vstack([embed_text(doc) for doc in documents])

# Build a FAISS index (L2 distance)
dimension = embeddings.shape[1]
index = faiss.IndexFlatL2(dimension)
index.add(embeddings)   # add document vectors to the index

# ---------- Step 2: Retrieve relevant chunks ----------
def retrieve(query, k=2):
    q_vec = embed_text(query)
    distances, indices = index.search(np.array([q_vec]), k)
    # Return the top‑k documents
    return [documents[i] for i in indices[0]]

# ---------- Step 3: Construct prompt and call Chat API ----------
def answer_query(query):
    context = "\n".join(retrieve(query))
    prompt = (
        f"You are an expert assistant. Use the following context to answer the question.\n\n"
        f"Context:\n{context}\n\n"
        f"Question: {query}\n"
        f"Answer:"
    )
    response = openai.ChatCompletion.create(
        model="gpt-4o-mini",
        messages=[{"role": "user", "content": prompt}],
        temperature=0.2
    )
    return response.choices[0].message.content.strip()

# Example usage
user_question = "How does list comprehension work in Python?"
print(answer_query(user_question))
*/

